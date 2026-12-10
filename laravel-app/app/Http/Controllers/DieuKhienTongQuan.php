<?php

namespace App\Http\Controllers;

use App\Models\NhanVien;
use App\Models\YeuCauNghiPhep;
use App\Models\BangLuong;
use App\Models\KyLuong;
use App\Models\CaLamViec;
use App\Models\YeuCauDoiCa;
use App\Models\CuaHang;
use App\Models\TaiKhoan;
use App\Models\LichLamViec;
use App\Policies\ChinhSachBangLuong;
use App\Policies\ChinhSachYeuCauNhanSu;
use App\Services\DongHoChamCong;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DieuKhienTongQuan
{
    public function __invoke(Request $request, DongHoChamCong $clock, ChinhSachYeuCauNhanSu $scope, ChinhSachBangLuong $payrollPolicy)
    {
        $user = $request->user();
        $date = $clock->now()->setTimezone(config('attendance.timezone'))->toDateString();
        $today = CarbonImmutable::parse($date, config('attendance.timezone'));
        $now = $clock->now();
        $schedules = LichLamViec::where('lich_lam_viec.trang_thai', '!=', 'cancelled');
        $stats = [];
        $management = $user->isAdmin() || $user->isManager();

        if ($management) {
            $employees = NhanVien::query();
            $stores = CuaHang::query();
            if ($user->isManager()) {
                $storeId = $user->employee?->cua_hang_id;
                $employees->where('cua_hang_id', $storeId);
                $stores->whereKey($storeId);
                $schedules->where('lich_lam_viec.cua_hang_id', $storeId);
            }
            $stats = [
                'employees' => (clone $employees)->count(),
                'stores' => $stores->count(),
                'active' => (clone $employees)->where('dang_hoat_dong', true)->count(),
                'inactive' => $employees->where('dang_hoat_dong', false)->count(),
            ];
        } else {
            $schedules->where('lich_lam_viec.nhan_vien_id', $user->employee?->id);
        }

        $todaySchedules = (clone $schedules)->where('lich_lam_viec.ngay_lam_viec', $date);
        $completed = clone $todaySchedules;
        $clock->applyStatus($completed, 'completed', $now);

        $lastWeek = $this->dateRange($schedules, $today->subDays(6), $today);
        $attendance = clone $lastWeek;
        $clock->applyStatus($attendance, 'completed', $now);
        $days = $attendance->selectRaw('lich_lam_viec.ngay_lam_viec, count(*) as completed,
            sum(case when cham_cong.so_phut_di_muon = 0 then 1 else 0 end) as on_time')
            ->groupBy('lich_lam_viec.ngay_lam_viec')->get()->keyBy(fn ($row) => $row->ngay_lam_viec->toDateString());

        $trend = [];
        for ($offset = 6; $offset >= 0; $offset--) {
            $day = $today->subDays($offset)->toDateString();
            $trend[] = ['date' => $day, 'completed' => (int) ($days[$day]->completed ?? 0), 'on_time' => (int) ($days[$day]->on_time ?? 0)];
        }

        $reconciliation = clone $lastWeek;
        $missingCheckout = clone $lastWeek;
        $clock->applyStatus($reconciliation, 'requires_reconciliation', $now);
        $clock->applyStatus($missingCheckout, 'missing_checkout', $now);

        $upcoming = $this->upcomingShifts($schedules, $today, $now, $clock, $management);

        $leave = $scope->scope(YeuCauNghiPhep::query(), $user);
        $exchange = $scope->scope(YeuCauDoiCa::query(), $user);
        $recent = collect();
        foreach (['leave' => $leave, 'exchange' => $exchange] as $kind => $requestQuery) {
            $recent = $recent->concat((clone $requestQuery)->latest('updated_at')->orderByDesc('id')->limit(4)
                ->get(['id', 'trang_thai', 'updated_at'])->map(fn ($record) => [
                    'id' => $record->id, 'kind' => $kind, 'status' => $record->trang_thai, 'updated_at' => $record->updated_at->toIso8601String(),
                ]));
        }

        $data = [
            ...$stats,
            'role' => $user->role->slug,
            'name' => $user->ten,
            'store_name' => $user->isAdmin() ? null : $user->employee?->store?->ten,
            'schedules' => $todaySchedules->count(),
            'attendance_completed' => $completed->count(),
            'payroll_available' => $user->isAdmin() || $user->isEmployee(),
            'attendance_on_time' => $completed->where('cham_cong.so_phut_di_muon', 0)->count(),
            'attendance_reconciliation' => $reconciliation->count(),
            'attendance_missing_checkout' => $missingCheckout->count(),
            'attendance_trend' => $trend,
            'upcoming' => $upcoming,
            'leave_pending' => (clone $leave)->where('trang_thai', 'pending')->count(),
            'exchange_pending' => (clone $exchange)->whereIn('trang_thai', ['pending', 'accepted'])->count(),
            'recent_requests' => $recent->sortByDesc('updated_at')->take(4)->values(),
            ...($user->isAdmin() ? ['payroll_period' => $this->latestPeriod()] : []),
            ...($user->isEmployee() ? ['latest_payslip' => $this->latestPayslip($user, $payrollPolicy)] : []),
        ];

        $current = $management ? null : (clone $schedules)
            ->whereBetween('lich_lam_viec.ngay_lam_viec', [$today->subDay()->toDateString(), $date])
            ->with(['shift', 'store', 'attendance'])
            ->orderByDesc('lich_lam_viec.ngay_lam_viec')->get()
            ->first(function (LichLamViec $schedule) use ($clock, $now) {
                [$start, $end] = $clock->interval($schedule);

                return $now->betweenIncluded($clock->opensAt($start), $clock->closesAt($end));
            });

        return view('dashboard', [
            'data' => $data,
            'today' => $today->locale('vi')->isoFormat('dddd, D [tháng] M, YYYY'),
            'current' => $current,
        ]);
    }

    private function upcomingShifts(
        Builder $schedules,
        CarbonImmutable $today,
        CarbonImmutable $now,
        DongHoChamCong $clock,
        bool $management,
    ): array {
        $timezone = config('attendance.timezone');
        $candidates = $this->dateRange($schedules, $today->subDay(), $today->addDays(6))
            ->with(['shift:id,ten,gio_bat_dau,gio_ket_thuc', 'attendance', 'store:id,ten', 'employee:id,tai_khoan_id', 'employee.user:id,ten'])
            ->orderBy('lich_lam_viec.ngay_lam_viec')
            ->orderBy(CaLamViec::withTrashed()->select('gio_bat_dau')->whereColumn('ca_lam_viec.id', 'lich_lam_viec.ca_lam_viec_id'))
            ->orderBy('lich_lam_viec.id');

        $upcoming = [];
        foreach ($candidates->lazy(100) as $schedule) {
            [$start, $end] = $clock->interval($schedule);
            if ($end->lte($now)) {
                continue;
            }

            $start = $start->setTimezone($timezone);
            $end = $end->setTimezone($timezone);
            $upcoming[] = [
                'id' => $schedule->id,
                'date' => $schedule->ngay_lam_viec->toDateString(),
                'shift' => $schedule->shift->ten,
                'starts_at' => $start->format('H:i'),
                'ends_at' => $end->format('H:i'),
                'overnight' => ! $start->isSameDay($end),
                'store' => $schedule->store?->ten,
                'employee' => $management ? $schedule->employee?->user?->ten : null,
            ];
            if (count($upcoming) === 6) {
                break;
            }
        }

        return $upcoming;
    }

    private function dateRange(Builder $query, CarbonImmutable $from, CarbonImmutable $through): Builder
    {
        return (clone $query)->whereBetween('lich_lam_viec.ngay_lam_viec', [$from->toDateString(), $through->toDateString()]);
    }

    private function latestPeriod(): ?array
    {
        $period = KyLuong::orderByDesc('ngay_bat_dau')->orderByDesc('id')->first(['id', 'ten', 'trang_thai']);
        if ($period === null) {
            return null;
        }
        $counts = $period->payrolls()->selectRaw('trang_thai, count(*) as total')->groupBy('trang_thai')->pluck('total', 'trang_thai');

        return [
            'name' => $period->ten,
            'status' => $period->trang_thai,
            'draft' => (int) ($counts['draft'] ?? 0),
            'confirmed' => (int) ($counts['confirmed'] ?? 0),
            'paid' => (int) ($counts['paid'] ?? 0),
        ];
    }

    private function latestPayslip(TaiKhoan $user, ChinhSachBangLuong $policy): ?array
    {
        $slip = $policy->scope(BangLuong::query(), $user)->with('payrollPeriod:id,ten')
            ->orderByDesc(KyLuong::select('ngay_bat_dau')->whereColumn('ky_luong.id', 'bang_luong.ky_luong_id'))
            ->orderByDesc('id')->first(['id', 'trang_thai', 'ky_luong_id']);

        return $slip ? ['name' => $slip->payrollPeriod->ten, 'status' => $slip->trang_thai] : null;
    }
}
