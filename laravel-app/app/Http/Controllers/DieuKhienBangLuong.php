<?php

namespace App\Http\Controllers;

use App\Models\NhatKyHoatDong;
use App\Models\NhanVien;
use App\Models\BangLuong;
use App\Models\KyLuong;
use App\Models\CuaHang;
use App\Policies\ChinhSachBangLuong;
use App\Rules\WholeVnd;
use App\Services\DauVaoTinhLuong;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use App\Support\CotNghiepVu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DieuKhienBangLuong
{
    public function index(Request $request, ChinhSachBangLuong $policy)
    {
        abort_if($request->user()->isManager(), 403);
        $data = $request->validate(['payroll_period_id' => ['nullable', 'integer', 'min:1']]);
        $query = $policy->scope(BangLuong::query(), $request->user())
            ->with(['payrollPeriod', 'employee:id,tai_khoan_id,ma_nhan_vien', 'employee.user:id,ten'])
            ->when(isset($data['payroll_period_id']), fn ($query) => $query->where('ky_luong_id', $data['payroll_period_id']))
            ->orderByDesc(KyLuong::select('ngay_bat_dau')->whereColumn('ky_luong.id', 'bang_luong.ky_luong_id'))
            ->orderByDesc('id');

        $admin = $request->user()->isAdmin();
        $periods = $admin ? KyLuong::orderByDesc('ngay_bat_dau')->orderByDesc('id')->paginate(25, ['*'], 'period_page')->withQueryString() : collect();
        $period = $admin && isset($data['payroll_period_id']) ? KyLuong::findOrFail($data['payroll_period_id']) : null;
        $rows = $query->paginate(25)->withQueryString();
        $periodAudit = $period ? NhatKyHoatDong::where('ten_bang', 'payroll_periods')->where('ban_ghi_id', $period->id)
            ->with(['user' => fn ($query) => $query->withTrashed()])->orderBy('id')->get() : collect();

        return view('payroll.index', compact('admin', 'periods', 'period', 'rows', 'periodAudit'));
    }

    public function create(Request $request, KyLuong $period)
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_if($period->trang_thai !== 'open', 422, 'Kỳ lương đã đóng.');

        return $this->form($period);
    }

    public function edit(Request $request, BangLuong $payroll)
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless($payroll->trang_thai === 'draft' && $payroll->payrollPeriod->trang_thai === 'open', 422, 'Chỉ có thể tính lại bảng lương nháp.');

        return $this->form($payroll->payrollPeriod, $payroll->load('employee.user'));
    }

    private function form(KyLuong $period, ?BangLuong $row = null)
    {
        return view('payroll.form', [
            'row' => $row, 'period' => $period,
            'employees' => $row ? collect() : NhanVien::withTrashed()->with('user')->orderBy('ma_nhan_vien')->get(),
            'stores' => CuaHang::withTrashed()->orderBy('ten')->get(),
        ]);
    }

    public function show(Request $request, int $payroll, ChinhSachBangLuong $policy, DauVaoTinhLuong $inputs)
    {
        abort_if($request->user()->isManager(), 403);
        $row = $policy->scope(BangLuong::query(), $request->user())
            ->with(['payrollPeriod', 'employee:id,tai_khoan_id,ma_nhan_vien', 'employee.user:id,ten', 'details'])->findOrFail($payroll);
        $data = ['source_changed' => null, 'confirmation_blocker' => null];
        if ($request->user()->isAdmin()) {
            $employee = NhanVien::withTrashed()->findOrFail($row->nhan_vien_id);
            $version = $row->trang_thai === 'draft' ? 3 : ($row->dau_vao_tinh_luong['version'] ?? 3);
            $current = $inputs->collect($row->payrollPeriod, $employee, $row->hinh_thuc_tra_luong, version: $version);
            $data['calculation_inputs'] = $row->dau_vao_tinh_luong;
            $data['confirmation_blocker'] = $row->trang_thai === 'draft' ? $inputs->confirmationBlocker($current) : null;
            if (($row->dau_vao_tinh_luong['version'] ?? null) === 1 && $row->trang_thai !== 'draft') {
                unset($current['schedules'], $current['period_ends_at'], $current['unfinished_until'], $current['compensation_history']);
                $current['version'] = 1;
                $current['issues'] = array_values(array_filter($current['issues'], fn ($issue) => $issue['reason'] !== 'schedule_attendance_missing'));
            }
            $data['source_changed'] = $row->ma_bam_nguon === null ? null : $row->ma_bam_nguon !== $inputs->hash($current);
        }

        $admin = $request->user()->isAdmin();
        $audit = $admin ? NhatKyHoatDong::where('ten_bang', 'payrolls')->where('ban_ghi_id', $row->id)
            ->with(['user' => fn ($query) => $query->withTrashed()])->orderBy('id')->get() : collect();

        return view('payroll.show', compact('row', 'data', 'admin', 'audit'));
    }

    public function store(Request $request, DauVaoTinhLuong $inputs)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate([
            'payroll_period_id' => ['required', 'integer', 'min:1'],
            'employee_id' => ['required', 'integer', 'min:1'],
            'payroll_store_id' => ['required', 'integer', 'min:1'],
            'pay_basis' => ['required', Rule::in(['hourly', 'fixed'])],
            'period_rate' => ['sometimes', new WholeVnd(allowNull: true)],
            'manual_fixed_amount' => ['sometimes', new WholeVnd(allowNull: true), 'prohibited_unless:pay_basis,fixed'],
            'compensation_reason' => ['nullable', 'required_with:period_rate,manual_fixed_amount', 'string', 'max:1000'],
            'allowances' => ['sometimes', new WholeVnd],
            'deductions' => ['sometimes', new WholeVnd],
            'adjustment_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $payroll = DB::transaction(function () use ($data, $inputs, $request) {
            $period = KyLuong::lockForUpdate()->findOrFail($data['payroll_period_id']);
            $employee = NhanVien::withTrashed()->lockForUpdate()->findOrFail($data['employee_id']);
            abort_if($period->trang_thai !== 'open', 422, 'Kỳ lương đã đóng.');
            abort_if($employee->ngay_vao_lam?->gt($period->ngay_ket_thuc), 422, 'Nhân viên chưa vào làm trong kỳ này.');

            $keys = ['nhan_vien_id' => $employee->id];
            $existing = $period->payrolls()->where($keys)->lockForUpdate()->first();
            abort_if($existing && $existing->trang_thai !== 'draft', 422, 'Chỉ có thể tính lại bảng lương nháp.');

            $store = CuaHang::withTrashed()->findOrFail($data['payroll_store_id']);
            $current = $inputs->collect($period, $employee, $data['pay_basis'], locked: true);
            $seconds = $current['seconds'];
            $submittedRate = isset($data['period_rate']) ? WholeVnd::canonical($data['period_rate']) : null;
            $rate = $submittedRate;
            $manualAmount = isset($data['manual_fixed_amount']) ? WholeVnd::canonical($data['manual_fixed_amount']) : null;
            $hourly = $data['pay_basis'] === 'hourly';
            $fullMonth = $period->ngay_bat_dau->isSameDay($period->ngay_bat_dau->copy()->startOfMonth())
                && $period->ngay_ket_thuc->isSameDay($period->ngay_bat_dau->copy()->endOfMonth());
            $previousInputs = $existing?->dau_vao_tinh_luong;
            $compensationChanged = ($previousInputs['compensation_change_seen'] ?? false)
                || ($previousInputs && ($existing->hinh_thuc_tra_luong !== $data['pay_basis']
                    || $previousInputs['position_id'] !== $current['position_id']
                    || $previousInputs['current_position_rate'] !== $current['current_position_rate']));
            $evidence = $current['compensation_history'];
            $compensationChanged = $compensationChanged || $evidence['changed'];
            $issues = $current['issues'];
            if ($hourly) {
                if ($evidence['conflicting'] || $evidence['changed']) {
                    $issues[] = ['reason' => 'hourly_history_ambiguous'];
                } else {
                    if ($evidence['historical_position_id'] === null) {
                        $issues[] = ['reason' => 'missing_historical_position'];
                    } elseif ($evidence['rate'] === null) {
                        $issues[] = ['reason' => 'missing_historical_hourly_rate'];
                    }
                    if ($evidence['basis'] === null) {
                        $issues[] = ['reason' => 'missing_historical_pay_basis'];
                    }
                }
                if ($evidence['rate'] !== null && $submittedRate !== null && $submittedRate !== $evidence['rate']) {
                    $issues[] = ['reason' => 'historical_rate_mismatch'];
                }
                $rate = $evidence['rate'];
            } else {
                abort_if(($evidence['basis_conflicting'] || ! $evidence['fixed_basis_observed'])
                    && ($evidence['hourly_basis_observed'] || $existing?->hinh_thuc_tra_luong === 'hourly'), 422,
                    'Không thể dùng lương cố định để thay thế bảng lương theo giờ chưa đối soát.');
                if ($manualAmount === null && $evidence['uniform']) {
                    if ($rate === null) {
                        $rate = $evidence['rate'];
                    } elseif ($rate !== $evidence['rate'] && ! $compensationChanged) {
                        $issues[] = ['reason' => 'historical_rate_mismatch'];
                    }
                }
            }
            if (! $hourly && $rate === null && $manualAmount === null) {
                $issues[] = ['reason' => 'missing_historical_compensation'];
            }
            if (! $hourly && $manualAmount === null && (! $fullMonth || $compensationChanged || ! $evidence['uniform'])) {
                $issues[] = ['reason' => 'manual_fixed_review_required'];
            }

            $base = $hourly
                ? BigDecimal::of($rate ?? 0)->multipliedBy($seconds)->dividedBy(3600, 0, RoundingMode::HalfUp)
                : BigDecimal::of($manualAmount ?? $rate ?? 0);
            $allowances = WholeVnd::canonical($data['allowances'] ?? 0);
            $deductions = WholeVnd::canonical($data['deductions'] ?? 0);
            if (($allowances > 0 || $deductions > 0) && blank($data['adjustment_reason'] ?? null)) {
                throw ValidationException::withMessages(['adjustment_reason' => 'Nhập lý do phụ cấp hoặc khấu trừ.']);
            }
            $total = $base->plus($allowances)->minus($deductions);
            abort_if($total->isNegative() || $total->isGreaterThan(WholeVnd::MAX)
                || $base->isGreaterThan(WholeVnd::MAX), 422, 'Số tiền lương vượt giới hạn cho phép.');

            $row = $period->payrolls()->updateOrCreate($keys, [
                'store_id' => $store->id,
                'actual_work_seconds' => $seconds,
                'pay_basis' => $data['pay_basis'],
                'hourly_rate' => $hourly ? $rate : null,
                'base_salary' => (string) $base,
                'overtime_pay' => 0,
                'allowances' => $allowances,
                'deductions' => $deductions,
                'total_salary' => (string) $total,
                'source_hash' => $inputs->hash($current),
                'calculation_inputs' => [
                    ...$current,
                    'issues' => $issues,
                    'compensation_change_seen' => $compensationChanged,
                    'zero_rate' => ($manualAmount ?? $rate) === '0',
                    'payroll_store_id' => $store->id,
                    'payroll_store_name' => $store->ten,
                    'period_rate' => $rate,
                    'submitted_period_rate' => $submittedRate,
                    'manual_fixed_amount' => $manualAmount,
                    'compensation_reason' => $data['compensation_reason'] ?? null,
                    'adjustment_reason' => $data['adjustment_reason'] ?? null,
                ],
                'status' => 'draft',
            ]);
            if ($existing?->review_version !== $row->review_version) {
                $this->audit($request, $row, 'calculated', $existing);
            }

            return $row;
        }, 3);

        return redirect()->route('payroll.show', $payroll)->with('status', 'Đã lưu bảng lương nháp.');
    }

    public function update(Request $request, int $payroll, DauVaoTinhLuong $inputs)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate([
            'status' => ['required', Rule::in(['confirmed', 'paid'])],
            'review_version' => ['nullable', 'required_if:status,confirmed', 'string', 'size:64'],
        ]);
        $status = $data['status'];
        $target = BangLuong::findOrFail($payroll);

        $row = DB::transaction(function () use ($target, $status, $data, $request, $inputs) {
            $period = KyLuong::lockForUpdate()->findOrFail($target->ky_luong_id);
            $employee = NhanVien::withTrashed()->lockForUpdate()->findOrFail($target->nhan_vien_id);
            $row = BangLuong::lockForUpdate()->findOrFail($target->id);
            if ($row->trang_thai === $status) {
                return $row;
            }

            abort_if($period->trang_thai === 'locked' || $row->trang_thai !== ($status === 'confirmed' ? 'draft' : 'confirmed'),
                422, 'Không thể chuyển trạng thái bảng lương.');
            if ($status === 'confirmed') {
                abort_if($row->review_version !== $data['review_version'], 409, 'Bảng lương nháp đã thay đổi. Hãy mở lại để kiểm tra.');
                $this->confirmInputs($row, $period, $employee, $inputs);
            }

            $previous = clone $row;
            $row->update(['status' => $status]);
            $this->audit($request, $row, $status, $previous);

            return $row;
        }, 3);

        return redirect()->route('payroll.show', $row)->with('status', 'Đã cập nhật trạng thái.');
    }

    private function confirmInputs(BangLuong $row, KyLuong $period, NhanVien $employee, DauVaoTinhLuong $inputs): void
    {
        $current = $inputs->collect($period, $employee, $row->hinh_thuc_tra_luong, locked: true);
        $blocker = $inputs->confirmationBlocker($current);
        if ($blocker !== null) {
            throw ValidationException::withMessages(['status' => match ($blocker) {
                'payroll_period_open' => 'Kỳ lương chưa kết thúc theo giờ Việt Nam.',
                default => 'Ca làm chưa kết thúc hoặc vẫn còn thời gian chấm công ra, kể cả ca qua đêm.',
            }]);
        }
        abort_if($row->ma_bam_nguon !== $inputs->hash($current), 409,
            'Dữ liệu nguồn đã thay đổi. Hãy tính lại bảng lương trước khi xác nhận.');
        abort_if($row->dau_vao_tinh_luong['issues'] !== [], 422, 'Cần đối soát chấm công hoặc thông tin lương trước khi xác nhận.');

        $overlap = BangLuong::where('nhan_vien_id', $employee->id)
            ->whereKeyNot($row->id)->whereIn('trang_thai', ['confirmed', 'paid'])
            ->whereHas('payrollPeriod', fn ($query) => $query
                ->whereDate('ngay_bat_dau', '<=', $current['end_date'])->whereDate('ngay_ket_thuc', '>=', $current['start_date']))->exists();
        abort_if($overlap, 422, 'Nhân viên đã có bảng lương được xác nhận trong khoảng ngày này.');

        $ids = array_column($current['attendance'], 'id');
        if ($ids !== []) {
            abort_if(DB::table('phan_bo_cham_cong')->whereIn('cham_cong_id', $ids)->exists(),
                422, 'Lượt chấm công đã được tính trong một bảng lương khác.');
            DB::table('phan_bo_cham_cong')->insert(array_map(
                fn (int $id) => ['cham_cong_id' => $id, 'bang_luong_id' => $row->id], $ids
            ));
        }
    }

    private function audit(Request $request, BangLuong $row, string $action, ?BangLuong $previous): void
    {
        NhatKyHoatDong::create([
            'user_id' => $request->user()->id,
            'table_name' => 'payrolls',
            'record_id' => $row->id,
            'action' => "payrolls.$action",
            'old_values' => $previous ? CotNghiepVu::truocVietHoa($previous->getAttributes()) : null,
            'new_values' => CotNghiepVu::truocVietHoa($row->getAttributes()),
            'ip_address' => $request->ip(),
        ]);
    }
}
