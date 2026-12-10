<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // The creation order follows the foreign keys. Keep the constraint names
    // and column definitions consistent with the SQL installer.
    private const BANG = [
        'cache' => <<<'SQL'
            CREATE TABLE `cache` (
              `key` varchar(255) NOT NULL,
              `value` mediumtext NOT NULL,
              `expiration` bigint(20) NOT NULL,
              PRIMARY KEY (`key`),
              KEY `cache_expiration_index` (`expiration`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'cache_locks' => <<<'SQL'
            CREATE TABLE `cache_locks` (
              `key` varchar(255) NOT NULL,
              `owner` varchar(255) NOT NULL,
              `expiration` bigint(20) NOT NULL,
              PRIMARY KEY (`key`),
              KEY `cache_locks_expiration_index` (`expiration`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'failed_jobs' => <<<'SQL'
            CREATE TABLE `failed_jobs` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `uuid` varchar(255) NOT NULL,
              `connection` varchar(255) NOT NULL,
              `queue` varchar(255) NOT NULL,
              `payload` longtext NOT NULL,
              `exception` longtext NOT NULL,
              `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
              PRIMARY KEY (`id`),
              UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
              KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'job_batches' => <<<'SQL'
            CREATE TABLE `job_batches` (
              `id` varchar(255) NOT NULL,
              `name` varchar(255) NOT NULL,
              `total_jobs` int(11) NOT NULL,
              `pending_jobs` int(11) NOT NULL,
              `failed_jobs` int(11) NOT NULL,
              `failed_job_ids` longtext NOT NULL,
              `options` mediumtext DEFAULT NULL,
              `cancelled_at` int(11) DEFAULT NULL,
              `created_at` int(11) NOT NULL,
              `finished_at` int(11) DEFAULT NULL,
              PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'jobs' => <<<'SQL'
            CREATE TABLE `jobs` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `queue` varchar(255) NOT NULL,
              `payload` longtext NOT NULL,
              `attempts` smallint(5) unsigned NOT NULL,
              `reserved_at` int(10) unsigned DEFAULT NULL,
              `available_at` int(10) unsigned NOT NULL,
              `created_at` int(10) unsigned NOT NULL,
              PRIMARY KEY (`id`),
              KEY `jobs_queue_index` (`queue`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'password_reset_tokens' => <<<'SQL'
            CREATE TABLE `password_reset_tokens` (
              `email` varchar(255) NOT NULL,
              `token` varchar(255) NOT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              PRIMARY KEY (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'ky_luong' => <<<'SQL'
            CREATE TABLE `ky_luong` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `ten` varchar(255) NOT NULL,
              `ngay_bat_dau` date NOT NULL,
              `ngay_ket_thuc` date NOT NULL,
              `trang_thai` varchar(255) NOT NULL DEFAULT 'open',
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'chuc_vu' => <<<'SQL'
            CREATE TABLE `chuc_vu` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `ten` varchar(255) NOT NULL,
              `ma` varchar(255) NOT NULL,
              `luong_co_ban` decimal(15,0) NOT NULL DEFAULT 0,
              `luong_theo_gio` decimal(15,0) NOT NULL DEFAULT 0,
              `mo_ta` text DEFAULT NULL,
              `dang_hoat_dong` tinyint(1) NOT NULL DEFAULT 1,
              `deleted_at` timestamp NULL DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `positions_name_unique` (`ten`),
              UNIQUE KEY `positions_code_unique` (`ma`),
              KEY `positions_is_active_index` (`dang_hoat_dong`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'vai_tro' => <<<'SQL'
            CREATE TABLE `vai_tro` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `ten` varchar(255) NOT NULL,
              `slug` varchar(255) NOT NULL,
              `mo_ta` text DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `roles_name_unique` (`ten`),
              UNIQUE KEY `roles_slug_unique` (`slug`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'sessions' => <<<'SQL'
            CREATE TABLE `sessions` (
              `id` varchar(255) NOT NULL,
              `user_id` bigint(20) unsigned DEFAULT NULL,
              `ip_address` varchar(45) DEFAULT NULL,
              `user_agent` text DEFAULT NULL,
              `payload` longtext NOT NULL,
              `last_activity` int(11) NOT NULL,
              PRIMARY KEY (`id`),
              KEY `sessions_user_id_index` (`user_id`),
              KEY `sessions_last_activity_index` (`last_activity`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'cua_hang' => <<<'SQL'
            CREATE TABLE `cua_hang` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `ten` varchar(255) NOT NULL,
              `dia_chi` varchar(255) NOT NULL,
              `so_dien_thoai` varchar(255) NOT NULL,
              `email` varchar(255) DEFAULT NULL,
              `ten_quan_ly` varchar(255) DEFAULT NULL,
              `dang_hoat_dong` tinyint(1) NOT NULL DEFAULT 1,
              `deleted_at` timestamp NULL DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `stores_is_active_index` (`dang_hoat_dong`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'ca_lam_viec' => <<<'SQL'
            CREATE TABLE `ca_lam_viec` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `cua_hang_id` bigint(20) unsigned NOT NULL,
              `chuc_vu_id` bigint(20) unsigned DEFAULT NULL,
              `ten` varchar(255) NOT NULL,
              `ma` varchar(255) NOT NULL,
              `gio_bat_dau` time NOT NULL,
              `gio_ket_thuc` time NOT NULL,
              `so_phut_nghi` int(10) unsigned NOT NULL DEFAULT 0,
              `dang_hoat_dong` tinyint(1) NOT NULL DEFAULT 1,
              `deleted_at` timestamp NULL DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `shifts_code_unique` (`ma`),
              KEY `shifts_position_id_foreign` (`chuc_vu_id`),
              KEY `shifts_store_id_is_active_index` (`cua_hang_id`,`dang_hoat_dong`),
              CONSTRAINT `shifts_position_id_foreign` FOREIGN KEY (`chuc_vu_id`) REFERENCES `chuc_vu` (`id`),
              CONSTRAINT `shifts_store_id_foreign` FOREIGN KEY (`cua_hang_id`) REFERENCES `cua_hang` (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'tai_khoan' => <<<'SQL'
            CREATE TABLE `tai_khoan` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `ten` varchar(255) NOT NULL,
              `email` varchar(255) NOT NULL,
              `email_verified_at` timestamp NULL DEFAULT NULL,
              `password` varchar(255) NOT NULL,
              `vai_tro_id` bigint(20) unsigned DEFAULT NULL,
              `remember_token` varchar(100) DEFAULT NULL,
              `deleted_at` timestamp NULL DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              `session_version` bigint(20) unsigned NOT NULL DEFAULT 0,
              `dang_hoat_dong` tinyint(1) NOT NULL DEFAULT 1,
              PRIMARY KEY (`id`),
              UNIQUE KEY `users_email_unique` (`email`),
              KEY `users_role_id_foreign` (`vai_tro_id`),
              CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`vai_tro_id`) REFERENCES `vai_tro` (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'nhat_ky_hoat_dong' => <<<'SQL'
            CREATE TABLE `nhat_ky_hoat_dong` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `tai_khoan_id` bigint(20) unsigned DEFAULT NULL,
              `hanh_dong` varchar(255) NOT NULL,
              `ten_bang` varchar(255) NOT NULL,
              `ban_ghi_id` bigint(20) unsigned DEFAULT NULL,
              `gia_tri_cu` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gia_tri_cu`)),
              `gia_tri_moi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gia_tri_moi`)),
              `dia_chi_ip` varchar(45) DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `audit_logs_user_id_created_at_table_name_index` (`tai_khoan_id`,`created_at`,`ten_bang`),
              KEY `audit_compensation_history` (`ten_bang`,`ban_ghi_id`,`hanh_dong`,`created_at`),
              CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`tai_khoan_id`) REFERENCES `tai_khoan` (`id`) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'nhan_vien' => <<<'SQL'
            CREATE TABLE `nhan_vien` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `tai_khoan_id` bigint(20) unsigned NOT NULL,
              `cua_hang_id` bigint(20) unsigned NOT NULL,
              `chuc_vu_id` bigint(20) unsigned NOT NULL,
              `ma_nhan_vien` varchar(255) NOT NULL,
              `so_dien_thoai` varchar(255) DEFAULT NULL,
              `dia_chi` varchar(255) DEFAULT NULL,
              `ngay_sinh` date DEFAULT NULL,
              `ngay_vao_lam` date DEFAULT NULL,
              `dang_hoat_dong` tinyint(1) NOT NULL DEFAULT 1,
              `deleted_at` timestamp NULL DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              `hinh_thuc_tra_luong` varchar(12) DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `employees_user_id_unique` (`tai_khoan_id`),
              UNIQUE KEY `employees_employee_code_unique` (`ma_nhan_vien`),
              KEY `employees_position_id_foreign` (`chuc_vu_id`),
              KEY `employees_store_id_position_id_is_active_index` (`cua_hang_id`,`chuc_vu_id`,`dang_hoat_dong`),
              CONSTRAINT `employees_position_id_foreign` FOREIGN KEY (`chuc_vu_id`) REFERENCES `chuc_vu` (`id`),
              CONSTRAINT `employees_store_id_foreign` FOREIGN KEY (`cua_hang_id`) REFERENCES `cua_hang` (`id`),
              CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`tai_khoan_id`) REFERENCES `tai_khoan` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'thong_bao' => <<<'SQL'
            CREATE TABLE `thong_bao` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `tai_khoan_id` bigint(20) unsigned NOT NULL,
              `tieu_de` varchar(255) NOT NULL,
              `noi_dung` text NOT NULL,
              `loai` varchar(255) NOT NULL DEFAULT 'info',
              `da_doc` tinyint(1) NOT NULL DEFAULT 0,
              `url_hanh_dong` varchar(255) DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `notifications_user_id_is_read_index` (`tai_khoan_id`,`da_doc`),
              CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`tai_khoan_id`) REFERENCES `tai_khoan` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'yeu_cau_nghi_phep' => <<<'SQL'
            CREATE TABLE `yeu_cau_nghi_phep` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `nhan_vien_id` bigint(20) unsigned NOT NULL,
              `nguoi_duyet_id` bigint(20) unsigned DEFAULT NULL,
              `loai_nghi_phep` varchar(255) NOT NULL,
              `ngay_bat_dau` date NOT NULL,
              `ngay_ket_thuc` date NOT NULL,
              `tong_so_ngay` int(10) unsigned NOT NULL,
              `ly_do` text NOT NULL,
              `trang_thai` varchar(255) NOT NULL DEFAULT 'pending',
              `ghi_chu_nguoi_duyet` text DEFAULT NULL,
              `deleted_at` timestamp NULL DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              `cua_hang_id` bigint(20) unsigned DEFAULT NULL,
              `thoi_diem_xu_ly` datetime DEFAULT NULL,
              `lich_su_lich_lam` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lich_su_lich_lam`)),
              PRIMARY KEY (`id`),
              KEY `leave_requests_approved_by_id_foreign` (`nguoi_duyet_id`),
              KEY `leave_requests_employee_id_status_index` (`nhan_vien_id`,`trang_thai`),
              KEY `leave_requests_store_id_status_index` (`cua_hang_id`,`trang_thai`),
              CONSTRAINT `leave_requests_approved_by_id_foreign` FOREIGN KEY (`nguoi_duyet_id`) REFERENCES `tai_khoan` (`id`) ON DELETE SET NULL,
              CONSTRAINT `leave_requests_employee_id_foreign` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`) ON DELETE CASCADE,
              CONSTRAINT `leave_requests_store_id_foreign` FOREIGN KEY (`cua_hang_id`) REFERENCES `cua_hang` (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'bang_luong' => <<<'SQL'
            CREATE TABLE `bang_luong` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `ky_luong_id` bigint(20) unsigned NOT NULL,
              `nhan_vien_id` bigint(20) unsigned NOT NULL,
              `luong_co_ban` decimal(15,0) NOT NULL DEFAULT 0,
              `tien_tang_ca` decimal(15,0) NOT NULL DEFAULT 0,
              `phu_cap` decimal(15,0) NOT NULL DEFAULT 0,
              `khau_tru` decimal(15,0) NOT NULL DEFAULT 0,
              `tong_luong` decimal(15,0) NOT NULL DEFAULT 0,
              `trang_thai` varchar(255) NOT NULL DEFAULT 'draft',
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              `cua_hang_id` bigint(20) unsigned DEFAULT NULL,
              `so_giay_lam_thuc_te` bigint(20) unsigned DEFAULT NULL,
              `hinh_thuc_tra_luong` varchar(12) DEFAULT NULL,
              `luong_theo_gio` decimal(15,0) DEFAULT NULL,
              `dau_vao_tinh_luong` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dau_vao_tinh_luong`)),
              `ma_bam_nguon` varchar(64) DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `payrolls_payroll_period_id_employee_id_unique` (`ky_luong_id`,`nhan_vien_id`),
              KEY `payrolls_employee_id_foreign` (`nhan_vien_id`),
              KEY `payrolls_payroll_period_id_status_index` (`ky_luong_id`,`trang_thai`),
              KEY `payrolls_store_id_foreign` (`cua_hang_id`),
              CONSTRAINT `payrolls_employee_id_foreign` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`),
              CONSTRAINT `payrolls_payroll_period_id_foreign` FOREIGN KEY (`ky_luong_id`) REFERENCES `ky_luong` (`id`) ON DELETE CASCADE,
              CONSTRAINT `payrolls_store_id_foreign` FOREIGN KEY (`cua_hang_id`) REFERENCES `cua_hang` (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'chi_tiet_luong' => <<<'SQL'
            CREATE TABLE `chi_tiet_luong` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `bang_luong_id` bigint(20) unsigned NOT NULL,
              `mo_ta` varchar(255) NOT NULL,
              `so_tien` decimal(15,0) NOT NULL,
              `loai` varchar(255) NOT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `payroll_details_payroll_id_foreign` (`bang_luong_id`),
              CONSTRAINT `payroll_details_payroll_id_foreign` FOREIGN KEY (`bang_luong_id`) REFERENCES `bang_luong` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'lich_lam_viec' => <<<'SQL'
            CREATE TABLE `lich_lam_viec` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `nhan_vien_id` bigint(20) unsigned NOT NULL,
              `ca_lam_viec_id` bigint(20) unsigned NOT NULL,
              `cua_hang_id` bigint(20) unsigned NOT NULL,
              `ngay_lam_viec` date NOT NULL,
              `gio_vao` time DEFAULT NULL,
              `gio_ra` time DEFAULT NULL,
              `trang_thai` varchar(255) NOT NULL DEFAULT 'scheduled',
              `ghi_chu` text DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              `phien_ban_cham_cong` bigint(20) unsigned NOT NULL DEFAULT 0,
              `yeu_cau_nghi_phep_huy_id` bigint(20) unsigned DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `work_schedules_employee_id_work_date_unique` (`nhan_vien_id`,`ngay_lam_viec`),
              KEY `work_schedules_shift_id_foreign` (`ca_lam_viec_id`),
              KEY `work_schedules_store_id_work_date_shift_id_index` (`cua_hang_id`,`ngay_lam_viec`,`ca_lam_viec_id`),
              KEY `work_schedules_cancelled_by_leave_request_id_foreign` (`yeu_cau_nghi_phep_huy_id`),
              CONSTRAINT `work_schedules_cancelled_by_leave_request_id_foreign` FOREIGN KEY (`yeu_cau_nghi_phep_huy_id`) REFERENCES `yeu_cau_nghi_phep` (`id`),
              CONSTRAINT `work_schedules_employee_id_foreign` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`) ON DELETE CASCADE,
              CONSTRAINT `work_schedules_shift_id_foreign` FOREIGN KEY (`ca_lam_viec_id`) REFERENCES `ca_lam_viec` (`id`),
              CONSTRAINT `work_schedules_store_id_foreign` FOREIGN KEY (`cua_hang_id`) REFERENCES `cua_hang` (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'cham_cong' => <<<'SQL'
            CREATE TABLE `cham_cong` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `nhan_vien_id` bigint(20) unsigned NOT NULL,
              `lich_lam_viec_id` bigint(20) unsigned DEFAULT NULL,
              `ca_lam_viec_id` bigint(20) unsigned DEFAULT NULL,
              `thoi_diem_vao` datetime DEFAULT NULL,
              `thoi_diem_ra` datetime DEFAULT NULL,
              `so_phut_di_muon` int(10) unsigned NOT NULL DEFAULT 0,
              `so_phut_ve_som` int(10) unsigned NOT NULL DEFAULT 0,
              `so_phut_tang_ca` int(10) unsigned NOT NULL DEFAULT 0,
              `trang_thai` varchar(255) NOT NULL DEFAULT 'present',
              `ghi_chu` text DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              `bat_dau_du_kien` datetime DEFAULT NULL,
              `ket_thuc_du_kien` datetime DEFAULT NULL,
              `so_phut_nghi_du_kien` smallint(5) unsigned DEFAULT NULL,
              `so_giay_lam_thuc_te` int(10) unsigned DEFAULT NULL,
              `phien_ban` int(10) unsigned NOT NULL DEFAULT 0,
              PRIMARY KEY (`id`),
              UNIQUE KEY `attendances_work_schedule_id_unique` (`lich_lam_viec_id`),
              KEY `attendances_shift_id_foreign` (`ca_lam_viec_id`),
              KEY `attendances_employee_id_work_schedule_id_shift_id_index` (`nhan_vien_id`,`lich_lam_viec_id`,`ca_lam_viec_id`),
              KEY `attendance_employee_interval_index` (`nhan_vien_id`,`thoi_diem_ra`,`thoi_diem_vao`),
              CONSTRAINT `attendances_employee_id_foreign` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`) ON DELETE CASCADE,
              CONSTRAINT `attendances_shift_id_foreign` FOREIGN KEY (`ca_lam_viec_id`) REFERENCES `ca_lam_viec` (`id`) ON DELETE SET NULL,
              CONSTRAINT `attendances_work_schedule_id_foreign` FOREIGN KEY (`lich_lam_viec_id`) REFERENCES `lich_lam_viec` (`id`) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'yeu_cau_doi_ca' => <<<'SQL'
            CREATE TABLE `yeu_cau_doi_ca` (
              `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
              `nhan_vien_gui_id` bigint(20) unsigned NOT NULL,
              `nhan_vien_nhan_id` bigint(20) unsigned NOT NULL,
              `lich_lam_viec_id` bigint(20) unsigned NOT NULL,
              `nguoi_duyet_id` bigint(20) unsigned DEFAULT NULL,
              `ly_do` text NOT NULL,
              `trang_thai` varchar(255) NOT NULL DEFAULT 'pending',
              `ghi_chu_nguoi_duyet` text DEFAULT NULL,
              `deleted_at` timestamp NULL DEFAULT NULL,
              `created_at` timestamp NULL DEFAULT NULL,
              `updated_at` timestamp NULL DEFAULT NULL,
              `cua_hang_id` bigint(20) unsigned DEFAULT NULL,
              `thoi_diem_xu_ly` datetime DEFAULT NULL,
              `lich_su_lich_lam` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`lich_su_lich_lam`)),
              `lich_dich_id` bigint(20) unsigned DEFAULT NULL,
              `phien_ban_dong_y` varchar(64) DEFAULT NULL,
              `thoi_diem_phan_hoi` datetime DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `shift_exchange_requests_to_employee_id_foreign` (`nhan_vien_nhan_id`),
              KEY `shift_exchange_requests_work_schedule_id_foreign` (`lich_lam_viec_id`),
              KEY `shift_exchange_requests_approved_by_id_foreign` (`nguoi_duyet_id`),
              KEY `ser_status_idx` (`nhan_vien_gui_id`,`nhan_vien_nhan_id`,`trang_thai`),
              KEY `shift_exchange_requests_store_id_status_index` (`cua_hang_id`,`trang_thai`),
              KEY `shift_exchange_requests_target_schedule_id_status_index` (`lich_dich_id`,`trang_thai`),
              CONSTRAINT `shift_exchange_requests_approved_by_id_foreign` FOREIGN KEY (`nguoi_duyet_id`) REFERENCES `tai_khoan` (`id`) ON DELETE SET NULL,
              CONSTRAINT `shift_exchange_requests_from_employee_id_foreign` FOREIGN KEY (`nhan_vien_gui_id`) REFERENCES `nhan_vien` (`id`) ON DELETE CASCADE,
              CONSTRAINT `shift_exchange_requests_store_id_foreign` FOREIGN KEY (`cua_hang_id`) REFERENCES `cua_hang` (`id`),
              CONSTRAINT `shift_exchange_requests_target_schedule_id_foreign` FOREIGN KEY (`lich_dich_id`) REFERENCES `lich_lam_viec` (`id`),
              CONSTRAINT `shift_exchange_requests_to_employee_id_foreign` FOREIGN KEY (`nhan_vien_nhan_id`) REFERENCES `nhan_vien` (`id`) ON DELETE CASCADE,
              CONSTRAINT `shift_exchange_requests_work_schedule_id_foreign` FOREIGN KEY (`lich_lam_viec_id`) REFERENCES `lich_lam_viec` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
        'phan_bo_cham_cong' => <<<'SQL'
            CREATE TABLE `phan_bo_cham_cong` (
              `cham_cong_id` bigint(20) unsigned NOT NULL,
              `bang_luong_id` bigint(20) unsigned NOT NULL,
              PRIMARY KEY (`cham_cong_id`),
              KEY `payroll_attendance_allocations_payroll_id_foreign` (`bang_luong_id`),
              CONSTRAINT `payroll_attendance_allocations_attendance_id_foreign` FOREIGN KEY (`cham_cong_id`) REFERENCES `cham_cong` (`id`),
              CONSTRAINT `payroll_attendance_allocations_payroll_id_foreign` FOREIGN KEY (`bang_luong_id`) REFERENCES `bang_luong` (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL,
    ];

    public function up(): void
    {
        $ketNoi = DB::connection();
        $tenSoMigration = config('database.migrations.table', 'migrations');
        $cacBang = array_values(array_diff(
            Schema::getTableListing($ketNoi->getDatabaseName(), schemaQualified: false),
            [$tenSoMigration],
        ));

        if ($cacBang !== []) {
            $this->kiemTraCoSoDuLieuHienTai($cacBang, $tenSoMigration);

            // Let Artisan add this migration to the existing ledger.
            return;
        }

        if (DB::table($tenSoMigration)->exists()) {
            throw new RuntimeException('Sổ migration có dữ liệu nhưng thiếu các bảng ứng dụng.');
        }

        $daTao = [];
        try {
            foreach (self::BANG as $bang => $sql) {
                DB::statement($sql);
                $daTao[] = $bang;
            }
        } catch (Throwable $loi) {
            // MariaDB commits DDL separately. Remove only tables created by this run.
            $this->xoaBang(array_reverse($daTao));

            throw $loi;
        }
    }

    public function down(): void
    {
        $tenSoMigration = config('database.migrations.table', 'migrations');
        if (DB::table($tenSoMigration)->where('migration', '!=', basename(__FILE__, '.php'))->exists()) {
            throw new RuntimeException('Cơ sở dữ liệu có lịch sử migration. Hãy dùng bản sao lưu để khôi phục.');
        }

        foreach (array_keys(self::BANG) as $bang) {
            if (DB::table($bang)->exists()) {
                throw new RuntimeException('Không thể hoàn tác migration cơ sở khi các bảng còn dữ liệu.');
            }
        }

        $this->xoaBang(array_reverse(array_keys(self::BANG)));
    }

    private function kiemTraCoSoDuLieuHienTai(array $cacBang, string $tenSoMigration): void
    {
        if (array_diff($cacBang, array_keys(self::BANG)) !== []
            || array_diff(array_keys(self::BANG), $cacBang) !== []
            || ! DB::table($tenSoMigration)->exists()) {
            throw new RuntimeException('Cơ sở dữ liệu hiện tại không khớp bộ bảng hoặc thiếu lịch sử migration.');
        }

        foreach (self::BANG as $bang => $mongDoi) {
            $ketQua = array_values((array) DB::selectOne("SHOW CREATE TABLE `$bang`"));
            if ($this->dinhNghia($ketQua[1]) !== $this->dinhNghia($mongDoi)) {
                throw new RuntimeException("Cấu trúc bảng $bang khác bộ cài. Kiểm tra trước khi ghi nhận migration.");
            }
        }
    }

    private function dinhNghia(string $sql): string
    {
        // The next ID depends on the data, independently of the table definition.
        return preg_replace('/ AUTO_INCREMENT=\d+(?= DEFAULT CHARSET=)/', '', $sql);
    }

    private function xoaBang(array $cacBang): void
    {
        foreach ($cacBang as $bang) {
            Schema::dropIfExists($bang);
        }
    }
};
