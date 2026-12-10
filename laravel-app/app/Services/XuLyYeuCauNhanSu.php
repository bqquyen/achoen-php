<?php

namespace App\Services;

use App\Models\ChamCong;
use App\Models\NhatKyHoatDong;
use App\Models\NhanVien;
use App\Models\YeuCauNghiPhep;
use App\Models\CaLamViec;
use App\Models\YeuCauDoiCa;
use App\Models\TaiKhoan;
use App\Models\LichLamViec;
use App\Policies\ChinhSachYeuCauNhanSu;
use App\Support\AssignmentReferences;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class XuLyYeuCauNhanSu
{
    public function __construct(private QuyTacPhanCa $rules, private ChinhSachYeuCauNhanSu $policy, private DongHoChamCong $clock) {}

    public function leave(TaiKhoan $tai_khoan, array $data, ?string $ip = null): YeuCauNghiPhep
    {
        return DB::transaction(function () use ($tai_khoan, $data, $ip) {
            [$actor] = $this->people($tai_khoan, []);
            abort_unless($actor->isEmployee(), 403);
            $nhan_vien = $actor->employee;
            [$start, $end] = $this->rules->leaveInterval($data['start_date'], $data['end_date']);
            if ($start->lt(CarbonImmutable::today(config('attendance.timezone')))) {
                $this->invalid('Ngày bắt đầu nghỉ không được trước hôm nay.');
            }
            $overlap = YeuCauNghiPhep::where('nhan_vien_id', $nhan_vien->id)->whereIn('trang_thai', ['pending', 'approved'])
                ->whereDate('ngay_bat_dau', '<=', $data['end_date'])->whereDate('ngay_ket_thuc', '>=', $data['start_date'])
                ->lockForUpdate()->first();
            if ($overlap) {
                $this->invalid('Đã có yêu cầu nghỉ phép trùng ngày.');
            }

            $ban_ghi = YeuCauNghiPhep::create([...$data, 'employee_id' => $nhan_vien->id, 'store_id' => $nhan_vien->cua_hang_id,
                'total_days' => (int) $start->diffInDays($end), 'status' => 'pending']);
            $this->recordSubmission($ban_ghi, $actor, $ip);

            return $ban_ghi;
        }, 5);
    }

    public function exchange(TaiKhoan $tai_khoan, array $data, ?string $ip = null): YeuCauDoiCa
    {
        abort_unless($tai_khoan->isEmployee(), 403);
        $nhan_vien = $tai_khoan->employee;
        $visible = LichLamViec::where('cua_hang_id', $nhan_vien->cua_hang_id)->whereKey([$data['work_schedule_id'], $data['target_schedule_id']]);
        abort_unless((clone $visible)->whereKey($data['work_schedule_id'])->where('nhan_vien_id', $nhan_vien->id)->exists()
            && (clone $visible)->whereKey($data['target_schedule_id'])->exists(), 403, 'Không có quyền yêu cầu đổi hai lịch này.');

        return DB::transaction(function () use ($tai_khoan, $data, $ip) {
            $pair = $this->lockSchedules([$data['work_schedule_id'], $data['target_schedule_id']]);
            [$first, $second] = $pair;
            [$actor, $employees] = $this->people($tai_khoan, [$first->nhan_vien_id, $second->nhan_vien_id]);
            abort_unless($actor->isEmployee() && $first->nhan_vien_id === $actor->employee->id
                && $first->cua_hang_id === $actor->employee->cua_hang_id && $second->cua_hang_id === $actor->employee->cua_hang_id, 403);
            $this->preparePair($pair, $employees);
            $this->assertAvailablePair($pair);
            $ban_ghi = YeuCauDoiCa::create([
                ...$data, 'from_employee_id' => $first->nhan_vien_id, 'to_employee_id' => $second->nhan_vien_id,
                'store_id' => $first->cua_hang_id, 'status' => 'pending', 'consent_version' => $this->pairVersion($pair),
                'schedule_history' => ['before' => $pair->map($this->snapshot(...))->all()],
            ]);

            $this->recordSubmission($ban_ghi, $actor, $ip);

            return $ban_ghi;
        }, 5);
    }

    private function recordSubmission(YeuCauNghiPhep|YeuCauDoiCa $ban_ghi, TaiKhoan $actor, ?string $ip): void
    {
        NhatKyHoatDong::create([
            'user_id' => $actor->id, 'action' => $ban_ghi::TEN_BANG_LICH_SU.'.submitted',
            'table_name' => $ban_ghi::TEN_BANG_LICH_SU, 'record_id' => $ban_ghi->id,
            'new_values' => ['status' => 'pending', 'reason' => $ban_ghi->ly_do],
            'ip_address' => $ip,
        ]);
    }

    public function decide(TaiKhoan $tai_khoan, YeuCauNghiPhep|YeuCauDoiCa $ban_ghi, array $data, ?string $ip): YeuCauNghiPhep|YeuCauDoiCa
    {
        if ($data['action'] === 'cancel') {
            return DB::transaction(function () use ($tai_khoan, $ban_ghi, $data, $ip) {
                $owner = $ban_ghi instanceof YeuCauNghiPhep ? $ban_ghi->nhan_vien_id : $ban_ghi->nhan_vien_gui_id;
                [$actor] = $this->people($tai_khoan, [$owner]);
                $locked = $ban_ghi->newQuery()->lockForUpdate()->findOrFail($ban_ghi->id);
                abort_unless($actor->isEmployee() && $actor->employee->id === $owner, 403);
                $this->assertPending($locked, ['pending', ...($locked instanceof YeuCauDoiCa ? ['accepted'] : [])]);

                return $this->recordDecision($locked, $actor, 'cancelled', $data['reason'] ?? null, $ip);
            }, 5);
        }

        return $ban_ghi instanceof YeuCauNghiPhep
            ? $this->decideLeave($tai_khoan, $ban_ghi, $data, $ip)
            : $this->decideExchange($tai_khoan, $ban_ghi, $data, $ip);
    }

    private function decideLeave(TaiKhoan $tai_khoan, YeuCauNghiPhep $ban_ghi, array $data, ?string $ip): YeuCauNghiPhep
    {
        abort_unless(in_array($data['action'], ['approve', 'reject'], true), 422);

        return DB::transaction(function () use ($tai_khoan, $ban_ghi, $data, $ip) {
            // Discover first, lock affected schedules, then serialize on the employee
            // and re-read the range to catch assignments committed during discovery.
            $this->leaveSchedules($ban_ghi, true);
            [$actor, $people] = $this->people($tai_khoan, [$ban_ghi->nhan_vien_id]);
            $locked = YeuCauNghiPhep::lockForUpdate()->findOrFail($ban_ghi->id);
            $schedules = $this->leaveSchedules($locked, true);
            $this->lockReferences($schedules);
            abort_unless($this->policy->review($actor, $locked, $schedules)
                && (! $actor->isManager() || $people->get($locked->nhan_vien_id)?->cua_hang_id === $actor->employee->cua_hang_id), 403);
            $this->assertPending($locked, ['pending']);
            $this->assertVersion($data, $this->leaveVersion($locked, $schedules));
            if ($data['action'] === 'reject') {
                $locked->lich_su_lich_lam = ['before' => $schedules->map($this->snapshot(...))->all()];

                return $this->recordDecision($locked, $actor, 'rejected', $data['reason'], $ip);
            }
            if (! $people->get($locked->nhan_vien_id)?->dang_hoat_dong) {
                $this->invalid('Nhân viên không còn hoạt động.');
            }

            if (YeuCauNghiPhep::where('nhan_vien_id', $locked->nhan_vien_id)->whereKeyNot($locked->id)->where('trang_thai', 'approved')
                ->whereDate('ngay_bat_dau', '<=', $locked->ngay_ket_thuc->toDateString())
                ->whereDate('ngay_ket_thuc', '>=', $locked->ngay_bat_dau->toDateString())->lockForUpdate()->first()) {
                $this->invalid('Đã có kỳ nghỉ được duyệt trùng ngày.');
            }
            $this->assertNoLeaveAttendance($locked);
            foreach ($schedules as $lich_lam) {
                if ($lich_lam->trang_thai !== 'scheduled' || $this->rules->hasAttendance($lich_lam)) {
                    $this->invalid('Có ca đã chấm công hoặc cần đối soát trong kỳ nghỉ.');
                }
            }
            $locked->lich_su_lich_lam = ['before' => $schedules->map($this->snapshot(...))->all()];
            foreach ($schedules as $lich_lam) {
                $lich_lam->forceFill(['status' => 'cancelled', 'cancelled_by_leave_request_id' => $locked->id])->save();
            }
            $locked->lich_su_lich_lam = [...$locked->lich_su_lich_lam, 'after' => $schedules->map($this->snapshot(...))->all()];

            return $this->recordDecision($locked, $actor, 'approved', $data['reason'], $ip);
        }, 5);
    }

    private function decideExchange(TaiKhoan $tai_khoan, YeuCauDoiCa $ban_ghi, array $data, ?string $ip): YeuCauDoiCa
    {
        return DB::transaction(function () use ($tai_khoan, $ban_ghi, $data, $ip) {
            if (! $ban_ghi->lich_dich_id) {
                $this->invalid('Yêu cầu cũ không có đủ hai lịch để xử lý.');
            }
            $pair = $this->lockSchedules([$ban_ghi->lich_lam_viec_id, $ban_ghi->lich_dich_id]);
            [$first, $second] = $pair;
            [$actor, $employees] = $this->people($tai_khoan, [$ban_ghi->nhan_vien_gui_id, $ban_ghi->nhan_vien_nhan_id]);
            $locked = YeuCauDoiCa::lockForUpdate()->findOrFail($ban_ghi->id);
            $action = $data['action'];

            if (in_array($action, ['accept', 'decline'], true)) {
                abort_unless($actor->isEmployee() && $actor->employee->id === $locked->nhan_vien_nhan_id, 403);
                $this->assertPending($locked, ['pending']);
                if ($action === 'decline') {
                    $locked->thoi_diem_phan_hoi = $this->clock->now();

                    return $this->recordDecision($locked, $actor, 'declined', $data['reason'], $ip);
                }
            } else {
                abort_unless(in_array($action, ['approve', 'reject'], true), 422);
                abort_unless($this->policy->review($actor, $locked, $pair), 403);
                $this->assertPending($locked, ['accepted']);
                if ($action === 'reject') {
                    $this->assertVersion($data, $this->exchangeVersion($locked, $pair));

                    return $this->recordDecision($locked, $actor, 'rejected', $data['reason'], $ip);
                }
            }
            $this->lockReferences($pair);
            $this->assertVersion($data, $this->exchangeVersion($locked, $pair));
            abort_unless($locked->phien_ban_dong_y === $this->pairVersion($pair)
                && $first->nhan_vien_id === $locked->nhan_vien_gui_id && $second->nhan_vien_id === $locked->nhan_vien_nhan_id,
                409, 'Lịch đã thay đổi. Vui lòng tạo yêu cầu mới.');

            $this->preparePair($pair, $employees);
            if ($action === 'accept') {
                $locked->thoi_diem_phan_hoi = $this->clock->now();

                return $this->recordDecision($locked, $actor, 'accepted', $data['reason'] ?? null, $ip);
            }

            // Keep the schedule IDs attached to their original employees. Swap
            // the shift/date slots only after checking each target date.
            $left = ['shift_id' => $second->ca_lam_viec_id, 'work_date' => $second->ngay_lam_viec->toDateString()];
            $right = ['shift_id' => $first->ca_lam_viec_id, 'work_date' => $first->ngay_lam_viec->toDateString()];
            $firstShift = $first->shift;
            $first->update($left);
            $second->update($right);
            $first->setRelation('shift', $second->shift);
            $second->setRelation('shift', $firstShift);
            $locked->lich_su_lich_lam = [...$locked->lich_su_lich_lam, 'after' => $pair->map($this->snapshot(...))->all()];

            return $this->recordDecision($locked, $actor, 'approved', $data['reason'], $ip);
        }, 5);
    }

    public function compatibleCandidates(LichLamViec $source, Collection $candidates): Collection
    {
        if ($candidates->isEmpty()) {
            return $candidates;
        }
        $dates = $candidates->pluck('ngay_lam_viec')->push($source->ngay_lam_viec)->sort();
        $start = $dates->first()->toImmutable()->subDay()->toDateString();
        $end = $dates->last()->toImmutable()->addDay()->toDateString();
        $ids = $candidates->pluck('nhan_vien_id')->push($source->nhan_vien_id)->unique();
        $schedules = LichLamViec::whereIn('nhan_vien_id', $ids)->whereBetween('ngay_lam_viec', [$start, $end])
            ->with('shift')->get()->groupBy('nhan_vien_id');
        $leave = YeuCauNghiPhep::whereIn('nhan_vien_id', $ids)->where('trang_thai', 'approved')
            ->whereDate('ngay_bat_dau', '<=', $end)->whereDate('ngay_ket_thuc', '>=', $start)->get()->groupBy('nhan_vien_id');

        return $candidates->filter(function (LichLamViec $candidate) use ($source, $schedules, $leave) {
            if ($source->ca_lam_viec_id === $candidate->ca_lam_viec_id && $source->ngay_lam_viec->eq($candidate->ngay_lam_viec)) {
                return false;
            }
            try {
                foreach ([[$source, $candidate], [$candidate, $source]] as [$owned, $target]) {
                    $nhan_vien = $owned->nhan_vien_id;
                    $this->rules->kiemTraKhongTrungLichNghi($nhan_vien, $owned->shift, $owned->ngay_lam_viec->toDateString(), $leave->get($nhan_vien, collect()));
                    $this->rules->kiemTraPhanCa($nhan_vien, $target->shift, $target->ngay_lam_viec->toDateString(),
                        $schedules->get($nhan_vien, collect())->where('id', '!=', $owned->id), false, $leave->get($nhan_vien, collect()));
                }

                return true;
            } catch (ValidationException) {
                return false;
            }
        })->values();
    }

    public function leaveSchedules(YeuCauNghiPhep $ban_ghi, bool $lock = false): Collection
    {
        $start = $ban_ghi->ngay_bat_dau->toDateString();
        $end = $ban_ghi->ngay_ket_thuc->toDateString();
        $range = $this->rules->leaveInterval($start, $end);
        $query = LichLamViec::where('nhan_vien_id', $ban_ghi->nhan_vien_id)
            ->where(fn ($q) => $q->where('trang_thai', '!=', 'cancelled')->orWhereHas('attendance')
                ->orWhereNotNull('gio_vao')->orWhereNotNull('gio_ra'))
            ->whereBetween('ngay_lam_viec', [$range[0]->subDay()->toDateString(), $end])
            ->with(['shift', 'attendance'])->orderBy('id');
        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->get()->filter(fn (LichLamViec $row) => $this->rules->overlaps(
            $range, $this->rules->interval($row->shift, $row->ngay_lam_viec->toDateString()),
        ))->values();
    }

    private function assertNoLeaveAttendance(YeuCauNghiPhep $ban_ghi): void
    {
        [$start, $end] = $this->rules->leaveInterval($ban_ghi->ngay_bat_dau->toDateString(), $ban_ghi->ngay_ket_thuc->toDateString());
        $from = $start->utc()->toDateTimeString();
        $until = $end->utc()->toDateTimeString();
        $conflict = ChamCong::where('nhan_vien_id', $ban_ghi->nhan_vien_id)->where(fn ($q) => $q
            ->where(fn ($interval) => $interval->whereColumn('thoi_diem_vao', '<', 'thoi_diem_ra')
                ->where('thoi_diem_vao', '<', $until)->where('thoi_diem_ra', '>', $from))
            ->orWhere(fn ($open) => $open->whereNull('thoi_diem_ra')
                ->where('thoi_diem_vao', '>=', $from)->where('thoi_diem_vao', '<', $until))
            ->orWhere(fn ($invalid) => $invalid
                ->where(fn ($timestamps) => $timestamps->whereNull('thoi_diem_vao')->orWhereColumn('thoi_diem_ra', '<', 'thoi_diem_vao'))
                ->where(fn ($point) => $point
                    ->where(fn ($in) => $in->where('thoi_diem_vao', '>=', $from)->where('thoi_diem_vao', '<', $until))
                    ->orWhere(fn ($out) => $out->where('thoi_diem_ra', '>', $from)->where('thoi_diem_ra', '<=', $until)))))
            ->lockForUpdate()->first();
        if ($conflict) {
            $this->invalid('Có dữ liệu chấm công thực tế trong kỳ nghỉ cần đối soát.');
        }
    }

    public function leaveVersion(YeuCauNghiPhep $ban_ghi, Collection $schedules): string
    {
        return $this->hash([$ban_ghi->id, $ban_ghi->trang_thai, $ban_ghi->ngay_bat_dau->toDateString(), $ban_ghi->ngay_ket_thuc->toDateString(),
            $schedules->map(fn ($row) => [$this->clock->scheduleVersion($row), $row->attendance?->phien_ban])->all()]);
    }

    public function exchangeVersion(YeuCauDoiCa $ban_ghi, Collection $pair): string
    {
        return $this->hash([$ban_ghi->id, $ban_ghi->trang_thai, $ban_ghi->phien_ban_dong_y, $this->pairVersion($pair)]);
    }

    public function snapshot(LichLamViec $row): array
    {
        return [
            'id' => $row->id, 'employee_id' => $row->nhan_vien_id, 'shift_id' => $row->ca_lam_viec_id,
            'store_id' => $row->cua_hang_id, 'work_date' => $row->ngay_lam_viec->toDateString(),
            'shift_name' => $row->shift->ten, 'start_time' => $row->shift->gio_bat_dau, 'end_time' => $row->shift->gio_ket_thuc,
            'status' => $row->trang_thai, 'attendance_version' => $row->phien_ban_cham_cong ?? 0,
        ];
    }

    private function pairVersion(Collection $pair): string
    {
        return $this->hash($pair->map(fn ($row) => [$this->clock->scheduleVersion($row), $row->attendance?->phien_ban])->all());
    }

    private function hash(array $value): string
    {
        return hash('sha256', json_encode($value, JSON_THROW_ON_ERROR));
    }

    private function lockSchedules(array $ids): Collection
    {
        $locked = LichLamViec::whereKey($ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        if (count(array_unique($ids)) !== 2 || $locked->count() !== 2) {
            $this->invalid('Cần hai lịch làm việc khác nhau và còn tồn tại.');
        }

        return collect($ids)->map(fn ($id) => $locked->get($id));
    }

    private function people(TaiKhoan $tai_khoan, array $ids): array
    {
        $actorId = $tai_khoan->employee?->id;
        $employees = NhanVien::whereKey(array_values(array_filter([...$ids, $actorId])))
            ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        $actor = TaiKhoan::lockForUpdate()->find($tai_khoan->id);
        abort_unless($actor && $actor->session_version === (int) $tai_khoan->session_version, 403);
        $actor->setRelation('employee', $employees->get($actorId));
        abort_unless(($actorId === null || $actor->employee?->tai_khoan_id === $actor->id) && $actor->duDieuKienTruyCap(), 403);

        return [$actor, $employees];
    }

    private function lockReferences(Collection $pair): void
    {
        foreach ($pair->sortBy('id') as $lich_lam) {
            $lich_lam->setRelation('attendance', $lich_lam->attendance()->lockForUpdate()->first());
        }
        $shifts = CaLamViec::withTrashed()->whereKey($pair->pluck('ca_lam_viec_id')->unique()->sort()->values()->all())
            ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        foreach ($pair as $lich_lam) {
            $lich_lam->setRelation('shift', $shifts->get($lich_lam->ca_lam_viec_id));
        }
    }

    private function preparePair(Collection $pair, Collection $employees): void
    {
        if (! $pair->first()->relationLoaded('shift')) {
            $this->lockReferences($pair);
        }
        [$first, $second] = $pair;
        if ($first->nhan_vien_id === $second->nhan_vien_id || $first->cua_hang_id !== $second->cua_hang_id) {
            $this->invalid('Chỉ đổi ca với một nhân viên khác cùng cửa hàng.');
        }
        if ($first->ca_lam_viec_id === $second->ca_lam_viec_id && $first->ngay_lam_viec->eq($second->ngay_lam_viec)) {
            $this->invalid('Hai lịch có cùng ngày và ca làm, không cần đổi ca.');
        }
        AssignmentReferences::lockStore($first->cua_hang_id);
        foreach ([[$first, $second], [$second, $first]] as [$owned, $target]) {
            $nhan_vien = $employees->get($owned->nhan_vien_id);
            if (! $nhan_vien?->dang_hoat_dong || $nhan_vien->cua_hang_id !== $owned->cua_hang_id || ! $nhan_vien->user?->isEmployee()
                || ! $owned->shift->dang_hoat_dong || $owned->shift->trashed() || $owned->shift->cua_hang_id !== $owned->cua_hang_id
                || $owned->trang_thai !== 'scheduled' || $this->rules->hasAttendance($owned)
                || $this->rules->interval($owned->shift, $owned->ngay_lam_viec->toDateString())[0]->lte($this->clock->now())) {
                $this->invalid('Nhân viên hoặc ca làm không còn đủ điều kiện đổi ca.');
            }
            $this->rules->kiemTraKhongTrungLichNghi($nhan_vien->id, $owned->shift, $owned->ngay_lam_viec->toDateString());
            $date = $target->ngay_lam_viec->toImmutable();
            $existing = LichLamViec::where('nhan_vien_id', $nhan_vien->id)->whereKeyNot($owned->id)
                ->whereBetween('ngay_lam_viec', [$date->subDay()->toDateString(), $date->addDay()->toDateString()])
                ->orderBy('id')->lockForUpdate()->with('shift')->get();
            $this->rules->kiemTraPhanCa($nhan_vien->id, $target->shift, $date->toDateString(), $existing);
        }
    }

    private function assertAvailablePair(Collection $pair): void
    {
        $ids = $pair->pluck('id');
        if (YeuCauDoiCa::whereIn('trang_thai', ['pending', 'accepted'])
            ->where(fn ($q) => $q->whereIn('lich_lam_viec_id', $ids)->orWhereIn('lich_dich_id', $ids))
            ->lockForUpdate()->first()) {
            $this->invalid('Đã có yêu cầu đổi ca đang xử lý cho lịch này.');
        }
    }

    private function recordDecision(YeuCauNghiPhep|YeuCauDoiCa $ban_ghi, TaiKhoan $actor, string $status, ?string $reason, ?string $ip): YeuCauNghiPhep|YeuCauDoiCa
    {
        $before = $ban_ghi->getOriginal('status');
        $ban_ghi->trang_thai = $status;
        if ($status !== 'accepted') {
            $ban_ghi->thoi_diem_xu_ly = $this->clock->now();
            $ban_ghi->ghi_chu_nguoi_duyet = $reason;
            $ban_ghi->nguoi_duyet_id = $actor->id;
        }
        $ban_ghi->save();
        NhatKyHoatDong::create([
            'user_id' => $actor->id, 'action' => $ban_ghi::TEN_BANG_LICH_SU.'.'.$status, 'table_name' => $ban_ghi::TEN_BANG_LICH_SU,
            'record_id' => $ban_ghi->id, 'old_values' => ['status' => $before],
            'new_values' => ['status' => $status, 'reason' => $reason, 'schedule_history' => $ban_ghi->lich_su_lich_lam],
            'ip_address' => $ip,
        ]);

        return $ban_ghi;
    }

    private function assertPending(YeuCauNghiPhep|YeuCauDoiCa $ban_ghi, array $allowed): void
    {
        if (! in_array($ban_ghi->trang_thai, $allowed, true)) {
            $this->invalid('Không thể thực hiện thao tác với trạng thái hiện tại.');
        }
    }

    private function assertVersion(array $data, string $version): void
    {
        abort_unless(isset($data['version']) && hash_equals($version, $data['version']), 409, 'Dữ liệu đã thay đổi. Hãy tải lại yêu cầu.');
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['request' => $message]);
    }
}
