<?php

namespace App\Http\Resources;

use App\Models\NhanVien;
use App\Models\YeuCauNghiPhep;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaiNguyenYeuCauNhanSu extends JsonResource
{
    public function toArray(Request $request): array
    {
        $leave = $this->resource instanceof YeuCauNghiPhep;

        return [
            'id' => $this->id, 'store_id' => $this->cua_hang_id, 'store_name' => $this->store?->ten,
            'status' => $this->trang_thai, 'reason' => $this->ly_do,
            'decision_reason' => $this->ghi_chu_nguoi_duyet, 'decided_at' => $this->thoi_diem_xu_ly?->toIso8601String(),
            'reviewer' => $this->approvedBy?->ten, 'created_at' => $this->created_at->toIso8601String(),
            ...($leave ? [
                'employee' => $this->person($this->employee), 'leave_type' => $this->loai_nghi_phep,
                'start_date' => $this->ngay_bat_dau->toDateString(), 'end_date' => $this->ngay_ket_thuc->toDateString(),
                'total_days' => $this->tong_so_ngay,
            ] : [
                'from_employee' => $this->person($this->fromEmployee), 'to_employee' => $this->person($this->toEmployee),
                'responded_at' => $this->thoi_diem_phan_hoi?->toIso8601String(),
                'direction' => $request->user()->employee?->id === $this->nhan_vien_nhan_id ? 'incoming' : 'outgoing',
            ]),
        ];
    }

    private function person(?NhanVien $employee): ?array
    {
        return $employee ? ['id' => $employee->id, 'name' => $employee->user?->ten, 'code' => $employee->ma_nhan_vien] : null;
    }
}
