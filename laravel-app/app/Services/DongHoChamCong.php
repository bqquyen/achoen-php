<?php

namespace App\Services;

use App\Models\ChamCong;
use App\Models\LichLamViec;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;

class DongHoChamCong
{
    public const STATES = ['not_checked_in', 'checked_in', 'completed', 'missing_checkout', 'absent', 'requires_reconciliation'];

    public function now(): CarbonImmutable
    {
        return CarbonImmutable::now('UTC')->startOfSecond();
    }

    /** @return array{CarbonImmutable, CarbonImmutable} */
    public function interval(LichLamViec $lich_lam): array
    {
        $ban_ghi = $this->record($lich_lam);
        if ($ban_ghi?->bat_dau_du_kien && $ban_ghi->ket_thuc_du_kien) {
            return [$ban_ghi->bat_dau_du_kien, $ban_ghi->ket_thuc_du_kien];
        }

        [$start, $end] = $lich_lam->shift->khoangThoiGian($lich_lam->ngay_lam_viec->toDateString(), config('attendance.timezone'));

        return [$start->toImmutable()->utc(), $end->toImmutable()->utc()];
    }

    public function record(LichLamViec $lich_lam): ?ChamCong
    {
        $ban_ghi = $lich_lam->attendance;

        return $ban_ghi?->khopLichLamViec($lich_lam) ? $ban_ghi : null;
    }

    public function opensAt(CarbonImmutable $start): CarbonImmutable
    {
        return $start->subMinutes(max(0, config('attendance.check_in_lead_minutes')));
    }

    public function closesAt(CarbonImmutable $end): CarbonImmutable
    {
        return $end->addMinutes(max(0, config('attendance.check_out_grace_minutes')));
    }

    public function scheduleVersion(LichLamViec $lich_lam): string
    {
        [$start, $end] = $this->interval($lich_lam);
        $breakMinutes = $this->record($lich_lam)?->so_phut_nghi_du_kien ?? $lich_lam->shift->so_phut_nghi ?? 0;

        return hash('sha256', implode('|', [
            $lich_lam->id, $lich_lam->phien_ban_cham_cong ?? 0, $lich_lam->nhan_vien_id, $lich_lam->cua_hang_id,
            $lich_lam->ca_lam_viec_id, $lich_lam->ngay_lam_viec->toDateString(), $lich_lam->trang_thai,
            $start->timestamp, $end->timestamp, $breakMinutes,
        ]));
    }

    public function invalidChronology(?ChamCong $ban_ghi): bool
    {
        return $ban_ghi?->thoi_diem_ra !== null
            && ($ban_ghi->thoi_diem_vao === null || $ban_ghi->thoi_diem_ra->lt($ban_ghi->thoi_diem_vao));
    }

    public function reconciliationReason(?ChamCong $ban_ghi): ?string
    {
        if ($this->invalidChronology($ban_ghi)) {
            return 'invalid_timestamps';
        }

        return match (true) {
            (bool) $ban_ghi?->has_actual_overlap => 'overlapping_intervals',
            (bool) $ban_ghi?->has_approved_leave_overlap => 'approved_leave_overlap',
            default => null,
        };
    }

    /**
     * Correlates to the outer attendances row. The other interval is deliberately
     * independent of work date, store, schedule linkage and viewer visibility.
     */
    public function overlappingIntervals(): QueryBuilder
    {
        return DB::table('cham_cong as conflicting_attendance')->selectRaw('1')
            ->whereColumn('conflicting_attendance.nhan_vien_id', 'cham_cong.nhan_vien_id')
            ->whereColumn('conflicting_attendance.id', '!=', 'cham_cong.id')
            ->whereColumn('cham_cong.thoi_diem_vao', '<', 'cham_cong.thoi_diem_ra')
            ->whereColumn('conflicting_attendance.thoi_diem_vao', '<', 'conflicting_attendance.thoi_diem_ra')
            ->whereColumn('conflicting_attendance.thoi_diem_vao', '<', 'cham_cong.thoi_diem_ra')
            ->whereColumn('conflicting_attendance.thoi_diem_ra', '>', 'cham_cong.thoi_diem_vao');
    }

