# Ánh xạ cơ sở dữ liệu và lớp PHP

Các tên dưới đây áp dụng cho schema MariaDB. Trình điều khiển Laravel vẫn là `mysql` và tên cơ sở dữ liệu vẫn là `achoen_php`. Tên trường HTTP, tên route, mã trạng thái, nhãn hành động lưu trong nhật ký và khóa bên trong JSON lịch sử tiếp tục theo định dạng hiện có.

## Bảng nghiệp vụ và model

| Bảng cũ | Bảng mới | Model cũ | Model mới |
| --- | --- | --- | --- |
| `roles` | `vai_tro` | `Role` | `VaiTro` |
| `users` | `tai_khoan` | `User` | `TaiKhoan` |
| `stores` | `cua_hang` | `Store` | `CuaHang` |
| `positions` | `chuc_vu` | `Position` | `ChucVu` |
| `employees` | `nhan_vien` | `Employee` | `NhanVien` |
| `shifts` | `ca_lam_viec` | `Shift` | `CaLamViec` |
| `work_schedules` | `lich_lam_viec` | `WorkSchedule` | `LichLamViec` |
| `attendances` | `cham_cong` | `Attendance` | `ChamCong` |
| `leave_requests` | `yeu_cau_nghi_phep` | `LeaveRequest` | `YeuCauNghiPhep` |
| `shift_exchange_requests` | `yeu_cau_doi_ca` | `ShiftExchangeRequest` | `YeuCauDoiCa` |
| `payroll_periods` | `ky_luong` | `PayrollPeriod` | `KyLuong` |
| `payrolls` | `bang_luong` | `Payroll` | `BangLuong` |
| `payroll_details` | `chi_tiet_luong` | `PayrollDetail` | `ChiTietLuong` |
| `payroll_attendance_allocations` | `phan_bo_cham_cong` | — | — |
| `audit_logs` | `nhat_ky_hoat_dong` | `AuditLog` | `NhatKyHoatDong` |
| `notifications` | `thong_bao` | — | — |

## Toàn bộ cột theo bảng

Hai tên trùng nhau biểu thị cột giữ nguyên. Các cột xác thực và kỹ thuật của Laravel giữ nguyên để tương thích với framework. Các bảng hạ tầng giữ nguyên cả cấu trúc lẫn định danh.

### `roles` → `vai_tro`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `name` | `ten` |
| `slug` | `slug` |
| `description` | `mo_ta` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |

### `users` → `tai_khoan`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `name` | `ten` |
| `email` | `email` |
| `email_verified_at` | `email_verified_at` |
| `password` | `password` |
| `role_id` | `vai_tro_id` |
| `remember_token` | `remember_token` |
| `deleted_at` | `deleted_at` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |
| `session_version` | `session_version` |
| `is_active` | `dang_hoat_dong` |

### `stores` → `cua_hang`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `name` | `ten` |
| `address` | `dia_chi` |
| `phone` | `so_dien_thoai` |
| `email` | `email` |
| `manager_name` | `ten_quan_ly` |
| `is_active` | `dang_hoat_dong` |
| `deleted_at` | `deleted_at` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |

### `positions` → `chuc_vu`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `name` | `ten` |
| `code` | `ma` |
| `base_salary` | `luong_co_ban` |
| `hourly_rate` | `luong_theo_gio` |
| `description` | `mo_ta` |
| `is_active` | `dang_hoat_dong` |
| `deleted_at` | `deleted_at` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |

### `employees` → `nhan_vien`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `user_id` | `tai_khoan_id` |
| `store_id` | `cua_hang_id` |
| `position_id` | `chuc_vu_id` |
| `employee_code` | `ma_nhan_vien` |
| `phone` | `so_dien_thoai` |
| `address` | `dia_chi` |
| `date_of_birth` | `ngay_sinh` |
| `hire_date` | `ngay_vao_lam` |
| `is_active` | `dang_hoat_dong` |
| `deleted_at` | `deleted_at` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |
| `pay_basis` | `hinh_thuc_tra_luong` |

### `shifts` → `ca_lam_viec`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `store_id` | `cua_hang_id` |
| `position_id` | `chuc_vu_id` |
| `name` | `ten` |
| `code` | `ma` |
| `start_time` | `gio_bat_dau` |
| `end_time` | `gio_ket_thuc` |
| `break_minutes` | `so_phut_nghi` |
| `is_active` | `dang_hoat_dong` |
| `deleted_at` | `deleted_at` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |

### `work_schedules` → `lich_lam_viec`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `employee_id` | `nhan_vien_id` |
| `shift_id` | `ca_lam_viec_id` |
| `store_id` | `cua_hang_id` |
| `work_date` | `ngay_lam_viec` |
| `check_in_time` | `gio_vao` |
| `check_out_time` | `gio_ra` |
| `status` | `trang_thai` |
| `notes` | `ghi_chu` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |
| `attendance_version` | `phien_ban_cham_cong` |
| `cancelled_by_leave_request_id` | `yeu_cau_nghi_phep_huy_id` |

### `attendances` → `cham_cong`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `employee_id` | `nhan_vien_id` |
| `work_schedule_id` | `lich_lam_viec_id` |
| `shift_id` | `ca_lam_viec_id` |
| `check_in_at` | `thoi_diem_vao` |
| `check_out_at` | `thoi_diem_ra` |
| `late_minutes` | `so_phut_di_muon` |
| `early_leave_minutes` | `so_phut_ve_som` |
| `overtime_minutes` | `so_phut_tang_ca` |
| `status` | `trang_thai` |
| `notes` | `ghi_chu` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |
| `scheduled_start_at` | `bat_dau_du_kien` |
| `scheduled_end_at` | `ket_thuc_du_kien` |
| `scheduled_break_minutes` | `so_phut_nghi_du_kien` |
| `actual_work_seconds` | `so_giay_lam_thuc_te` |
| `revision` | `phien_ban` |

### `leave_requests` → `yeu_cau_nghi_phep`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `employee_id` | `nhan_vien_id` |
| `approved_by_id` | `nguoi_duyet_id` |
| `leave_type` | `loai_nghi_phep` |
| `start_date` | `ngay_bat_dau` |
| `end_date` | `ngay_ket_thuc` |
| `total_days` | `tong_so_ngay` |
| `reason` | `ly_do` |
| `status` | `trang_thai` |
| `admin_note` | `ghi_chu_nguoi_duyet` |
| `deleted_at` | `deleted_at` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |
| `store_id` | `cua_hang_id` |
| `decided_at` | `thoi_diem_xu_ly` |
| `schedule_history` | `lich_su_lich_lam` |

### `shift_exchange_requests` → `yeu_cau_doi_ca`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `from_employee_id` | `nhan_vien_gui_id` |
| `to_employee_id` | `nhan_vien_nhan_id` |
| `work_schedule_id` | `lich_lam_viec_id` |
| `approved_by_id` | `nguoi_duyet_id` |
| `reason` | `ly_do` |
| `status` | `trang_thai` |
| `admin_note` | `ghi_chu_nguoi_duyet` |
| `deleted_at` | `deleted_at` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |
| `store_id` | `cua_hang_id` |
| `decided_at` | `thoi_diem_xu_ly` |
| `schedule_history` | `lich_su_lich_lam` |
| `target_schedule_id` | `lich_dich_id` |
| `consent_version` | `phien_ban_dong_y` |
| `responded_at` | `thoi_diem_phan_hoi` |

### `payroll_periods` → `ky_luong`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `name` | `ten` |
| `start_date` | `ngay_bat_dau` |
| `end_date` | `ngay_ket_thuc` |
| `status` | `trang_thai` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |

### `payrolls` → `bang_luong`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `payroll_period_id` | `ky_luong_id` |
| `employee_id` | `nhan_vien_id` |
| `base_salary` | `luong_co_ban` |
| `overtime_pay` | `tien_tang_ca` |
| `allowances` | `phu_cap` |
| `deductions` | `khau_tru` |
| `total_salary` | `tong_luong` |
| `status` | `trang_thai` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |
| `store_id` | `cua_hang_id` |
| `actual_work_seconds` | `so_giay_lam_thuc_te` |
| `pay_basis` | `hinh_thuc_tra_luong` |
| `hourly_rate` | `luong_theo_gio` |
| `calculation_inputs` | `dau_vao_tinh_luong` |
| `source_hash` | `ma_bam_nguon` |

### `payroll_details` → `chi_tiet_luong`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `payroll_id` | `bang_luong_id` |
| `description` | `mo_ta` |
| `amount` | `so_tien` |
| `type` | `loai` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |

### `payroll_attendance_allocations` → `phan_bo_cham_cong`

| Tên cũ | Tên mới |
| --- | --- |
| `attendance_id` | `cham_cong_id` |
| `payroll_id` | `bang_luong_id` |

### `audit_logs` → `nhat_ky_hoat_dong`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `user_id` | `tai_khoan_id` |
| `action` | `hanh_dong` |
| `table_name` | `ten_bang` |
| `record_id` | `ban_ghi_id` |
| `old_values` | `gia_tri_cu` |
| `new_values` | `gia_tri_moi` |
| `ip_address` | `dia_chi_ip` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |

