<?php

namespace App\Support;

final class CotNghiepVu
{
    private const TEN_COT = [
        'employee_id' => 'nhan_vien_id',
        'store_id' => 'cua_hang_id',
        'position_id' => 'chuc_vu_id',
        'shift_id' => 'ca_lam_viec_id',
        'user_id' => 'tai_khoan_id',
        'role_id' => 'vai_tro_id',
        'work_schedule_id' => 'lich_lam_viec_id',
        'approved_by_id' => 'nguoi_duyet_id',
        'from_employee_id' => 'nhan_vien_gui_id',
        'to_employee_id' => 'nhan_vien_nhan_id',
        'payroll_period_id' => 'ky_luong_id',
        'payroll_id' => 'bang_luong_id',
        'attendance_id' => 'cham_cong_id',
        'target_schedule_id' => 'lich_dich_id',
        'cancelled_by_leave_request_id' => 'yeu_cau_nghi_phep_huy_id',
        'employee_code' => 'ma_nhan_vien',
        'work_date' => 'ngay_lam_viec',
        'start_time' => 'gio_bat_dau',
        'end_time' => 'gio_ket_thuc',
        'base_salary' => 'luong_co_ban',
        'total_salary' => 'tong_luong',
        'status' => 'trang_thai',
        'check_in_at' => 'thoi_diem_vao',
        'check_out_at' => 'thoi_diem_ra',
        'late_minutes' => 'so_phut_di_muon',
        'early_leave_minutes' => 'so_phut_ve_som',
        'overtime_minutes' => 'so_phut_tang_ca',
        'notes' => 'ghi_chu',
        'scheduled_start_at' => 'bat_dau_du_kien',
        'scheduled_end_at' => 'ket_thuc_du_kien',
        'scheduled_break_minutes' => 'so_phut_nghi_du_kien',
        'actual_work_seconds' => 'so_giay_lam_thuc_te',
        'revision' => 'phien_ban',
        'action' => 'hanh_dong',
        'table_name' => 'ten_bang',
        'record_id' => 'ban_ghi_id',
        'old_values' => 'gia_tri_cu',
        'new_values' => 'gia_tri_moi',
        'ip_address' => 'dia_chi_ip',
        'phone' => 'so_dien_thoai',
        'address' => 'dia_chi',
        'date_of_birth' => 'ngay_sinh',
        'hire_date' => 'ngay_vao_lam',
        'is_active' => 'dang_hoat_dong',
        'pay_basis' => 'hinh_thuc_tra_luong',
        'leave_type' => 'loai_nghi_phep',
        'start_date' => 'ngay_bat_dau',
        'end_date' => 'ngay_ket_thuc',
        'total_days' => 'tong_so_ngay',
        'reason' => 'ly_do',
        'admin_note' => 'ghi_chu_nguoi_duyet',
        'decided_at' => 'thoi_diem_xu_ly',
        'schedule_history' => 'lich_su_lich_lam',
        'title' => 'tieu_de',
        'content' => 'noi_dung',
        'type' => 'loai',
        'is_read' => 'da_doc',
        'action_url' => 'url_hanh_dong',
        'description' => 'mo_ta',
        'amount' => 'so_tien',
        'name' => 'ten',
        'overtime_pay' => 'tien_tang_ca',
        'allowances' => 'phu_cap',
        'deductions' => 'khau_tru',
        'hourly_rate' => 'luong_theo_gio',
        'calculation_inputs' => 'dau_vao_tinh_luong',
        'source_hash' => 'ma_bam_nguon',
        'code' => 'ma',
        'consent_version' => 'phien_ban_dong_y',
        'responded_at' => 'thoi_diem_phan_hoi',
        'break_minutes' => 'so_phut_nghi',
        'manager_name' => 'ten_quan_ly',
        'check_in_time' => 'gio_vao',
        'check_out_time' => 'gio_ra',
        'attendance_version' => 'phien_ban_cham_cong',
    ];

    public static function ten(string $cot): string
    {
        return self::TEN_COT[$cot] ?? $cot;
    }

    public static function anhXa(array $duLieu): array
    {
        return array_combine(array_map(self::ten(...), array_keys($duLieu)), $duLieu);
    }

    public static function truocVietHoa(array $duLieu): array
    {
        $tenCu = array_flip(self::TEN_COT);

        return array_combine(array_map(fn ($cot) => $tenCu[$cot] ?? $cot, array_keys($duLieu)), $duLieu);
    }
}