    /**
     * Business dates use Asia/Ho_Chi_Minh (UTC+07:00). Use database date
     * arithmetic so MySQL installations need no time zone tables.
     */
    public function overlappingApprovedLeave(?CarbonImmutable $in = null, ?CarbonImmutable $out = null): QueryBuilder
    {
        $query = DB::table('yeu_cau_nghi_phep')->selectRaw('1')
            ->where('yeu_cau_nghi_phep.trang_thai', 'approved')->whereNull('yeu_cau_nghi_phep.deleted_at');
        $sqlite = $query->getConnection()->getDriverName() === 'sqlite';
        $start = $sqlite ? "datetime(yeu_cau_nghi_phep.ngay_bat_dau, '-7 hours')"
            : 'TIMESTAMPADD(HOUR, -7, yeu_cau_nghi_phep.ngay_bat_dau)';
        $end = $sqlite ? "datetime(yeu_cau_nghi_phep.ngay_ket_thuc, '+17 hours')"
            : 'TIMESTAMPADD(HOUR, 17, yeu_cau_nghi_phep.ngay_ket_thuc)';

        if ($in === null) {
            return $query->whereColumn('yeu_cau_nghi_phep.nhan_vien_id', 'cham_cong.nhan_vien_id')
                ->whereColumn('cham_cong.thoi_diem_vao', '<', 'cham_cong.thoi_diem_ra')
                ->whereRaw("cham_cong.thoi_diem_vao < $end AND cham_cong.thoi_diem_ra > $start");
        }

        $inUtc = $in->utc()->toDateTimeString();
        $query->whereRaw("? < $end", [$inUtc]);
        if ($out === null) {
            return $query->whereRaw("? >= $start", [$inUtc]);
        }

        return $query->whereRaw("? < ? AND ? > $start", [$inUtc, $out->utc()->toDateTimeString(), $out->utc()->toDateTimeString()]);
    }

    /** Apply to attendance queries using the unaliased attendances table. */
    public function applyPayrollEligibility(Builder $query): Builder
    {
        return $query->whereNotNull('cham_cong.thoi_diem_vao')
            ->whereColumn('cham_cong.thoi_diem_ra', '>=', 'cham_cong.thoi_diem_vao')
            ->whereNotExists($this->overlappingIntervals())
            ->whereNotExists($this->overlappingApprovedLeave())
            ->whereExists(DB::table('lich_lam_viec as eligible_schedule')->selectRaw('1')
                ->whereColumn('eligible_schedule.id', 'cham_cong.lich_lam_viec_id')
                ->whereColumn('eligible_schedule.nhan_vien_id', 'cham_cong.nhan_vien_id')
                ->where(fn (QueryBuilder $link) => $link->whereNull('cham_cong.ca_lam_viec_id')
                    ->orWhereColumn('eligible_schedule.ca_lam_viec_id', 'cham_cong.ca_lam_viec_id'))
                ->where('eligible_schedule.trang_thai', '!=', 'cancelled'));
    }

    public function state(LichLamViec $lich_lam, CarbonImmutable $now): string
    {
        $ban_ghi = $this->record($lich_lam);
        [, $end] = $this->interval($lich_lam);

        return match (true) {
            $lich_lam->trang_thai === 'cancelled' => 'cancelled',
            $this->reconciliationReason($ban_ghi) !== null => 'requires_reconciliation',
            $ban_ghi?->thoi_diem_ra !== null => 'completed',
            $ban_ghi?->thoi_diem_vao !== null => $now->gt($this->closesAt($end)) ? 'missing_checkout' : 'checked_in',
            default => $now->gte($end) ? 'absent' : 'not_checked_in',
        };
    }

