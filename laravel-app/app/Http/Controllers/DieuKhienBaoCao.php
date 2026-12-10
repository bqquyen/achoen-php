<?php

namespace App\Http\Controllers;

use App\Models\NhanVien;
use App\Models\CuaHang;
use App\Models\YeuCauNghiPhep;
use App\Models\BangLuong;
use App\Models\LichLamViec;
use App\Policies\ChinhSachBangLuong;
use App\Policies\ChinhSachYeuCauNhanSu;
use App\Services\DongHoChamCong;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class DieuKhienBaoCao
{
    public function stats(Request $request, DongHoChamCong $clock, ChinhSachBangLuong $payrollPolicy, ChinhSachYeuCauNhanSu $workforcePolicy)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $user->isManager(), 403);
        $range = $request->validate([
            'start_date' => ['nullable', 'required_with:end_date', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'required_with:start_date', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'store_id' => ['nullable', 'integer', 'min:1'],
        ]);
        $today = $clock->now()->setTimezone(config('attendance.timezone'));
        $range['start_date'] ??= $today->subDays(29)->toDateString();
        $range['end_date'] ??= $today->toDateString();
        $start = CarbonImmutable::parse($range['start_date']);
        $end = CarbonImmutable::parse($range['end_date']);
        abort_if($start->diffInDays($end) >= 366, 422, 'Chọn khoảng thời gian tối đa 366 ngày.');

        $schedules = LichLamViec::where('lich_lam_viec.ngay_lam_viec', '>=', $range['start_date'])
            ->where('lich_lam_viec.ngay_lam_viec', '<', $end->addDay()->toDateString())
            ->where('lich_lam_viec.trang_thai', '!=', 'cancelled');
        $employees = NhanVien::query();
        $storeId = $user->isManager() ? $user->employee->cua_hang_id : ($range['store_id'] ?? null);
        if ($storeId !== null) {
            $schedules->where('lich_lam_viec.cua_hang_id', $storeId);
            $employees->where('cua_hang_id', $storeId);
        }

        $scheduledByDate = (clone $schedules)->selectRaw('ngay_lam_viec, COUNT(*) AS scheduled')
            ->groupBy('ngay_lam_viec')->get()->keyBy(fn (LichLamViec $row) => $row->ngay_lam_viec->toDateString());
        $clock->applyStatus($schedules, 'completed', $clock->now());
        $attendanceByDate = $schedules->selectRaw(
            'lich_lam_viec.ngay_lam_viec, COUNT(*) AS completed, SUM(CASE WHEN cham_cong.so_phut_di_muon = 0 THEN 1 ELSE 0 END) AS on_time'
        )->groupBy('lich_lam_viec.ngay_lam_viec')->get()->keyBy(fn (LichLamViec $row) => $row->ngay_lam_viec->toDateString());

        $series = [];
        for ($day = $start; $day->lte($end); $day = $day->addDay()) {
            $date = $day->toDateString();
            $series[] = [
                'date' => $date,
                'scheduled' => (int) ($scheduledByDate[$date]->scheduled ?? 0),
                'completed' => (int) ($attendanceByDate[$date]->completed ?? 0),
                'on_time' => (int) ($attendanceByDate[$date]->on_time ?? 0),
            ];
        }

        $leaves = $workforcePolicy->scope(YeuCauNghiPhep::query(), $user)
            ->when($storeId !== null, fn ($query) => $query->where('cua_hang_id', $storeId))
            ->whereDate('ngay_bat_dau', '<=', $range['end_date'])->whereDate('ngay_ket_thuc', '>=', $range['start_date'])
            ->selectRaw('trang_thai, COUNT(*) AS total')->groupBy('trang_thai')->pluck('total', 'trang_thai');
        $payroll = $user->isAdmin() ? $payrollPolicy->scope(BangLuong::query(), $user)
            ->when($storeId !== null, fn ($query) => $query->where('bang_luong.cua_hang_id', $storeId))
            ->whereHas('payrollPeriod', fn ($query) => $query
                ->whereDate('ngay_bat_dau', '<=', $range['end_date'])->whereDate('ngay_ket_thuc', '>=', $range['start_date']))
            ->whereIn('trang_thai', ['confirmed', 'paid'])->selectRaw('trang_thai, SUM(tong_luong) AS total')
            ->groupBy('trang_thai')->pluck('total', 'trang_thai') : null;

        return view('payroll.report', [
            'employees' => $employees->count(),
            'active_employees' => $employees->where('dang_hoat_dong', true)->count(),
            'leaves' => $leaves->all(),
            'range' => $range,
            'stores' => $user->isAdmin() ? CuaHang::withTrashed()->orderBy('ten')->get() : collect(),
            'payroll' => $payroll === null ? null : ['confirmed' => (string) ($payroll['confirmed'] ?? 0), 'paid' => (string) ($payroll['paid'] ?? 0)],
            'series' => $series,
        ]);
    }
}
