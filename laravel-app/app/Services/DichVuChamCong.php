<?php

namespace App\Services;

use App\Models\ChamCong;
use App\Models\NhatKyHoatDong;
use App\Models\NhanVien;
use App\Models\CaLamViec;
use App\Models\CuaHang;
use App\Models\TaiKhoan;
use App\Models\LichLamViec;
use App\Policies\ChinhSachChamCong;
use Carbon\CarbonImmutable;
use App\Support\CotNghiepVu;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DichVuChamCong
{
    public function __construct(private DongHoChamCong $clock, private ChinhSachChamCong $policy) {}

    public function coTheChamCong(LichLamViec $lich_lam, CarbonImmutable $now, bool $checkout): bool
    {
        $state = $this->clock->state($lich_lam, $now);
        [$start, $end] = $this->clock->interval($lich_lam);
        $ban_ghi = $lich_lam->attendance;

        if (! $lich_lam->employee?->dang_hoat_dong || $lich_lam->employee->cua_hang_id !== $lich_lam->cua_hang_id
            || ! $lich_lam->store?->dang_hoat_dong || $lich_lam->store->trashed() || ! $lich_lam->shift->dang_hoat_dong || $lich_lam->shift->trashed()
            || $lich_lam->shift->cua_hang_id !== $lich_lam->cua_hang_id
            || ($ban_ghi && ! $ban_ghi->khopLichLamViec($lich_lam))) {
            return false;
        }

        return $checkout
            ? $state === 'checked_in' && $lich_lam->trang_thai === 'in_progress' && $now->gte($ban_ghi->thoi_diem_vao)
            : $state === 'not_checked_in' && $lich_lam->trang_thai === 'scheduled' && ! $ban_ghi
                && $lich_lam->gio_vao === null && $lich_lam->gio_ra === null
                && $now->gte($this->clock->opensAt($start)) && $now->lt($end);
    }

    public function coTheHieuChinh(LichLamViec $lich_lam, CarbonImmutable $now): bool
    {
        [$start] = $this->clock->interval($lich_lam);

        return in_array($lich_lam->trang_thai, ['scheduled', 'in_progress', 'completed', 'absent'], true)
            && $now->gte($start)
            && ($lich_lam->attendance
                ? $lich_lam->attendance->khopLichLamViec($lich_lam)
                : $lich_lam->employee && ! $lich_lam->employee->trashed() && ! $lich_lam->shift->trashed()
                    && $lich_lam->store && ! $lich_lam->store->trashed());
    }

    public function punch(TaiKhoan $tai_khoan, int $lich_lam_id, bool $checkout): LichLamViec
    {
        return DB::transaction(function () use ($tai_khoan, $lich_lam_id, $checkout) {
            [$lich_lam] = $this->lockContext($tai_khoan, $lich_lam_id, false);
            $lich_lam->setRelation('shift', CaLamViec::withTrashed()->lockForUpdate()->findOrFail($lich_lam->ca_lam_viec_id));
            $lich_lam->setRelation('store', CuaHang::lockForUpdate()->find($lich_lam->cua_hang_id));
            $now = $this->clock->now();
            if (! $this->coTheChamCong($lich_lam, $now, $checkout)) {
                $this->invalid($checkout ? 'Không thể chấm công ra cho ca này.' : 'Không thể chấm công vào cho ca này.');
            }

            $in = $checkout ? $lich_lam->attendance->thoi_diem_vao : $now;
            $out = $checkout ? $now : null;
            if (! $checkout) {
                $this->kiemTraKhongTrungLichNghi($lich_lam, $in, $out);
            }
            $this->assertNoOverlap($lich_lam, $in, $out, $now);

            return $this->save($lich_lam, $in, $out);
        }, 3);
    }

    public function correct(TaiKhoan $tai_khoan, int $lich_lam_id, array $data, ?string $ip): LichLamViec
    {
        return DB::transaction(function () use ($tai_khoan, $lich_lam_id, $data, $ip) {
            [$lich_lam, $actor] = $this->lockContext($tai_khoan, $lich_lam_id, true);
            $lich_lam->setRelation('shift', CaLamViec::withTrashed()->lockForUpdate()->findOrFail($lich_lam->ca_lam_viec_id));
            $lich_lam->setRelation('store', CuaHang::withTrashed()->lockForUpdate()->find($lich_lam->cua_hang_id));
            $now = $this->clock->now();
            abort_unless(($lich_lam->attendance?->phien_ban ?? 0) === (int) $data['revision']
                && hash_equals($this->clock->scheduleVersion($lich_lam), $data['schedule_version']), 409,
                'Dữ liệu chấm công đã thay đổi. Vui lòng tải lại.');

            if (! $this->coTheHieuChinh($lich_lam, $now)) {
                $this->invalid('Không thể điều chỉnh chấm công cho ca này.');
            }

            [$start, $end] = $this->clock->interval($lich_lam);
            $margin = max(0, config('attendance.correction_margin_minutes'));
            $in = CarbonImmutable::parse($data['check_in_at'])->utc();
            $out = $data['check_out_at'] === null ? null : CarbonImmutable::parse($data['check_out_at'])->utc();
            if ($in->lt($start->subMinutes($margin)) || $in->gt($end->addMinutes($margin)) || $in->gt($now)) {
                throw ValidationException::withMessages(['check_in_at' => 'Giờ vào phải nằm trong khoảng điều chỉnh của ca và không ở tương lai.']);
            }
            if ($out && ($out->lt($in) || $out->gt($now) || $out->gt($end->addMinutes($margin)))) {
                throw ValidationException::withMessages(['check_out_at' => 'Giờ ra phải từ giờ vào trở đi, nằm trong khoảng điều chỉnh và không ở tương lai.']);
            }

            $this->kiemTraKhongTrungLichNghi($lich_lam, $in, $out);
            $this->assertNoOverlap($lich_lam, $in, $out, $now);
            $before = $this->auditValues($lich_lam);
            $this->save($lich_lam, $in, $out);
            NhatKyHoatDong::create([
                'user_id' => $actor->id,
                'action' => 'attendance.corrected',
                'table_name' => 'attendances',
                'record_id' => $lich_lam->attendance->id,
                'old_values' => $before,
                'new_values' => [...$this->auditValues($lich_lam), 'reason' => $data['reason']],
                'ip_address' => $ip,
            ]);

            return $lich_lam;
        }, 3);
    }

    private function lockContext(TaiKhoan $requestUser, int $lich_lam_id, bool $correction): array
    {
        // Match scheduling's update order. The schedule is the stable lock even
        // before the first attendance row exists.
        $lich_lam = LichLamViec::lockForUpdate()->findOrFail($lich_lam_id);
        $actorEmployeeId = $requestUser->employee?->id;
        $employees = NhanVien::withTrashed()->whereKey(array_values(array_filter([$lich_lam->nhan_vien_id, $actorEmployeeId])))
            ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        $actor = TaiKhoan::lockForUpdate()->find($requestUser->id);
        abort_unless($actor && (int) $actor->session_version === (int) $requestUser->session_version, 403);

        $actorEmployee = $employees->get($actorEmployeeId);
        if ($actorEmployeeId !== null) {
            abort_unless($actorEmployee && ! $actorEmployee->trashed() && $actorEmployee->tai_khoan_id === $actor->id, 403);
        }
        $actor->setRelation('employee', $actorEmployee);
        abort_unless($correction ? $this->policy->correct($actor, $lich_lam) : $this->policy->punch($actor, $lich_lam), 403);
        $lich_lam->setRelation('employee', $employees->get($lich_lam->nhan_vien_id));
        $lich_lam->setRelation('attendance', $lich_lam->attendance()->lockForUpdate()->first());

        return [$lich_lam, $actor];
    }

    private function kiemTraKhongTrungLichNghi(LichLamViec $lich_lam, CarbonImmutable $in, ?CarbonImmutable $out): void
    {
        if ($this->clock->overlappingApprovedLeave($in, $out)
            ->where('yeu_cau_nghi_phep.nhan_vien_id', $lich_lam->nhan_vien_id)->lockForUpdate()->first()) {
            $this->invalid('Giờ chấm công trùng với thời gian nghỉ phép đã duyệt.');
        }
    }

    private function assertNoOverlap(LichLamViec $lich_lam, CarbonImmutable $in, ?CarbonImmutable $out, CarbonImmutable $now): void
    {
        [, $end] = $this->clock->interval($lich_lam);
        $actionable = $out === null && $now->lte($this->clock->closesAt($end));
        // The employee lock serializes writes across schedules and stores. A
        // locking read sees rows committed by a request that held it before us.
        $others = ChamCong::where('nhan_vien_id', $lich_lam->nhan_vien_id)
            ->whereNotNull('thoi_diem_vao')
            ->where(fn ($query) => $query->whereNull('lich_lam_viec_id')->orWhere('lich_lam_viec_id', '!=', $lich_lam->id))
            ->where(fn ($query) => $query->whereNull('thoi_diem_ra')->orWhere('thoi_diem_ra', '>', $in->toDateTimeString()))
            ->lockForUpdate()->get();
        $others->load('workSchedule.shift');

        foreach ($others as $other) {
            if ($this->clock->invalidChronology($other)) {
                continue;
            }
            $otherIn = $other->thoi_diem_vao;
            $otherOut = $other->thoi_diem_ra;
            if ($otherOut === null) {
                $otherEnd = $other->ket_thuc_du_kien;
                if (! $otherEnd && $other->workSchedule && $other->khopLichLamViec($other->workSchedule)) {
                    [, $otherEnd] = $other->workSchedule->shift->khoangThoiGian(
                        $other->workSchedule->ngay_lam_viec->toDateString(), config('attendance.timezone'),
                    );
                    $otherEnd = $otherEnd->toImmutable()->utc();
                }
                if (! $otherEnd || $now->gt($this->clock->closesAt($otherEnd))) {
                    continue;
                }
                if ($actionable) {
                    $this->invalid('Nhân viên còn ca đang mở. Hãy chấm công ra trước khi mở ca khác.');
                }
                $otherOut = $now;
            }

            $effectiveOut = $out ?? ($actionable ? $now : $in);
            $overlap = $in->lt($effectiveOut)
                ? $otherIn->lt($otherOut) && $in->lt($otherOut) && $otherIn->lt($effectiveOut)
                : $out === null && $otherIn->lte($in) && $in->lt($otherOut);
            if ($overlap) {
                $this->invalid('Giờ chấm công trùng với giờ thực tế của ca khác.');
            }
        }
    }

    private function save(LichLamViec $lich_lam, CarbonImmutable $in, ?CarbonImmutable $out): LichLamViec
    {
        [$start, $end] = $this->clock->interval($lich_lam);
        $ban_ghi = $lich_lam->attendance ?? new ChamCong;
        $ban_ghi->fill([
            'employee_id' => $lich_lam->nhan_vien_id,
            'shift_id' => $lich_lam->ca_lam_viec_id,
            'work_schedule_id' => $lich_lam->id,
            'scheduled_start_at' => $start,
            'scheduled_end_at' => $end,
            'scheduled_break_minutes' => $ban_ghi->so_phut_nghi_du_kien ?? ($lich_lam->shift->so_phut_nghi ?? 0),
            'check_in_at' => $in,
            'check_out_at' => $out,
            'revision' => ($ban_ghi->phien_ban ?? 0) + 1,
        ]);
        $this->clock->calculate($ban_ghi, $start, $end);
        $ban_ghi->save();

        $timezone = config('attendance.timezone');
        $lich_lam->update([
            'check_in_time' => $in->setTimezone($timezone)->toTimeString(),
            'check_out_time' => $out?->setTimezone($timezone)->toTimeString(),
            'status' => $out ? 'completed' : 'in_progress',
        ]);

        return $lich_lam->setRelation('attendance', $ban_ghi);
    }

    private function auditValues(LichLamViec $lich_lam): array
    {
        return [
            'schedule_id' => $lich_lam->id,
            'store_id' => $lich_lam->cua_hang_id,
            'schedule_status' => $lich_lam->trang_thai,
            'check_in_time' => $lich_lam->gio_vao,
            'check_out_time' => $lich_lam->gio_ra,
            'record' => $lich_lam->attendance ? CotNghiepVu::truocVietHoa($lich_lam->attendance->only([
                'thoi_diem_vao', 'thoi_diem_ra', 'trang_thai', 'so_phut_di_muon', 'so_phut_ve_som',
                'so_giay_lam_thuc_te', 'bat_dau_du_kien', 'ket_thuc_du_kien', 'so_phut_nghi_du_kien', 'phien_ban',
            ])) : null,
        ];
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['schedule' => $message]);
    }
}
