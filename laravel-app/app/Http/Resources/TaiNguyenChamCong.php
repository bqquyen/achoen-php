<?php

namespace App\Http\Resources;

use App\Services\DongHoChamCong;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaiNguyenChamCong extends JsonResource
{
    public function __construct($resource, private CarbonImmutable $now)
    {
        parent::__construct($resource);
    }

    public function toArray(Request $request): array
    {
        $clock = app(DongHoChamCong::class);
        [$start, $end] = $clock->interval($this->resource);
        $record = $clock->record($this->resource);
        $breakMinutes = $record?->so_phut_nghi_du_kien ?? $this->shift->so_phut_nghi ?? 0;
        $in = $record?->thoi_diem_vao;
        $out = $record?->thoi_diem_ra;

        $status = $clock->state($this->resource, $this->now);
        $eligible = $status === 'completed';

        return [
            'id' => $record?->id,
            'schedule_id' => $this->id,
            'work_date' => $this->ngay_lam_viec->toDateString(),
            'employee' => ['id' => $this->nhan_vien_id, 'code' => $this->employee?->ma_nhan_vien, 'name' => $this->employee?->user?->ten],
            'store' => ['id' => $this->cua_hang_id, 'name' => $this->store?->ten],
            'shift' => ['id' => $this->ca_lam_viec_id, 'name' => $this->shift->ten],
            'scheduled_start_at' => $start->toIso8601String(),
            'scheduled_end_at' => $end->toIso8601String(),
            'scheduled_break_minutes' => $breakMinutes,
            'scheduled_work_seconds' => max(0, $end->timestamp - $start->timestamp - 60 * $breakMinutes),
            'check_in_at' => $in?->toIso8601String(),
            'check_out_at' => $out?->toIso8601String(),
            'actual_work_seconds' => $eligible ? $out->timestamp - $in->timestamp : null,
            'late_minutes' => $in && ! $clock->invalidChronology($record) ? $record->so_phut_di_muon : null,
            'early_leave_minutes' => $in && $out && ! $clock->invalidChronology($record) ? $record->so_phut_ve_som : null,
            'schedule_version' => $clock->scheduleVersion($this->resource),
            'status' => $status,
            'reconciliation_reason' => $clock->reconciliationReason($record),
            'payroll_eligible' => $eligible,
            'revision' => $record?->phien_ban ?? 0,
        ];
    }
}
