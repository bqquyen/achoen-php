<?php

namespace App\Services;

use App\Models\NhatKyHoatDong;
use App\Models\NhanVien;
use App\Models\ChucVu;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class LichSuCheDoLuong
{
    public function positionState(ChucVu $chuc_vu): array
    {
        return ['base_salary' => $chuc_vu->luong_co_ban, 'hourly_rate' => $chuc_vu->luong_theo_gio];
    }

    public function employeeState(NhanVien $nhan_vien): array
    {
        return [
            'position_id' => $nhan_vien->chuc_vu_id,
            'pay_basis' => $nhan_vien->hinh_thuc_tra_luong,
            'hire_date' => $nhan_vien->ngay_vao_lam?->toDateString(),
            'active' => $nhan_vien->dang_hoat_dong,
            'deleted_at' => $nhan_vien->deleted_at?->toIso8601String(),
        ];
    }

    public function position(ChucVu $chuc_vu, Request $request, ?array $before = null): void
    {
        $this->record('positions', $chuc_vu->id, $request, $before, $this->positionState($chuc_vu));
    }

    public function employee(NhanVien $nhan_vien, Request $request, ?array $before = null): void
    {
        $this->record('employees', $nhan_vien->id, $request, $before, $this->employeeState($nhan_vien));
    }

    private function record(string $table, int $id, Request $request, ?array $before, array $after): void
    {
        NhatKyHoatDong::create([
            'user_id' => $request->user()->id,
            'action' => 'compensation.observed',
            'table_name' => $table,
            'record_id' => $id,
            'old_values' => $before,
            'new_values' => $after,
            'ip_address' => $request->ip(),
        ]);
    }

    // Chỉ dùng để đối chiếu bản chụp đã xác nhận theo định dạng cũ.
    public function legacyEvidence(NhanVien $nhan_vien, ?string $basis, CarbonImmutable $from, CarbonImmutable $until): array
    {
        $employment = $this->timeline('employees', $nhan_vien->id, $from, $until);
        $atStart = $employment['opening']['values'] ?? null;
        $positions = $this->timeline('positions', $atStart['position_id'] ?? $nhan_vien->chuc_vu_id, $from, $until);
        $field = $basis === 'fixed' ? 'base_salary' : 'hourly_rate';
        $rate = $positions['opening']['values'][$field] ?? null;
        $employmentChanged = $this->changed($employment['changes'], ['position_id', 'pay_basis', 'hire_date', 'active', 'deleted_at']);
        $rateChanged = $this->changed($positions['changes'], [$field]);
        $basisConflict = ($atStart['pay_basis'] ?? null) !== null && $atStart['pay_basis'] !== $basis;

        return [
            'employment' => $employment,
            'position_rates' => $positions,
            'rate' => $rate,
            'changed' => $employmentChanged || $rateChanged || $basisConflict,
            'uniform' => $atStart && $atStart['pay_basis'] === $basis && $atStart['active'] && ! $atStart['deleted_at']
                && $atStart['hire_date'] && $atStart['hire_date'] <= $from->setTimezone(config('attendance.timezone'))->toDateString()
                && $rate !== null && ! $employmentChanged && ! $rateChanged,
        ];
    }

    public function employment(NhanVien $nhan_vien, CarbonImmutable $from, CarbonImmutable $until): array
    {
        $timeline = $this->timeline('employees', $nhan_vien->id, $from, $until, includeFollowing: true);
        $chuc_vu = $this->resolve($timeline, 'position_id');
        $basis = $this->resolve($timeline, 'pay_basis');

        return ['timeline' => $timeline, 'position' => $chuc_vu, 'basis' => $basis];
    }

    public function evidence(array $employment, ?string $basis, CarbonImmutable $from, CarbonImmutable $until, bool $locked): array
    {
        $assignment = $employment['position'];
        $type = $employment['basis'];
        $positionId = $assignment['value'];
        $positions = $positionId === null || $assignment['conflicting'] || $assignment['changed']
            ? null
            : $this->timeline('positions', $positionId, $from, $until, includeFollowing: true, locked: $locked);
        $field = $basis === 'fixed' ? 'base_salary' : 'hourly_rate';
        $rate = $positions === null ? null : $this->resolve($positions, $field);
        $timeline = $employment['timeline'];
        $opening = $timeline['opening']['values'] ?? null;
        $typeConflict = $type['value'] !== null && $type['value'] !== $basis;
        $employmentChanged = $this->changed($timeline['changes'], ['position_id', 'pay_basis', 'hire_date', 'active', 'deleted_at']);
        $conflicting = $assignment['conflicting'] || $type['conflicting'] || ($rate['conflicting'] ?? false);
        $changed = $assignment['changed'] || $type['changed'] || ($rate['changed'] ?? false) || $typeConflict;
        $uniformRate = $rate !== null && ! $rate['changed'] && ! $rate['conflicting'] ? $rate['value'] : null;

        return [
            'employment' => $timeline,
            'historical_position_id' => $positionId,
            'position_rates' => $positions,
            'rate' => $uniformRate,
            'basis' => $type['value'],
            'hourly_basis_observed' => in_array('hourly', $type['observed'], true),
            'fixed_basis_observed' => in_array('fixed', $type['observed'], true),
            'conflicting' => $conflicting,
            'basis_conflicting' => $type['conflicting'],
            'changed' => $changed || ($basis === 'fixed' && $employmentChanged),
            'uniform' => ! $conflicting && ! $changed && $uniformRate !== null && $type['value'] === $basis
                && ($basis === 'hourly' || ($opening && $positions['opening'] && $opening['active'] && ! $opening['deleted_at']
                    && $opening['hire_date'] && $opening['hire_date'] <= $from->setTimezone(config('attendance.timezone'))->toDateString()
                    && ! $employmentChanged)),
        ];
    }

    private function resolve(array $timeline, string $field): array
    {
        // A later observation can document the preceding state through its before-value.
        $first = $timeline['changes'][0] ?? $timeline['following'];
        $start = $timeline['opening'] ? $timeline['opening']['values'] : ($first['prior'] ?? null);
        $initial = $current = $start[$field] ?? null;
        $observed = [$initial];
        $conflicting = false;
        $changed = false;

        foreach ($timeline['changes'] as $event) {
            $prior = $event['prior'][$field] ?? null;
            $conflicting = $conflicting || $prior !== $current;
            $observed[] = $prior;
            $current = $event['values'][$field] ?? null;
            $observed[] = $current;
            $changed = $changed || $initial !== $current;
        }
        $following = $timeline['following'];
        if ($following) {
            $prior = $following['prior'][$field] ?? null;
            $conflicting = $conflicting || $prior !== $current;
            $observed[] = $prior;
        }

        return [
            'value' => $initial,
            'observed' => $observed,
            'changed' => $changed,
            'conflicting' => $conflicting,
        ];
    }

    private function timeline(string $table, ?int $id, CarbonImmutable $from, CarbonImmutable $until, bool $includeFollowing = false, bool $locked = false): array
    {
        $events = NhatKyHoatDong::where('ten_bang', $table)->where('ban_ghi_id', $id)->where('hanh_dong', 'compensation.observed');
        if ($locked) {
            $events->sharedLock();
        }
        $opening = (clone $events)->where('created_at', '<=', $from)->orderByDesc('created_at')->orderByDesc('id')->first();
        $changes = (clone $events)->where('created_at', '>', $from)->where('created_at', '<', $until)
            ->orderBy('created_at')->orderBy('id')->get();
        $timeline = ['opening' => $opening ? $this->snapshot($opening) : null, 'changes' => $changes->map($this->snapshot(...))->all()];
        if ($includeFollowing) {
            $following = $events->where('created_at', '>=', $until)->orderBy('created_at')->orderBy('id')->first();
            $timeline['following'] = $following ? $this->snapshot($following) : null;
        }

        return $timeline;
    }

    private function snapshot(NhatKyHoatDong $event): array
    {
        return [
            'id' => $event->id,
            'effective_at' => $event->created_at->toIso8601String(),
            'actor_id' => $event->tai_khoan_id,
            'prior' => $event->gia_tri_cu,
            'values' => $event->gia_tri_moi,
        ];
    }

    private function changed(array $events, array $fields): bool
    {
        foreach ($events as $event) {
            if ($event['prior'] === null) {
                return true;
            }
            foreach ($fields as $field) {
                if ($event['prior'][$field] !== $event['values'][$field]) {
                    return true;
                }
            }
        }

        return false;
    }
}