    public function applyStatus(Builder $query, string $status, CarbonImmutable $now): void
    {
        $query->leftJoin('cham_cong', fn ($join) => $join
            ->on('cham_cong.lich_lam_viec_id', '=', 'lich_lam_viec.id')
            ->on('cham_cong.nhan_vien_id', '=', 'lich_lam_viec.nhan_vien_id')
            ->where(fn ($links) => $links->whereNull('cham_cong.ca_lam_viec_id')
                ->orWhereColumn('cham_cong.ca_lam_viec_id', 'lich_lam_viec.ca_lam_viec_id')))
            ->join('ca_lam_viec', 'ca_lam_viec.id', '=', 'lich_lam_viec.ca_lam_viec_id');

        // Historical snapshots are UTC. For unrecorded schedules compare a local
        // end time against a local cutoff, including the overnight date rollover.
        $localEnd = $query->getConnection()->getDriverName() === 'sqlite'
            ? "datetime(lich_lam_viec.ngay_lam_viec || ' ' || ca_lam_viec.gio_ket_thuc, CASE WHEN ca_lam_viec.gio_ket_thuc < ca_lam_viec.gio_bat_dau THEN '+1 day' ELSE '+0 days' END)"
            : 'TIMESTAMP(DATE_ADD(lich_lam_viec.ngay_lam_viec, INTERVAL (ca_lam_viec.gio_ket_thuc < ca_lam_viec.gio_bat_dau) DAY), ca_lam_viec.gio_ket_thuc)';
        $localNow = $now->setTimezone(config('attendance.timezone'))->toDateTimeString();
        $endBefore = function (Builder $builder, CarbonImmutable $cutoff, string $local, string $operator) use ($localEnd) {
            $builder->where('cham_cong.ket_thuc_du_kien', $operator, $cutoff->toDateTimeString())
                ->orWhere(fn (Builder $legacy) => $legacy->whereNull('cham_cong.ket_thuc_du_kien')
                    ->whereRaw("$localEnd $operator ?", [$local]));
        };

        if ($status === 'completed') {
            $this->applyPayrollEligibility($query);

            return;
        }

        if ($status === 'requires_reconciliation') {
            $query->whereNotNull('cham_cong.thoi_diem_ra')->where(fn (Builder $builder) => $builder
                ->whereNull('cham_cong.thoi_diem_vao')
                ->orWhereColumn('cham_cong.thoi_diem_ra', '<', 'cham_cong.thoi_diem_vao')
                ->orWhereExists($this->overlappingIntervals())
                ->orWhereExists($this->overlappingApprovedLeave()));

            return;
        }

        if (in_array($status, ['checked_in', 'missing_checkout'], true)) {
            $cutoff = $now->subMinutes(max(0, config('attendance.check_out_grace_minutes')));
            $operator = $status === 'checked_in' ? '>=' : '<';
            $query->whereNotNull('cham_cong.thoi_diem_vao')->whereNull('cham_cong.thoi_diem_ra')
                ->where(fn (Builder $builder) => $endBefore($builder, $cutoff, $cutoff->setTimezone(config('attendance.timezone'))->toDateTimeString(), $operator));

            return;
        }

        $query->whereNull('cham_cong.thoi_diem_vao')->whereNull('cham_cong.thoi_diem_ra')->where(fn (Builder $builder) => $endBefore(
            $builder, $now, $localNow, $status === 'absent' ? '<=' : '>',
        ));
    }

    public function calculate(ChamCong $ban_ghi, CarbonImmutable $start, CarbonImmutable $end): void
    {
        $in = $ban_ghi->thoi_diem_vao;
        $out = $ban_ghi->thoi_diem_ra;
        $ban_ghi->so_phut_di_muon = $this->minutesOutside($in->timestamp - $start->timestamp, 'late_grace_minutes');
        $ban_ghi->so_phut_ve_som = $out
            ? $this->minutesOutside($end->timestamp - $out->timestamp, 'early_grace_minutes') : 0;
        $ban_ghi->so_giay_lam_thuc_te = $out ? $out->timestamp - $in->timestamp : null;
        $ban_ghi->trang_thai = $out ? 'completed' : 'checked_in';
    }

    private function minutesOutside(int $seconds, string $grace): int
    {
        return $seconds > max(0, config("attendance.$grace")) * 60 ? (int) ceil($seconds / 60) : 0;
    }
}
