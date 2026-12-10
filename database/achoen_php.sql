-- A Choén HRM · dữ liệu mẫu tổng hợp. Chọn database achoen_php trống trước khi import.

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cham_cong` WRITE;
/*!40000 ALTER TABLE `cham_cong` DISABLE KEYS */;
INSERT INTO `cham_cong` VALUES (1,2,1,1,'2026-12-05 07:00:00','2026-12-05 13:00:00',0,0,0,'completed',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23','2026-12-05 07:00:00','2026-12-05 13:00:00',30,21600,1),(2,2,2,2,'2026-12-07 15:08:00','2026-12-07 23:25:00',8,5,0,'completed',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23','2026-12-07 15:00:00','2026-12-07 23:30:00',30,29820,1),(3,2,3,1,'2026-12-09 07:00:00','2026-12-09 13:00:00',0,0,0,'completed',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23','2026-12-09 07:00:00','2026-12-09 13:00:00',30,21600,1),(4,3,6,4,'2026-12-08 15:00:00','2026-12-08 23:00:00',0,0,0,'completed',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23','2026-12-08 15:00:00','2026-12-08 23:00:00',30,28800,1);
/*!40000 ALTER TABLE `cham_cong` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `nhat_ky_hoat_dong` WRITE;
/*!40000 ALTER TABLE `nhat_ky_hoat_dong` DISABLE KEYS */;
INSERT INTO `nhat_ky_hoat_dong` VALUES (1,1,'attendance.corrected','attendances',1,'{\"schedule_id\":1,\"store_id\":1,\"schedule_status\":\"scheduled\",\"check_in_time\":null,\"check_out_time\":null,\"record\":null}','{\"schedule_id\":1,\"store_id\":1,\"schedule_status\":\"completed\",\"check_in_time\":\"14:00:00\",\"check_out_time\":\"20:00:00\",\"record\":{\"check_in_at\":\"2026-12-05T07:00:00.000000Z\",\"check_out_at\":\"2026-12-05T13:00:00.000000Z\",\"status\":\"completed\",\"late_minutes\":0,\"early_leave_minutes\":0,\"actual_work_seconds\":21600,\"scheduled_start_at\":\"2026-12-05T07:00:00.000000Z\",\"scheduled_end_at\":\"2026-12-05T13:00:00.000000Z\",\"scheduled_break_minutes\":30,\"revision\":1},\"reason\":\"\\u0110\\u1ed1i so\\u00e1t gi\\u1edd v\\u00e0o, ra theo s\\u1ed5 giao ca\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(2,1,'attendance.corrected','attendances',2,'{\"schedule_id\":2,\"store_id\":1,\"schedule_status\":\"scheduled\",\"check_in_time\":null,\"check_out_time\":null,\"record\":null}','{\"schedule_id\":2,\"store_id\":1,\"schedule_status\":\"completed\",\"check_in_time\":\"22:08:00\",\"check_out_time\":\"06:25:00\",\"record\":{\"check_in_at\":\"2026-12-07T15:08:00.000000Z\",\"check_out_at\":\"2026-12-07T23:25:00.000000Z\",\"status\":\"completed\",\"late_minutes\":8,\"early_leave_minutes\":5,\"actual_work_seconds\":29820,\"scheduled_start_at\":\"2026-12-07T15:00:00.000000Z\",\"scheduled_end_at\":\"2026-12-07T23:30:00.000000Z\",\"scheduled_break_minutes\":30,\"revision\":1},\"reason\":\"\\u0110\\u1ed1i so\\u00e1t gi\\u1edd v\\u00e0o, ra theo s\\u1ed5 giao ca\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(3,1,'attendance.corrected','attendances',3,'{\"schedule_id\":3,\"store_id\":1,\"schedule_status\":\"scheduled\",\"check_in_time\":null,\"check_out_time\":null,\"record\":null}','{\"schedule_id\":3,\"store_id\":1,\"schedule_status\":\"completed\",\"check_in_time\":\"14:00:00\",\"check_out_time\":\"20:00:00\",\"record\":{\"check_in_at\":\"2026-12-09T07:00:00.000000Z\",\"check_out_at\":\"2026-12-09T13:00:00.000000Z\",\"status\":\"completed\",\"late_minutes\":0,\"early_leave_minutes\":0,\"actual_work_seconds\":21600,\"scheduled_start_at\":\"2026-12-09T07:00:00.000000Z\",\"scheduled_end_at\":\"2026-12-09T13:00:00.000000Z\",\"scheduled_break_minutes\":30,\"revision\":1},\"reason\":\"\\u0110\\u1ed1i so\\u00e1t gi\\u1edd v\\u00e0o, ra theo s\\u1ed5 giao ca\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(4,1,'compensation.observed','positions',3,NULL,'{\"base_salary\":\"0\",\"hourly_rate\":\"36000\"}',NULL,'2026-12-04 10:00:00','2026-12-04 10:00:00'),(5,1,'compensation.observed','employees',3,NULL,'{\"position_id\":3,\"pay_basis\":\"hourly\",\"hire_date\":\"2026-10-26\",\"active\":true,\"deleted_at\":null}',NULL,'2026-12-04 10:00:00','2026-12-04 10:00:00'),(6,1,'attendance.corrected','attendances',4,'{\"schedule_id\":6,\"store_id\":1,\"schedule_status\":\"scheduled\",\"check_in_time\":null,\"check_out_time\":null,\"record\":null}','{\"schedule_id\":6,\"store_id\":1,\"schedule_status\":\"completed\",\"check_in_time\":\"22:00:00\",\"check_out_time\":\"06:00:00\",\"record\":{\"check_in_at\":\"2026-12-08T15:00:00.000000Z\",\"check_out_at\":\"2026-12-08T23:00:00.000000Z\",\"status\":\"completed\",\"late_minutes\":0,\"early_leave_minutes\":0,\"actual_work_seconds\":28800,\"scheduled_start_at\":\"2026-12-08T15:00:00.000000Z\",\"scheduled_end_at\":\"2026-12-08T23:00:00.000000Z\",\"scheduled_break_minutes\":30,\"revision\":1},\"reason\":\"\\u0110\\u1ed1i so\\u00e1t gi\\u1edd v\\u00e0o, ra theo s\\u1ed5 giao ca\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(7,3,'leave_requests.submitted','leave_requests',1,NULL,'{\"status\":\"pending\",\"reason\":\"Gi\\u1ea3i quy\\u1ebft vi\\u1ec7c gia \\u0111\\u00ecnh\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(8,3,'shift_exchange_requests.submitted','shift_exchange_requests',1,NULL,'{\"status\":\"pending\",\"reason\":\"\\u0110\\u1ed5i l\\u1ecbch \\u0111\\u1ec3 gi\\u1ea3i quy\\u1ebft vi\\u1ec7c c\\u00e1 nh\\u00e2n\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(9,1,'payrolls.calculated','payrolls',1,NULL,'{\"employee_id\":3,\"store_id\":1,\"actual_work_seconds\":28800,\"pay_basis\":\"hourly\",\"hourly_rate\":\"36000\",\"base_salary\":\"288000\",\"overtime_pay\":0,\"allowances\":\"0\",\"deductions\":\"0\",\"total_salary\":\"288000\",\"source_hash\":\"90535f3acc7aebae419f9f9a6c038d414348b804de5f6b1c8a6e84b32e11a51a\",\"calculation_inputs\":\"{\\\"version\\\":3,\\\"start_date\\\":\\\"2026-12-06\\\",\\\"end_date\\\":\\\"2026-12-08\\\",\\\"employee_id\\\":3,\\\"employee_code\\\":\\\"NV003\\\",\\\"employee_name\\\":\\\"Ng\\\\u00f4 Minh Khoa\\\",\\\"store_id\\\":1,\\\"store_name\\\":\\\"A Cho\\\\u00e9n B\\\\u1ebfn S\\\\u00f4ng\\\",\\\"position_id\\\":3,\\\"hire_date\\\":\\\"2026-10-26\\\",\\\"employment_active\\\":true,\\\"deleted_at\\\":null,\\\"basis\\\":\\\"hourly\\\",\\\"current_position_rate\\\":\\\"36000\\\",\\\"attendance\\\":[{\\\"id\\\":4,\\\"revision\\\":1,\\\"schedule_id\\\":6,\\\"work_date\\\":\\\"2026-12-08\\\",\\\"store_id\\\":1,\\\"shift_id\\\":4,\\\"scheduled_shift_id\\\":4,\\\"scheduled_employee_id\\\":3,\\\"schedule_status\\\":null,\\\"check_in_at\\\":\\\"2026-12-08T15:00:00+00:00\\\",\\\"check_out_at\\\":\\\"2026-12-08T23:00:00+00:00\\\",\\\"overtime_minutes\\\":0,\\\"seconds\\\":28800}],\\\"approved_leave\\\":[],\\\"issues\\\":[],\\\"seconds\\\":28800,\\\"schedules\\\":[{\\\"id\\\":6,\\\"version\\\":1,\\\"date\\\":\\\"2026-12-08\\\",\\\"status\\\":\\\"completed\\\",\\\"shift_id\\\":4,\\\"store_id\\\":1,\\\"starts_at\\\":\\\"2026-12-08T15:00:00+00:00\\\",\\\"ends_at\\\":\\\"2026-12-08T23:00:00+00:00\\\"}],\\\"period_ends_at\\\":\\\"2026-12-08T17:00:00+00:00\\\",\\\"unfinished_until\\\":\\\"2026-12-08T23:00:00+00:00\\\",\\\"compensation_history\\\":{\\\"employment\\\":{\\\"opening\\\":{\\\"id\\\":5,\\\"effective_at\\\":\\\"2026-12-04T17:00:00+00:00\\\",\\\"actor_id\\\":1,\\\"prior\\\":null,\\\"values\\\":{\\\"position_id\\\":3,\\\"pay_basis\\\":\\\"hourly\\\",\\\"hire_date\\\":\\\"2026-10-26\\\",\\\"active\\\":true,\\\"deleted_at\\\":null}},\\\"changes\\\":[],\\\"following\\\":null},\\\"historical_position_id\\\":3,\\\"position_rates\\\":{\\\"opening\\\":{\\\"id\\\":4,\\\"effective_at\\\":\\\"2026-12-04T17:00:00+00:00\\\",\\\"actor_id\\\":1,\\\"prior\\\":null,\\\"values\\\":{\\\"base_salary\\\":\\\"0\\\",\\\"hourly_rate\\\":\\\"36000\\\"}},\\\"changes\\\":[],\\\"following\\\":null},\\\"rate\\\":\\\"36000\\\",\\\"basis\\\":\\\"hourly\\\",\\\"hourly_basis_observed\\\":true,\\\"fixed_basis_observed\\\":false,\\\"conflicting\\\":false,\\\"basis_conflicting\\\":false,\\\"changed\\\":false,\\\"uniform\\\":true},\\\"compensation_change_seen\\\":false,\\\"zero_rate\\\":false,\\\"payroll_store_id\\\":1,\\\"payroll_store_name\\\":\\\"A Cho\\\\u00e9n B\\\\u1ebfn S\\\\u00f4ng\\\",\\\"period_rate\\\":\\\"36000\\\",\\\"submitted_period_rate\\\":null,\\\"manual_fixed_amount\\\":null,\\\"compensation_reason\\\":null,\\\"adjustment_reason\\\":null}\",\"status\":\"draft\",\"payroll_period_id\":1,\"updated_at\":\"2026-12-09 21:45:23\",\"created_at\":\"2026-12-09 21:45:23\",\"id\":1}','127.0.0.1','2026-12-09 14:45:23','2026-12-09 14:45:23');
/*!40000 ALTER TABLE `nhat_ky_hoat_dong` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `nhan_vien` WRITE;
/*!40000 ALTER TABLE `nhan_vien` DISABLE KEYS */;
INSERT INTO `nhan_vien` VALUES (1,2,1,1,'NV001',NULL,NULL,NULL,'2026-09-09',1,NULL,'2026-12-09 14:45:22','2026-12-09 14:45:22','fixed'),(2,3,1,2,'NV002',NULL,NULL,NULL,'2026-09-09',1,NULL,'2026-12-09 14:45:22','2026-12-09 14:45:22','hourly'),(3,4,1,3,'NV003',NULL,NULL,NULL,'2026-10-26',1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23','hourly');
/*!40000 ALTER TABLE `nhan_vien` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `yeu_cau_nghi_phep` WRITE;
/*!40000 ALTER TABLE `yeu_cau_nghi_phep` DISABLE KEYS */;
INSERT INTO `yeu_cau_nghi_phep` VALUES (1,2,NULL,'personal','2026-12-18','2026-12-18',1,'Giải quyết việc gia đình','pending',NULL,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL,NULL);
/*!40000 ALTER TABLE `yeu_cau_nghi_phep` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026_12_10_000001_tao_co_so_du_lieu_nhan_su',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `thong_bao` WRITE;
/*!40000 ALTER TABLE `thong_bao` DISABLE KEYS */;
/*!40000 ALTER TABLE `thong_bao` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `phan_bo_cham_cong` (
  `cham_cong_id` bigint(20) unsigned NOT NULL,
  `bang_luong_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`cham_cong_id`),
  KEY `payroll_attendance_allocations_payroll_id_foreign` (`bang_luong_id`),
  CONSTRAINT `payroll_attendance_allocations_attendance_id_foreign` FOREIGN KEY (`cham_cong_id`) REFERENCES `cham_cong` (`id`),
  CONSTRAINT `payroll_attendance_allocations_payroll_id_foreign` FOREIGN KEY (`bang_luong_id`) REFERENCES `bang_luong` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `phan_bo_cham_cong` WRITE;
