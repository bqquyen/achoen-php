-- A Choén HRM · dữ liệu demo tổng hợp. Chọn database achoen_php trống trước khi import.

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
CREATE TABLE `attendances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `work_schedule_id` bigint(20) unsigned DEFAULT NULL,
  `shift_id` bigint(20) unsigned DEFAULT NULL,
  `check_in_at` datetime DEFAULT NULL,
  `check_out_at` datetime DEFAULT NULL,
  `late_minutes` int(10) unsigned NOT NULL DEFAULT 0,
  `early_leave_minutes` int(10) unsigned NOT NULL DEFAULT 0,
  `overtime_minutes` int(10) unsigned NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'present',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `scheduled_start_at` datetime DEFAULT NULL,
  `scheduled_end_at` datetime DEFAULT NULL,
  `scheduled_break_minutes` smallint(5) unsigned DEFAULT NULL,
  `actual_work_seconds` int(10) unsigned DEFAULT NULL,
  `revision` int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendances_work_schedule_id_unique` (`work_schedule_id`),
  KEY `attendances_shift_id_foreign` (`shift_id`),
  KEY `attendances_employee_id_work_schedule_id_shift_id_index` (`employee_id`,`work_schedule_id`,`shift_id`),
  KEY `attendance_employee_interval_index` (`employee_id`,`check_out_at`,`check_in_at`),
  CONSTRAINT `attendances_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendances_shift_id_foreign` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `attendances_work_schedule_id_foreign` FOREIGN KEY (`work_schedule_id`) REFERENCES `work_schedules` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `attendances` WRITE;