### `notifications` → `thong_bao`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `user_id` | `tai_khoan_id` |
| `title` | `tieu_de` |
| `content` | `noi_dung` |
| `type` | `loai` |
| `is_read` | `da_doc` |
| `action_url` | `url_hanh_dong` |
| `created_at` | `created_at` |
| `updated_at` | `updated_at` |

### `cache` → `cache`

| Tên cũ | Tên mới |
| --- | --- |
| `key` | `key` |
| `value` | `value` |
| `expiration` | `expiration` |

### `cache_locks` → `cache_locks`

| Tên cũ | Tên mới |
| --- | --- |
| `key` | `key` |
| `owner` | `owner` |
| `expiration` | `expiration` |

### `failed_jobs` → `failed_jobs`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `uuid` | `uuid` |
| `connection` | `connection` |
| `queue` | `queue` |
| `payload` | `payload` |
| `exception` | `exception` |
| `failed_at` | `failed_at` |

### `job_batches` → `job_batches`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `name` | `name` |
| `total_jobs` | `total_jobs` |
| `pending_jobs` | `pending_jobs` |
| `failed_jobs` | `failed_jobs` |
| `failed_job_ids` | `failed_job_ids` |
| `options` | `options` |
| `cancelled_at` | `cancelled_at` |
| `created_at` | `created_at` |
| `finished_at` | `finished_at` |

### `jobs` → `jobs`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `queue` | `queue` |
| `payload` | `payload` |
| `attempts` | `attempts` |
| `reserved_at` | `reserved_at` |
| `available_at` | `available_at` |
| `created_at` | `created_at` |

### `migrations` → `migrations`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `migration` | `migration` |
| `batch` | `batch` |

### `password_reset_tokens` → `password_reset_tokens`

| Tên cũ | Tên mới |
| --- | --- |
| `email` | `email` |
| `token` | `token` |
| `created_at` | `created_at` |

### `sessions` → `sessions`

| Tên cũ | Tên mới |
| --- | --- |
| `id` | `id` |
| `user_id` | `user_id` |
| `ip_address` | `ip_address` |
| `user_agent` | `user_agent` |
| `payload` | `payload` |
| `last_activity` | `last_activity` |

## Các lớp nghiệp vụ khác

| Lớp cũ | Lớp mới |
| --- | --- |
| `AttendanceController` | `DieuKhienChamCong` |
| `DashboardController` | `DieuKhienTongQuan` |
| `EmployeeController` | `DieuKhienNhanVien` |
| `LeaveRequestController` | `DieuKhienYeuCauNghiPhep` |
| `PayrollController` | `DieuKhienBangLuong` |
| `PayrollPeriodController` | `DieuKhienKyLuong` |
| `PositionController` | `DieuKhienChucVu` |
| `ProfileController` | `DieuKhienHoSo` |
| `ReportController` | `DieuKhienBaoCao` |
| `SessionController` | `DieuKhienPhien` |
| `ShiftController` | `DieuKhienCaLamViec` |
| `ShiftExchangeRequestController` | `DieuKhienYeuCauDoiCa` |
| `StoreController` | `DieuKhienCuaHang` |
| `WorkScheduleController` | `DieuKhienLichLamViec` |
| `WorkforceRequestController` | `DieuKhienYeuCauNhanSu` |
| `AttendanceService` | `DichVuChamCong` |
| `AttendanceClock` | `DongHoChamCong` |
| `SchedulingRules` | `QuyTacPhanCa` |
| `WorkforceRequests` | `XuLyYeuCauNhanSu` |
| `CompensationHistory` | `LichSuCheDoLuong` |
| `PayrollInputs` | `DauVaoTinhLuong` |
| `AttendancePolicy` | `ChinhSachChamCong` |
| `EmployeePolicy` | `ChinhSachNhanVien` |
| `PayrollPolicy` | `ChinhSachBangLuong` |
| `PositionPolicy` | `ChinhSachChucVu` |
| `ShiftPolicy` | `ChinhSachCaLamViec` |
| `StorePolicy` | `ChinhSachCuaHang` |
| `WorkSchedulePolicy` | `ChinhSachLichLamViec` |
| `WorkforceRequestPolicy` | `ChinhSachYeuCauNhanSu` |
| `AttendanceResource` | `TaiNguyenChamCong` |
| `WorkforceRequestResource` | `TaiNguyenYeuCauNhanSu` |
| `EnsureAccountEligible` | `KiemTraTaiKhoanHopLe` |

Tên chỉ mục và khóa ngoại hiện có được giữ để bảo toàn định danh vật lý và khả năng rollback. Các cột và bảng đích của các ràng buộc đã được đổi tên.