/*!40000 ALTER TABLE `phan_bo_cham_cong` DISABLE KEYS */;
/*!40000 ALTER TABLE `phan_bo_cham_cong` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `chi_tiet_luong` WRITE;
/*!40000 ALTER TABLE `chi_tiet_luong` DISABLE KEYS */;
/*!40000 ALTER TABLE `chi_tiet_luong` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ky_luong` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ten` varchar(255) NOT NULL,
  `ngay_bat_dau` date NOT NULL,
  `ngay_ket_thuc` date NOT NULL,
  `trang_thai` varchar(255) NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ky_luong` WRITE;
/*!40000 ALTER TABLE `ky_luong` DISABLE KEYS */;
INSERT INTO `ky_luong` VALUES (1,'Kỳ lương theo giờ · Bến Sông','2026-12-06','2026-12-08','open','2026-12-09 14:45:23','2026-12-09 14:45:23');
/*!40000 ALTER TABLE `ky_luong` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bang_luong` WRITE;
/*!40000 ALTER TABLE `bang_luong` DISABLE KEYS */;
INSERT INTO `bang_luong` VALUES (1,1,3,288000,0,0,0,288000,'draft','2026-12-09 14:45:23','2026-12-09 14:45:23',1,28800,'hourly',36000,'{\"version\":3,\"start_date\":\"2026-12-06\",\"end_date\":\"2026-12-08\",\"employee_id\":3,\"employee_code\":\"NV003\",\"employee_name\":\"Ng\\u00f4 Minh Khoa\",\"store_id\":1,\"store_name\":\"A Cho\\u00e9n B\\u1ebfn S\\u00f4ng\",\"position_id\":3,\"hire_date\":\"2026-10-26\",\"employment_active\":true,\"deleted_at\":null,\"basis\":\"hourly\",\"current_position_rate\":\"36000\",\"attendance\":[{\"id\":4,\"revision\":1,\"schedule_id\":6,\"work_date\":\"2026-12-08\",\"store_id\":1,\"shift_id\":4,\"scheduled_shift_id\":4,\"scheduled_employee_id\":3,\"schedule_status\":null,\"check_in_at\":\"2026-12-08T15:00:00+00:00\",\"check_out_at\":\"2026-12-08T23:00:00+00:00\",\"overtime_minutes\":0,\"seconds\":28800}],\"approved_leave\":[],\"issues\":[],\"seconds\":28800,\"schedules\":[{\"id\":6,\"version\":1,\"date\":\"2026-12-08\",\"status\":\"completed\",\"shift_id\":4,\"store_id\":1,\"starts_at\":\"2026-12-08T15:00:00+00:00\",\"ends_at\":\"2026-12-08T23:00:00+00:00\"}],\"period_ends_at\":\"2026-12-08T17:00:00+00:00\",\"unfinished_until\":\"2026-12-08T23:00:00+00:00\",\"compensation_history\":{\"employment\":{\"opening\":{\"id\":5,\"effective_at\":\"2026-12-04T17:00:00+00:00\",\"actor_id\":1,\"prior\":null,\"values\":{\"position_id\":3,\"pay_basis\":\"hourly\",\"hire_date\":\"2026-10-26\",\"active\":true,\"deleted_at\":null}},\"changes\":[],\"following\":null},\"historical_position_id\":3,\"position_rates\":{\"opening\":{\"id\":4,\"effective_at\":\"2026-12-04T17:00:00+00:00\",\"actor_id\":1,\"prior\":null,\"values\":{\"base_salary\":\"0\",\"hourly_rate\":\"36000\"}},\"changes\":[],\"following\":null},\"rate\":\"36000\",\"basis\":\"hourly\",\"hourly_basis_observed\":true,\"fixed_basis_observed\":false,\"conflicting\":false,\"basis_conflicting\":false,\"changed\":false,\"uniform\":true},\"compensation_change_seen\":false,\"zero_rate\":false,\"payroll_store_id\":1,\"payroll_store_name\":\"A Cho\\u00e9n B\\u1ebfn S\\u00f4ng\",\"period_rate\":\"36000\",\"submitted_period_rate\":null,\"manual_fixed_amount\":null,\"compensation_reason\":null,\"adjustment_reason\":null}','90535f3acc7aebae419f9f9a6c038d414348b804de5f6b1c8a6e84b32e11a51a');
/*!40000 ALTER TABLE `bang_luong` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `chuc_vu` WRITE;
/*!40000 ALTER TABLE `chuc_vu` DISABLE KEYS */;
INSERT INTO `chuc_vu` VALUES (1,'Quản lý cửa hàng','QL',12000000,0,NULL,1,NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21'),(2,'Nhân viên phục vụ','PV',0,32000,NULL,1,NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21'),(3,'Nhân viên phục vụ theo giờ','PV-TG',0,36000,NULL,1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23');
/*!40000 ALTER TABLE `chuc_vu` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `vai_tro` WRITE;
/*!40000 ALTER TABLE `vai_tro` DISABLE KEYS */;
INSERT INTO `vai_tro` VALUES (1,'Quản trị viên','admin',NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21'),(2,'Quản lý','manager',NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21'),(3,'Nhân viên','employee',NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21');
/*!40000 ALTER TABLE `vai_tro` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `yeu_cau_doi_ca` WRITE;
/*!40000 ALTER TABLE `yeu_cau_doi_ca` DISABLE KEYS */;
INSERT INTO `yeu_cau_doi_ca` VALUES (1,2,3,8,NULL,'Đổi lịch để giải quyết việc cá nhân','pending',NULL,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL,'{\"before\":[{\"id\":8,\"employee_id\":2,\"shift_id\":3,\"store_id\":1,\"work_date\":\"2026-12-19\",\"shift_name\":\"Ca chi\\u1ec1u ph\\u1ee5c v\\u1ee5\",\"start_time\":\"14:00:00\",\"end_time\":\"20:00:00\",\"status\":\"scheduled\",\"attendance_version\":0},{\"id\":9,\"employee_id\":3,\"shift_id\":4,\"store_id\":1,\"work_date\":\"2026-12-20\",\"shift_name\":\"Ca khuya ph\\u1ee5c v\\u1ee5\",\"start_time\":\"22:00:00\",\"end_time\":\"06:00:00\",\"status\":\"scheduled\",\"attendance_version\":0}]}',9,'80f45c6fb46103a4bb860cfa95fd5c2011dd710aa044b6c4f811dbc3a2d35ae8',NULL);
/*!40000 ALTER TABLE `yeu_cau_doi_ca` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ca_lam_viec` WRITE;
/*!40000 ALTER TABLE `ca_lam_viec` DISABLE KEYS */;
INSERT INTO `ca_lam_viec` VALUES (1,1,NULL,'Ca chiều nhà hàng','BS-CH-01','14:00:00','20:00:00',30,1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(2,1,NULL,'Ca khuya đóng quán','BS-DEM-01','22:00:00','06:30:00',30,1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(3,1,NULL,'Ca chiều phục vụ','BS-CH-02','14:00:00','20:00:00',30,1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(4,1,NULL,'Ca khuya phục vụ','BS-DEM-02','22:00:00','06:00:00',30,1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23');
/*!40000 ALTER TABLE `ca_lam_viec` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cua_hang` WRITE;
/*!40000 ALTER TABLE `cua_hang` DISABLE KEYS */;
INSERT INTO `cua_hang` VALUES (1,'A Choén Bến Sông','12 đường Bếp Tre, phường An Khánh, TP. Hồ Chí Minh','0900000101',NULL,NULL,1,NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21'),(2,'A Choén Vườn Mía','45 đường Vườn Mía, phường Hải Châu, Đà Nẵng','0900000102',NULL,NULL,1,NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21');
/*!40000 ALTER TABLE `cua_hang` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tai_khoan` WRITE;
/*!40000 ALTER TABLE `tai_khoan` DISABLE KEYS */;
INSERT INTO `tai_khoan` VALUES (1,'Nguyễn Minh An','admin@achoen.com',NULL,'$2y$12$S8s9B1cBb3YPckr54/caDu2mEHuvJwAUxLea2QiR0Tvl2RvDVXHlW',1,NULL,NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21',0,1),(2,'Trần Thảo Linh','manager@achoen.com',NULL,'$2y$12$GIshLbyF6oo.78juKLImLuucMPd2L3qXFVrCp4jDZCfC6t7kfB6Le',2,NULL,NULL,'2026-12-09 14:45:22','2026-12-09 14:45:22',0,1),(3,'Lê Gia Hân','employee@achoen.com',NULL,'$2y$12$HvkuLjzEK7DP3.nWIOyLFugHYojDX1G4hLz4M/CcDfDwbUpFvD9dG',3,NULL,NULL,'2026-12-09 14:45:22','2026-12-09 14:45:22',0,1),(4,'Ngô Minh Khoa','colleague@achoen.test',NULL,'$2y$12$xJxDLVs/FRBFQ89v5TNazOP4moulBaqrxcfQa3whqBxmVFNmB4dRq',3,NULL,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23',0,1);
/*!40000 ALTER TABLE `tai_khoan` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `lich_lam_viec` WRITE;
/*!40000 ALTER TABLE `lich_lam_viec` DISABLE KEYS */;
INSERT INTO `lich_lam_viec` VALUES (1,2,1,1,'2026-12-05','14:00:00','20:00:00','completed','Phân ca phục vụ tại Bến Sông','2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL),(2,2,2,1,'2026-12-07','22:08:00','06:25:00','completed','Phân ca phục vụ tại Bến Sông','2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL),(3,2,1,1,'2026-12-09','14:00:00','20:00:00','completed','Phân ca phục vụ tại Bến Sông','2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL),(4,2,1,1,'2026-12-11',NULL,NULL,'scheduled','Phân ca phục vụ tại Bến Sông','2026-12-09 14:45:23','2026-12-09 14:45:23',0,NULL),(5,2,2,1,'2026-12-13',NULL,NULL,'scheduled','Phân ca phục vụ tại Bến Sông','2026-12-09 14:45:23','2026-12-09 14:45:23',0,NULL),(6,3,4,1,'2026-12-08','22:00:00','06:00:00','completed','Phân ca phục vụ','2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL),(7,2,3,1,'2026-12-18',NULL,NULL,'scheduled','Phân ca phục vụ','2026-12-09 14:45:23','2026-12-09 14:45:23',0,NULL),(8,2,3,1,'2026-12-19',NULL,NULL,'scheduled','Phân ca phục vụ','2026-12-09 14:45:23','2026-12-09 14:45:23',0,NULL),(9,3,4,1,'2026-12-20',NULL,NULL,'scheduled','Phân ca phục vụ','2026-12-09 14:45:23','2026-12-09 14:45:23',0,NULL);
/*!40000 ALTER TABLE `lich_lam_viec` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