/*!40000 ALTER TABLE `attendances` DISABLE KEYS */;
INSERT INTO `attendances` VALUES (1,2,1,1,'2026-12-05 07:00:00','2026-12-05 13:00:00',0,0,0,'completed',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23','2026-12-05 07:00:00','2026-12-05 13:00:00',30,21600,1),(2,2,2,2,'2026-12-07 15:08:00','2026-12-07 23:25:00',8,5,0,'completed',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23','2026-12-07 15:00:00','2026-12-07 23:30:00',30,29820,1),(3,2,3,1,'2026-12-09 07:00:00','2026-12-09 13:00:00',0,0,0,'completed',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23','2026-12-09 07:00:00','2026-12-09 13:00:00',30,21600,1),(4,3,6,4,'2026-12-08 15:00:00','2026-12-08 23:00:00',0,0,0,'completed',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23','2026-12-08 15:00:00','2026-12-08 23:00:00',30,28800,1);
/*!40000 ALTER TABLE `attendances` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `table_name` varchar(255) NOT NULL,
  `record_id` bigint(20) unsigned DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_created_at_table_name_index` (`user_id`,`created_at`,`table_name`),
  KEY `audit_compensation_history` (`table_name`,`record_id`,`action`,`created_at`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,1,'attendance.corrected','attendances',1,'{\"schedule_id\":1,\"store_id\":1,\"schedule_status\":\"scheduled\",\"check_in_time\":null,\"check_out_time\":null,\"record\":null}','{\"schedule_id\":1,\"store_id\":1,\"schedule_status\":\"completed\",\"check_in_time\":\"14:00:00\",\"check_out_time\":\"20:00:00\",\"record\":{\"check_in_at\":\"2026-12-05T07:00:00.000000Z\",\"check_out_at\":\"2026-12-05T13:00:00.000000Z\",\"status\":\"completed\",\"late_minutes\":0,\"early_leave_minutes\":0,\"actual_work_seconds\":21600,\"scheduled_start_at\":\"2026-12-05T07:00:00.000000Z\",\"scheduled_end_at\":\"2026-12-05T13:00:00.000000Z\",\"scheduled_break_minutes\":30,\"revision\":1},\"reason\":\"D\\u1eef li\\u1ec7u demo Workforce\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(2,1,'attendance.corrected','attendances',2,'{\"schedule_id\":2,\"store_id\":1,\"schedule_status\":\"scheduled\",\"check_in_time\":null,\"check_out_time\":null,\"record\":null}','{\"schedule_id\":2,\"store_id\":1,\"schedule_status\":\"completed\",\"check_in_time\":\"22:08:00\",\"check_out_time\":\"06:25:00\",\"record\":{\"check_in_at\":\"2026-12-07T15:08:00.000000Z\",\"check_out_at\":\"2026-12-07T23:25:00.000000Z\",\"status\":\"completed\",\"late_minutes\":8,\"early_leave_minutes\":5,\"actual_work_seconds\":29820,\"scheduled_start_at\":\"2026-12-07T15:00:00.000000Z\",\"scheduled_end_at\":\"2026-12-07T23:30:00.000000Z\",\"scheduled_break_minutes\":30,\"revision\":1},\"reason\":\"D\\u1eef li\\u1ec7u demo Workforce\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(3,1,'attendance.corrected','attendances',3,'{\"schedule_id\":3,\"store_id\":1,\"schedule_status\":\"scheduled\",\"check_in_time\":null,\"check_out_time\":null,\"record\":null}','{\"schedule_id\":3,\"store_id\":1,\"schedule_status\":\"completed\",\"check_in_time\":\"14:00:00\",\"check_out_time\":\"20:00:00\",\"record\":{\"check_in_at\":\"2026-12-09T07:00:00.000000Z\",\"check_out_at\":\"2026-12-09T13:00:00.000000Z\",\"status\":\"completed\",\"late_minutes\":0,\"early_leave_minutes\":0,\"actual_work_seconds\":21600,\"scheduled_start_at\":\"2026-12-09T07:00:00.000000Z\",\"scheduled_end_at\":\"2026-12-09T13:00:00.000000Z\",\"scheduled_break_minutes\":30,\"revision\":1},\"reason\":\"D\\u1eef li\\u1ec7u demo Workforce\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(4,1,'compensation.observed','positions',3,NULL,'{\"base_salary\":\"0\",\"hourly_rate\":\"36000\"}',NULL,'2026-12-04 10:00:00','2026-12-04 10:00:00'),(5,1,'compensation.observed','employees',3,NULL,'{\"position_id\":3,\"pay_basis\":\"hourly\",\"hire_date\":\"2026-10-26\",\"active\":true,\"deleted_at\":null}',NULL,'2026-12-04 10:00:00','2026-12-04 10:00:00'),(6,1,'attendance.corrected','attendances',4,'{\"schedule_id\":6,\"store_id\":1,\"schedule_status\":\"scheduled\",\"check_in_time\":null,\"check_out_time\":null,\"record\":null}','{\"schedule_id\":6,\"store_id\":1,\"schedule_status\":\"completed\",\"check_in_time\":\"22:00:00\",\"check_out_time\":\"06:00:00\",\"record\":{\"check_in_at\":\"2026-12-08T15:00:00.000000Z\",\"check_out_at\":\"2026-12-08T23:00:00.000000Z\",\"status\":\"completed\",\"late_minutes\":0,\"early_leave_minutes\":0,\"actual_work_seconds\":28800,\"scheduled_start_at\":\"2026-12-08T15:00:00.000000Z\",\"scheduled_end_at\":\"2026-12-08T23:00:00.000000Z\",\"scheduled_break_minutes\":30,\"revision\":1},\"reason\":\"D\\u1eef li\\u1ec7u ch\\u1ea5m c\\u00f4ng demo Phase 5\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(7,3,'leave_requests.submitted','leave_requests',1,NULL,'{\"status\":\"pending\",\"reason\":\"Demo Phase 5 \\u00b7 Ngh\\u1ec9 vi\\u1ec7c ri\\u00eang\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(8,3,'shift_exchange_requests.submitted','shift_exchange_requests',1,NULL,'{\"status\":\"pending\",\"reason\":\"Demo Phase 5 \\u00b7 \\u0110\\u1ed5i ca v\\u1edbi \\u0111\\u1ed3ng nghi\\u1ec7p\"}',NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(9,1,'payrolls.calculated','payrolls',1,NULL,'{\"employee_id\":3,\"store_id\":1,\"actual_work_seconds\":28800,\"pay_basis\":\"hourly\",\"hourly_rate\":\"36000\",\"base_salary\":\"288000\",\"overtime_pay\":0,\"allowances\":\"0\",\"deductions\":\"0\",\"total_salary\":\"288000\",\"source_hash\":\"85bfb169bfe552dac3792076bce40b3e2b80df6508f88772b5ceef6342b19691\",\"calculation_inputs\":\"{\\\"version\\\":3,\\\"start_date\\\":\\\"2026-12-06\\\",\\\"end_date\\\":\\\"2026-12-08\\\",\\\"employee_id\\\":3,\\\"employee_code\\\":\\\"P5-DEMO-NV\\\",\\\"employee_name\\\":\\\"Ng\\\\u00f4 Minh Khoa (Demo)\\\",\\\"store_id\\\":1,\\\"store_name\\\":\\\"A Cho\\\\u00e9n B\\\\u1ebfn S\\\\u00f4ng\\\",\\\"position_id\\\":3,\\\"hire_date\\\":\\\"2026-10-26\\\",\\\"employment_active\\\":true,\\\"deleted_at\\\":null,\\\"basis\\\":\\\"hourly\\\",\\\"current_position_rate\\\":\\\"36000\\\",\\\"attendance\\\":[{\\\"id\\\":4,\\\"revision\\\":1,\\\"schedule_id\\\":6,\\\"work_date\\\":\\\"2026-12-08\\\",\\\"store_id\\\":1,\\\"shift_id\\\":4,\\\"scheduled_shift_id\\\":4,\\\"scheduled_employee_id\\\":3,\\\"schedule_status\\\":null,\\\"check_in_at\\\":\\\"2026-12-08T15:00:00+00:00\\\",\\\"check_out_at\\\":\\\"2026-12-08T23:00:00+00:00\\\",\\\"overtime_minutes\\\":0,\\\"seconds\\\":28800}],\\\"approved_leave\\\":[],\\\"issues\\\":[],\\\"seconds\\\":28800,\\\"schedules\\\":[{\\\"id\\\":6,\\\"version\\\":1,\\\"date\\\":\\\"2026-12-08\\\",\\\"status\\\":\\\"completed\\\",\\\"shift_id\\\":4,\\\"store_id\\\":1,\\\"starts_at\\\":\\\"2026-12-08T15:00:00+00:00\\\",\\\"ends_at\\\":\\\"2026-12-08T23:00:00+00:00\\\"}],\\\"period_ends_at\\\":\\\"2026-12-08T17:00:00+00:00\\\",\\\"unfinished_until\\\":\\\"2026-12-08T23:00:00+00:00\\\",\\\"compensation_history\\\":{\\\"employment\\\":{\\\"opening\\\":{\\\"id\\\":5,\\\"effective_at\\\":\\\"2026-12-04T17:00:00+00:00\\\",\\\"actor_id\\\":1,\\\"prior\\\":null,\\\"values\\\":{\\\"position_id\\\":3,\\\"pay_basis\\\":\\\"hourly\\\",\\\"hire_date\\\":\\\"2026-10-26\\\",\\\"active\\\":true,\\\"deleted_at\\\":null}},\\\"changes\\\":[],\\\"following\\\":null},\\\"historical_position_id\\\":3,\\\"position_rates\\\":{\\\"opening\\\":{\\\"id\\\":4,\\\"effective_at\\\":\\\"2026-12-04T17:00:00+00:00\\\",\\\"actor_id\\\":1,\\\"prior\\\":null,\\\"values\\\":{\\\"base_salary\\\":\\\"0\\\",\\\"hourly_rate\\\":\\\"36000\\\"}},\\\"changes\\\":[],\\\"following\\\":null},\\\"rate\\\":\\\"36000\\\",\\\"basis\\\":\\\"hourly\\\",\\\"hourly_basis_observed\\\":true,\\\"fixed_basis_observed\\\":false,\\\"conflicting\\\":false,\\\"basis_conflicting\\\":false,\\\"changed\\\":false,\\\"uniform\\\":true},\\\"compensation_change_seen\\\":false,\\\"zero_rate\\\":false,\\\"payroll_store_id\\\":1,\\\"payroll_store_name\\\":\\\"A Cho\\\\u00e9n B\\\\u1ebfn S\\\\u00f4ng\\\",\\\"period_rate\\\":\\\"36000\\\",\\\"submitted_period_rate\\\":null,\\\"manual_fixed_amount\\\":null,\\\"compensation_reason\\\":null,\\\"adjustment_reason\\\":null}\",\"status\":\"draft\",\"payroll_period_id\":1,\"updated_at\":\"2026-12-09 21:45:23\",\"created_at\":\"2026-12-09 21:45:23\",\"id\":1}','127.0.0.1','2026-12-09 14:45:23','2026-12-09 14:45:23');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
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
CREATE TABLE `employees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `store_id` bigint(20) unsigned NOT NULL,
  `position_id` bigint(20) unsigned NOT NULL,
  `employee_code` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pay_basis` varchar(12) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_user_id_unique` (`user_id`),
  UNIQUE KEY `employees_employee_code_unique` (`employee_code`),
  KEY `employees_position_id_foreign` (`position_id`),
  KEY `employees_store_id_position_id_is_active_index` (`store_id`,`position_id`,`is_active`),
  CONSTRAINT `employees_position_id_foreign` FOREIGN KEY (`position_id`) REFERENCES `positions` (`id`),
  CONSTRAINT `employees_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`),
  CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
INSERT INTO `employees` VALUES (1,2,1,1,'NV001',NULL,NULL,NULL,'2026-09-09',1,NULL,'2026-12-09 14:45:22','2026-12-09 14:45:22','fixed'),(2,3,1,2,'NV002',NULL,NULL,NULL,'2026-09-09',1,NULL,'2026-12-09 14:45:22','2026-12-09 14:45:22','hourly'),(3,4,1,3,'P5-DEMO-NV',NULL,NULL,NULL,'2026-10-26',1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23','hourly');
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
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
CREATE TABLE `leave_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `approved_by_id` bigint(20) unsigned DEFAULT NULL,
  `leave_type` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_days` int(10) unsigned NOT NULL,
  `reason` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `store_id` bigint(20) unsigned DEFAULT NULL,
  `decided_at` datetime DEFAULT NULL,
  `schedule_history` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`schedule_history`)),
  PRIMARY KEY (`id`),
  KEY `leave_requests_approved_by_id_foreign` (`approved_by_id`),
  KEY `leave_requests_employee_id_status_index` (`employee_id`,`status`),
  KEY `leave_requests_store_id_status_index` (`store_id`,`status`),
  CONSTRAINT `leave_requests_approved_by_id_foreign` FOREIGN KEY (`approved_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `leave_requests_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `leave_requests_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `leave_requests` WRITE;
/*!40000 ALTER TABLE `leave_requests` DISABLE KEYS */;
INSERT INTO `leave_requests` VALUES (1,2,NULL,'personal','2026-12-18','2026-12-18',1,'Demo Phase 5 · Nghỉ việc riêng','pending',NULL,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL,NULL);
/*!40000 ALTER TABLE `leave_requests` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_01_01_000003_create_roles_table',1),(5,'2025_01_01_000004_create_stores_table',1),(6,'2025_01_01_000005_create_positions_table',1),(7,'2025_01_01_000006_add_role_id_foreign_to_users_table',1),(8,'2025_01_01_000007_create_employees_table',1),(9,'2025_01_01_000008_create_shifts_table',1),(10,'2025_01_01_000009_create_work_schedules_table',1),(11,'2025_01_01_000010_create_attendances_table',1),(12,'2025_01_01_000011_create_leave_requests_table',1),(13,'2025_01_01_000012_create_shift_exchange_requests_table',1),(14,'2025_01_01_000013_create_payroll_periods_table',1),(15,'2025_01_01_000014_create_payrolls_table',1),(16,'2025_01_01_000015_create_payroll_details_table',1),(17,'2025_01_01_000016_create_notifications_table',1),(18,'2025_01_01_000017_create_audit_logs_table',1),(19,'2026_12_03_000001_add_session_version_to_users_table',1),(20,'2026_12_03_000002_add_attendance_snapshots',1),(21,'2026_12_03_000003_add_attendance_schedule_version',1),(22,'2026_12_03_000004_index_attendance_intervals',1),(23,'2026_12_03_000005_add_workforce_request_metadata',1),(24,'2026_12_08_000001_add_payroll_calculation_snapshot',1),(25,'2026_12_08_000002_add_employee_pay_basis',1),(26,'2026_12_09_000001_add_phase_one_account_status',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `action_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_is_read_index` (`user_id`,`is_read`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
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
CREATE TABLE `payroll_attendance_allocations` (
  `attendance_id` bigint(20) unsigned NOT NULL,
  `payroll_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`attendance_id`),
  KEY `payroll_attendance_allocations_payroll_id_foreign` (`payroll_id`),
  CONSTRAINT `payroll_attendance_allocations_attendance_id_foreign` FOREIGN KEY (`attendance_id`) REFERENCES `attendances` (`id`),
  CONSTRAINT `payroll_attendance_allocations_payroll_id_foreign` FOREIGN KEY (`payroll_id`) REFERENCES `payrolls` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payroll_attendance_allocations` WRITE;
/*!40000 ALTER TABLE `payroll_attendance_allocations` DISABLE KEYS */;
/*!40000 ALTER TABLE `payroll_attendance_allocations` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payroll_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `payroll_id` bigint(20) unsigned NOT NULL,
  `description` varchar(255) NOT NULL,
  `amount` decimal(15,0) NOT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payroll_details_payroll_id_foreign` (`payroll_id`),
  CONSTRAINT `payroll_details_payroll_id_foreign` FOREIGN KEY (`payroll_id`) REFERENCES `payrolls` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payroll_details` WRITE;
/*!40000 ALTER TABLE `payroll_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `payroll_details` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payroll_periods` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payroll_periods` WRITE;
/*!40000 ALTER TABLE `payroll_periods` DISABLE KEYS */;
INSERT INTO `payroll_periods` VALUES (1,'Demo Phase 5 · Lương theo giờ','2026-12-06','2026-12-08','open','2026-12-09 14:45:23','2026-12-09 14:45:23');
/*!40000 ALTER TABLE `payroll_periods` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payrolls` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `payroll_period_id` bigint(20) unsigned NOT NULL,
  `employee_id` bigint(20) unsigned NOT NULL,
  `base_salary` decimal(15,0) NOT NULL DEFAULT 0,
  `overtime_pay` decimal(15,0) NOT NULL DEFAULT 0,
  `allowances` decimal(15,0) NOT NULL DEFAULT 0,
  `deductions` decimal(15,0) NOT NULL DEFAULT 0,
  `total_salary` decimal(15,0) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `store_id` bigint(20) unsigned DEFAULT NULL,
  `actual_work_seconds` bigint(20) unsigned DEFAULT NULL,
  `pay_basis` varchar(12) DEFAULT NULL,
  `hourly_rate` decimal(15,0) DEFAULT NULL,
  `calculation_inputs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`calculation_inputs`)),
  `source_hash` varchar(64) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payrolls_payroll_period_id_employee_id_unique` (`payroll_period_id`,`employee_id`),
  KEY `payrolls_employee_id_foreign` (`employee_id`),
  KEY `payrolls_payroll_period_id_status_index` (`payroll_period_id`,`status`),
  KEY `payrolls_store_id_foreign` (`store_id`),
  CONSTRAINT `payrolls_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `payrolls_payroll_period_id_foreign` FOREIGN KEY (`payroll_period_id`) REFERENCES `payroll_periods` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payrolls_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payrolls` WRITE;
/*!40000 ALTER TABLE `payrolls` DISABLE KEYS */;
INSERT INTO `payrolls` VALUES (1,1,3,288000,0,0,0,288000,'draft','2026-12-09 14:45:23','2026-12-09 14:45:23',1,28800,'hourly',36000,'{\"version\":3,\"start_date\":\"2026-12-06\",\"end_date\":\"2026-12-08\",\"employee_id\":3,\"employee_code\":\"P5-DEMO-NV\",\"employee_name\":\"Ng\\u00f4 Minh Khoa (Demo)\",\"store_id\":1,\"store_name\":\"A Cho\\u00e9n B\\u1ebfn S\\u00f4ng\",\"position_id\":3,\"hire_date\":\"2026-10-26\",\"employment_active\":true,\"deleted_at\":null,\"basis\":\"hourly\",\"current_position_rate\":\"36000\",\"attendance\":[{\"id\":4,\"revision\":1,\"schedule_id\":6,\"work_date\":\"2026-12-08\",\"store_id\":1,\"shift_id\":4,\"scheduled_shift_id\":4,\"scheduled_employee_id\":3,\"schedule_status\":null,\"check_in_at\":\"2026-12-08T15:00:00+00:00\",\"check_out_at\":\"2026-12-08T23:00:00+00:00\",\"overtime_minutes\":0,\"seconds\":28800}],\"approved_leave\":[],\"issues\":[],\"seconds\":28800,\"schedules\":[{\"id\":6,\"version\":1,\"date\":\"2026-12-08\",\"status\":\"completed\",\"shift_id\":4,\"store_id\":1,\"starts_at\":\"2026-12-08T15:00:00+00:00\",\"ends_at\":\"2026-12-08T23:00:00+00:00\"}],\"period_ends_at\":\"2026-12-08T17:00:00+00:00\",\"unfinished_until\":\"2026-12-08T23:00:00+00:00\",\"compensation_history\":{\"employment\":{\"opening\":{\"id\":5,\"effective_at\":\"2026-12-04T17:00:00+00:00\",\"actor_id\":1,\"prior\":null,\"values\":{\"position_id\":3,\"pay_basis\":\"hourly\",\"hire_date\":\"2026-10-26\",\"active\":true,\"deleted_at\":null}},\"changes\":[],\"following\":null},\"historical_position_id\":3,\"position_rates\":{\"opening\":{\"id\":4,\"effective_at\":\"2026-12-04T17:00:00+00:00\",\"actor_id\":1,\"prior\":null,\"values\":{\"base_salary\":\"0\",\"hourly_rate\":\"36000\"}},\"changes\":[],\"following\":null},\"rate\":\"36000\",\"basis\":\"hourly\",\"hourly_basis_observed\":true,\"fixed_basis_observed\":false,\"conflicting\":false,\"basis_conflicting\":false,\"changed\":false,\"uniform\":true},\"compensation_change_seen\":false,\"zero_rate\":false,\"payroll_store_id\":1,\"payroll_store_name\":\"A Cho\\u00e9n B\\u1ebfn S\\u00f4ng\",\"period_rate\":\"36000\",\"submitted_period_rate\":null,\"manual_fixed_amount\":null,\"compensation_reason\":null,\"adjustment_reason\":null}','85bfb169bfe552dac3792076bce40b3e2b80df6508f88772b5ceef6342b19691');
/*!40000 ALTER TABLE `payrolls` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `positions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `base_salary` decimal(15,0) NOT NULL DEFAULT 0,
  `hourly_rate` decimal(15,0) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `positions_name_unique` (`name`),
  UNIQUE KEY `positions_code_unique` (`code`),
  KEY `positions_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `positions` WRITE;
/*!40000 ALTER TABLE `positions` DISABLE KEYS */;
INSERT INTO `positions` VALUES (1,'Quản lý cửa hàng','QL',12000000,0,NULL,1,NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21'),(2,'Nhân viên phục vụ','PV',0,32000,NULL,1,NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21'),(3,'Phục vụ · Demo Phase 5','P5-DEMO-HOUR',0,36000,NULL,1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23');
/*!40000 ALTER TABLE `positions` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Quản trị viên','admin',NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21'),(2,'Quản lý','manager',NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21'),(3,'Nhân viên','employee',NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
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
CREATE TABLE `shift_exchange_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `from_employee_id` bigint(20) unsigned NOT NULL,
  `to_employee_id` bigint(20) unsigned NOT NULL,
  `work_schedule_id` bigint(20) unsigned NOT NULL,
  `approved_by_id` bigint(20) unsigned DEFAULT NULL,
  `reason` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `store_id` bigint(20) unsigned DEFAULT NULL,
  `decided_at` datetime DEFAULT NULL,
  `schedule_history` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`schedule_history`)),
  `target_schedule_id` bigint(20) unsigned DEFAULT NULL,
  `consent_version` varchar(64) DEFAULT NULL,
  `responded_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shift_exchange_requests_to_employee_id_foreign` (`to_employee_id`),
  KEY `shift_exchange_requests_work_schedule_id_foreign` (`work_schedule_id`),
  KEY `shift_exchange_requests_approved_by_id_foreign` (`approved_by_id`),
  KEY `ser_status_idx` (`from_employee_id`,`to_employee_id`,`status`),
  KEY `shift_exchange_requests_store_id_status_index` (`store_id`,`status`),
  KEY `shift_exchange_requests_target_schedule_id_status_index` (`target_schedule_id`,`status`),
  CONSTRAINT `shift_exchange_requests_approved_by_id_foreign` FOREIGN KEY (`approved_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `shift_exchange_requests_from_employee_id_foreign` FOREIGN KEY (`from_employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `shift_exchange_requests_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`),
  CONSTRAINT `shift_exchange_requests_target_schedule_id_foreign` FOREIGN KEY (`target_schedule_id`) REFERENCES `work_schedules` (`id`),
  CONSTRAINT `shift_exchange_requests_to_employee_id_foreign` FOREIGN KEY (`to_employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `shift_exchange_requests_work_schedule_id_foreign` FOREIGN KEY (`work_schedule_id`) REFERENCES `work_schedules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `shift_exchange_requests` WRITE;
/*!40000 ALTER TABLE `shift_exchange_requests` DISABLE KEYS */;
INSERT INTO `shift_exchange_requests` VALUES (1,2,3,8,NULL,'Demo Phase 5 · Đổi ca với đồng nghiệp','pending',NULL,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL,'{\"before\":[{\"id\":8,\"employee_id\":2,\"shift_id\":3,\"store_id\":1,\"work_date\":\"2026-12-19\",\"shift_name\":\"Ca chi\\u1ec1u \\u00b7 Demo Phase 5\",\"start_time\":\"14:00:00\",\"end_time\":\"20:00:00\",\"status\":\"scheduled\",\"attendance_version\":0},{\"id\":9,\"employee_id\":3,\"shift_id\":4,\"store_id\":1,\"work_date\":\"2026-12-20\",\"shift_name\":\"Ca \\u0111\\u00eam \\u00b7 Demo Phase 5\",\"start_time\":\"22:00:00\",\"end_time\":\"06:00:00\",\"status\":\"scheduled\",\"attendance_version\":0}]}',9,'80f45c6fb46103a4bb860cfa95fd5c2011dd710aa044b6c4f811dbc3a2d35ae8',NULL);
/*!40000 ALTER TABLE `shift_exchange_requests` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shifts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint(20) unsigned NOT NULL,
  `position_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `break_minutes` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shifts_code_unique` (`code`),
  KEY `shifts_position_id_foreign` (`position_id`),
  KEY `shifts_store_id_is_active_index` (`store_id`,`is_active`),
  CONSTRAINT `shifts_position_id_foreign` FOREIGN KEY (`position_id`) REFERENCES `positions` (`id`),
  CONSTRAINT `shifts_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `shifts` WRITE;
/*!40000 ALTER TABLE `shifts` DISABLE KEYS */;
INSERT INTO `shifts` VALUES (1,1,NULL,'Ca chiều mẫu','DEMO-WF-CHIEU','14:00:00','20:00:00',30,1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(2,1,NULL,'Ca tối mẫu','DEMO-WF-TOI','22:00:00','06:30:00',30,1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(3,1,NULL,'Ca chiều · Demo Phase 5','P5-DEMO-PM','14:00:00','20:00:00',30,1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23'),(4,1,NULL,'Ca đêm · Demo Phase 5','P5-DEMO-NIGHT','22:00:00','06:00:00',30,1,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23');
/*!40000 ALTER TABLE `shifts` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stores` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `manager_name` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stores_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `stores` WRITE;
/*!40000 ALTER TABLE `stores` DISABLE KEYS */;
INSERT INTO `stores` VALUES (1,'A Choén Bến Sông','12 đường Bếp Tre, phường An Khánh, TP. Hồ Chí Minh','0900000101',NULL,NULL,1,NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21'),(2,'A Choén Vườn Mía','45 đường Vườn Mía, phường Hải Châu, Đà Nẵng','0900000102',NULL,NULL,1,NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21');
/*!40000 ALTER TABLE `stores` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` bigint(20) unsigned DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `session_version` bigint(20) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Nguyễn Minh An','admin@achoen.com',NULL,'$2y$12$S8s9B1cBb3YPckr54/caDu2mEHuvJwAUxLea2QiR0Tvl2RvDVXHlW',1,NULL,NULL,'2026-12-09 14:45:21','2026-12-09 14:45:21',0,1),(2,'Trần Thảo Linh','manager@achoen.com',NULL,'$2y$12$GIshLbyF6oo.78juKLImLuucMPd2L3qXFVrCp4jDZCfC6t7kfB6Le',2,NULL,NULL,'2026-12-09 14:45:22','2026-12-09 14:45:22',0,1),(3,'Lê Gia Hân','employee@achoen.com',NULL,'$2y$12$HvkuLjzEK7DP3.nWIOyLFugHYojDX1G4hLz4M/CcDfDwbUpFvD9dG',3,NULL,NULL,'2026-12-09 14:45:22','2026-12-09 14:45:22',0,1),(4,'Ngô Minh Khoa (Demo)','colleague@achoen.test',NULL,'$2y$12$xJxDLVs/FRBFQ89v5TNazOP4moulBaqrxcfQa3whqBxmVFNmB4dRq',3,NULL,NULL,'2026-12-09 14:45:23','2026-12-09 14:45:23',0,1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `work_schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `shift_id` bigint(20) unsigned NOT NULL,
  `store_id` bigint(20) unsigned NOT NULL,
  `work_date` date NOT NULL,
  `check_in_time` time DEFAULT NULL,
  `check_out_time` time DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'scheduled',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `attendance_version` bigint(20) unsigned NOT NULL DEFAULT 0,
  `cancelled_by_leave_request_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `work_schedules_employee_id_work_date_unique` (`employee_id`,`work_date`),
  KEY `work_schedules_shift_id_foreign` (`shift_id`),
  KEY `work_schedules_store_id_work_date_shift_id_index` (`store_id`,`work_date`,`shift_id`),
  KEY `work_schedules_cancelled_by_leave_request_id_foreign` (`cancelled_by_leave_request_id`),
  CONSTRAINT `work_schedules_cancelled_by_leave_request_id_foreign` FOREIGN KEY (`cancelled_by_leave_request_id`) REFERENCES `leave_requests` (`id`),
  CONSTRAINT `work_schedules_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `work_schedules_shift_id_foreign` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`),
  CONSTRAINT `work_schedules_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `work_schedules` WRITE;
/*!40000 ALTER TABLE `work_schedules` DISABLE KEYS */;
INSERT INTO `work_schedules` VALUES (1,2,1,1,'2026-12-05','14:00:00','20:00:00','completed','Dữ liệu demo Workforce','2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL),(2,2,2,1,'2026-12-07','22:08:00','06:25:00','completed','Dữ liệu demo Workforce','2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL),(3,2,1,1,'2026-12-09','14:00:00','20:00:00','completed','Dữ liệu demo Workforce','2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL),(4,2,1,1,'2026-12-11',NULL,NULL,'scheduled','Dữ liệu demo Workforce','2026-12-09 14:45:23','2026-12-09 14:45:23',0,NULL),(5,2,2,1,'2026-12-13',NULL,NULL,'scheduled','Dữ liệu demo Workforce','2026-12-09 14:45:23','2026-12-09 14:45:23',0,NULL),(6,3,4,1,'2026-12-08','22:00:00','06:00:00','completed','Dữ liệu demo Phase 5','2026-12-09 14:45:23','2026-12-09 14:45:23',1,NULL),(7,2,3,1,'2026-12-18',NULL,NULL,'scheduled','Dữ liệu demo Phase 5','2026-12-09 14:45:23','2026-12-09 14:45:23',0,NULL),(8,2,3,1,'2026-12-19',NULL,NULL,'scheduled','Dữ liệu demo Phase 5','2026-12-09 14:45:23','2026-12-09 14:45:23',0,NULL),(9,3,4,1,'2026-12-20',NULL,NULL,'scheduled','Dữ liệu demo Phase 5','2026-12-09 14:45:23','2026-12-09 14:45:23',0,NULL);
/*!40000 ALTER TABLE `work_schedules` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
