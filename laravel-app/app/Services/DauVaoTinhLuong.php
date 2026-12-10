<?php

namespace App\Services;

use App\Models\ChamCong;
use App\Models\NhanVien;
use App\Models\YeuCauNghiPhep;
use App\Models\KyLuong;
use App\Models\ChucVu;
use App\Models\LichLamViec;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

class DauVaoTinhLuong
{
    public function __construct(private DongHoChamCong $clock, private LichSuCheDoLuong $history) {}

    public function collect(KyLuong $ky_luong, NhanVien $nhan_vien, ?string $basis, bool $locked = false, int $version = 3): array
    {
        $start = $ky_luong->ngay_bat_dau->toDateString();
        $end = $ky_luong->ngay_ket_thuc->toDateString();
        $timezone = config('attendance.timezone');
        $startUtc = CarbonImmutable::parse($start, $timezone)->utc();
        $endUtc = CarbonImmutable::parse($end, $timezone)->addDay()->utc();

        $employment = $version >= 3 ? $this->history->employment($nhan_vien, $startUtc, $endUtc) : null;
        $positionIds = array_filter([$nhan_vien->chuc_vu_id, $employment['position']['value'] ?? null]);
        $positionQuery = ChucVu::withTrashed()->whereKey(array_values(array_unique($positionIds)))->orderBy('id');
        $positions = ($locked ? $positionQuery->lockForUpdate() : $positionQuery)->get()->keyBy('id');
        $chuc_vu = $positions->get($nhan_vien->chuc_vu_id);
        $evidence = $employment
            ? $this->history->evidence($employment, $basis, $startUtc, $endUtc, $locked)
            : $this->history->legacyEvidence($nhan_vien, $basis, $startUtc, $endUtc);

        $overlappingAttendance = $this->clock->overlappingIntervals();
        $overlappingLeave = $this->clock->overlappingApprovedLeave();
        $eligible = $this->clock->applyPayrollEligibility(
            ChamCong::where('cham_cong.nhan_vien_id', $nhan_vien->id)->select('cham_cong.id')
        );
        $candidates = ChamCong::query()
            ->leftJoinSub($eligible, 'eligible_attendance', 'eligible_attendance.id', '=', 'cham_cong.id')
            ->leftJoin('lich_lam_viec as source_schedule', 'source_schedule.id', '=', 'cham_cong.lich_lam_viec_id')
            ->where(fn (Builder $query) => $query->where('cham_cong.nhan_vien_id', $nhan_vien->id)
                ->orWhere('source_schedule.nhan_vien_id', $nhan_vien->id))
            ->where(function (Builder $query) use ($start, $end, $startUtc, $endUtc) {
                $query->where(fn (Builder $linked) => $linked->whereDate('source_schedule.ngay_lam_viec', '>=', $start)
                    ->whereDate('source_schedule.ngay_lam_viec', '<=', $end))
                    ->orWhere(function (Builder $unlinked) use ($startUtc, $endUtc) {
                        $unlinked->whereNull('source_schedule.id')->where(function (Builder $actual) use ($startUtc, $endUtc) {
                            $actual->where(fn (Builder $in) => $in->where('cham_cong.thoi_diem_vao', '>=', $startUtc)
                                ->where('cham_cong.thoi_diem_vao', '<', $endUtc))
                                ->orWhere(fn (Builder $out) => $out->where('cham_cong.thoi_diem_ra', '>', $startUtc)
                                    ->where('cham_cong.thoi_diem_ra', '<', $endUtc))
                                ->orWhere(fn (Builder $spanning) => $spanning->where('cham_cong.thoi_diem_vao', '<', $startUtc)
                                    ->where('cham_cong.thoi_diem_ra', '>=', $endUtc));
                        });
                    });
            })
            ->select('cham_cong.*', 'source_schedule.ngay_lam_viec', 'source_schedule.cua_hang_id', 'source_schedule.trang_thai as schedule_status',
                'source_schedule.nhan_vien_id as scheduled_employee_id', 'source_schedule.ca_lam_viec_id as scheduled_shift_id',
                'eligible_attendance.id as eligible_attendance_id')
            ->selectRaw('EXISTS ('.$overlappingAttendance->toSql().') AS has_actual_overlap', $overlappingAttendance->getBindings())
            ->selectRaw('EXISTS ('.$overlappingLeave->toSql().') AS has_approved_leave_overlap', $overlappingLeave->getBindings())
            ->orderBy('cham_cong.id');
        $attendance = [];
        $issues = [];
        $seconds = 0;
        foreach ($candidates->cursor() as $row) {
            if ($row->thoi_diem_vao === null && $row->thoi_diem_ra === null && $row->schedule_status === 'cancelled') {
                continue;
            }
            $included = $row->eligible_attendance_id !== null;
            $duration = $included ? $row->thoi_diem_ra->timestamp - $row->thoi_diem_vao->timestamp : null;
            $attendance[] = [
                'id' => $row->id,
                'revision' => $row->phien_ban,
                'schedule_id' => $row->lich_lam_viec_id,
                'work_date' => $row->ngay_lam_viec === null ? null : substr($row->ngay_lam_viec, 0, 10),
                'store_id' => $row->cua_hang_id,
                'shift_id' => $row->ca_lam_viec_id,
                'scheduled_shift_id' => $row->scheduled_shift_id,
                'scheduled_employee_id' => $row->scheduled_employee_id,
                'schedule_status' => $included ? null : $row->schedule_status,
                'check_in_at' => $row->thoi_diem_vao?->toIso8601String(),
                'check_out_at' => $row->thoi_diem_ra?->toIso8601String(),
                'overtime_minutes' => $row->so_phut_tang_ca,
                'seconds' => $duration,
            ];
            $seconds += $duration ?? 0;
            if (! $included) {
                $issues[] = [
                    'attendance_id' => $row->id,
                    'reason' => $this->clock->reconciliationReason($row) ?? match (true) {
                        $row->ngay_lam_viec === null => 'unlinked_attendance',
                        $row->thoi_diem_ra === null && $row->thoi_diem_vao !== null => 'missing_checkout',
                        default => 'ineligible_attendance',
                    },
                ];
            }
        }

        $schedules = [];
        $unfinishedUntil = null;
        $assigned = LichLamViec::where('nhan_vien_id', $nhan_vien->id)->whereBetween('ngay_lam_viec', [$start, $end])
            ->with(['shift', 'attendance'])->orderBy('id')->get();
        foreach ($assigned as $lich_lam) {
            [$startsAt, $endsAt] = $this->clock->interval($lich_lam);
            $ban_ghi = $this->clock->record($lich_lam);
            $schedules[] = [
                'id' => $lich_lam->id, 'version' => $lich_lam->phien_ban_cham_cong,
                'date' => $lich_lam->ngay_lam_viec->toDateString(), 'status' => $lich_lam->trang_thai,
                'shift_id' => $lich_lam->ca_lam_viec_id, 'store_id' => $lich_lam->cua_hang_id,
                'starts_at' => $startsAt->toIso8601String(), 'ends_at' => $endsAt->toIso8601String(),
            ];
            if ($lich_lam->trang_thai === 'cancelled') {
                continue;
            }
            $deadline = $ban_ghi?->thoi_diem_ra ?? $this->clock->closesAt($endsAt)->addSecond();
            if ($unfinishedUntil === null || $deadline->gt($unfinishedUntil)) {
                $unfinishedUntil = $deadline;
            }
            if ($ban_ghi === null && ($lich_lam->trang_thai !== 'scheduled' || $lich_lam->gio_vao !== null || $lich_lam->gio_ra !== null)) {
                $issues[] = ['reason' => 'schedule_attendance_missing', 'schedule_id' => $lich_lam->id];
            }
        }

        return [
            'version' => $version,
            'start_date' => $start,
            'end_date' => $end,
            'employee_id' => $nhan_vien->id,
            'employee_code' => $nhan_vien->ma_nhan_vien,
            'employee_name' => $nhan_vien->user()->withTrashed()->value('ten'),
            'store_id' => $nhan_vien->cua_hang_id,
            'store_name' => $nhan_vien->store()->withTrashed()->value('ten'),
            'position_id' => $chuc_vu?->id,
            'hire_date' => $nhan_vien->ngay_vao_lam?->toDateString(),
            'employment_active' => $nhan_vien->dang_hoat_dong,
            'deleted_at' => $nhan_vien->deleted_at?->toIso8601String(),
            'basis' => $basis,
            'current_position_rate' => match ($basis) {
                'hourly' => $chuc_vu?->luong_theo_gio,
                'fixed' => $chuc_vu?->luong_co_ban,
                default => null,
            },
            'attendance' => $attendance,
            'approved_leave' => YeuCauNghiPhep::where('nhan_vien_id', $nhan_vien->id)->where('trang_thai', 'approved')
                ->whereDate('ngay_bat_dau', '<=', $end)->whereDate('ngay_ket_thuc', '>=', $start)
                ->orderBy('id')->get(['id', 'cua_hang_id', 'ngay_bat_dau', 'ngay_ket_thuc', 'loai_nghi_phep'])
                ->map(fn (YeuCauNghiPhep $leave) => [
                    'id' => $leave->id,
                    'store_id' => $leave->cua_hang_id,
                    'start_date' => $leave->ngay_bat_dau->toDateString(),
                    'end_date' => $leave->ngay_ket_thuc->toDateString(),
                    'type' => $leave->loai_nghi_phep,
                ])->all(),
            'issues' => $issues,
            'seconds' => $seconds,
            'schedules' => $schedules,
            'period_ends_at' => $endUtc->toIso8601String(),
            'unfinished_until' => $unfinishedUntil?->toIso8601String(),
            'compensation_history' => $evidence,
        ];
    }

    public function confirmationBlocker(array $inputs): ?string
    {
        $now = $this->clock->now();
        if ($now->lt(CarbonImmutable::parse($inputs['period_ends_at']))) {
            return 'payroll_period_open';
        }

        return $inputs['unfinished_until'] && $now->lt(CarbonImmutable::parse($inputs['unfinished_until']))
            ? 'unfinished_scheduled_work'
            : null;
    }

    public function hash(array $inputs): string
    {
        return hash('sha256', json_encode($inputs, JSON_THROW_ON_ERROR));
    }
}
