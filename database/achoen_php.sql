-- A Choén HRM | Dữ liệu giả lập cho đồ án Web PHP.
CREATE DATABASE IF NOT EXISTS achoen_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE achoen_php;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET time_zone = '+00:00';

CREATE TABLE roles (
    id TINYINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    role_id TINYINT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE stores (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    address VARCHAR(255) NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

CREATE TABLE positions (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL UNIQUE,
    monthly_salary DECIMAL(15,0) UNSIGNED NOT NULL DEFAULT 0,
    hourly_rate DECIMAL(15,0) UNSIGNED NOT NULL DEFAULT 0,
    is_active BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

CREATE TABLE employees (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    store_id INT UNSIGNED NOT NULL,
    position_id INT UNSIGNED NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    phone VARCHAR(20),
    address VARCHAR(255),
    hire_date DATE NOT NULL,
    pay_basis ENUM('hourly', 'monthly') NOT NULL DEFAULT 'hourly',
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (store_id) REFERENCES stores(id),
    FOREIGN KEY (position_id) REFERENCES positions(id)
) ENGINE=InnoDB;

CREATE TABLE shifts (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    store_id INT UNSIGNED NOT NULL,
    position_id INT UNSIGNED,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    break_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (store_id) REFERENCES stores(id),
    FOREIGN KEY (position_id) REFERENCES positions(id),
    CHECK (start_time <> end_time)
) ENGINE=InnoDB;

CREATE TABLE leave_requests (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    employee_id INT UNSIGNED NOT NULL,
    store_id INT UNSIGNED NOT NULL,
    leave_type ENUM('annual', 'sick', 'personal', 'unpaid', 'other') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason VARCHAR(500) NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
    decided_by INT UNSIGNED,
    decided_at DATETIME,
    decision_note VARCHAR(500),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    FOREIGN KEY (store_id) REFERENCES stores(id),
    FOREIGN KEY (decided_by) REFERENCES users(id),
    INDEX (employee_id, start_date, end_date),
    CHECK (end_date >= start_date)
) ENGINE=InnoDB;

CREATE TABLE work_schedules (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    employee_id INT UNSIGNED NOT NULL,
    shift_id INT UNSIGNED NOT NULL,
    store_id INT UNSIGNED NOT NULL,
    work_date DATE NOT NULL,
    planned_start_at DATETIME NOT NULL,
    planned_end_at DATETIME NOT NULL,
    break_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('scheduled', 'cancelled') NOT NULL DEFAULT 'scheduled',
    leave_request_id INT UNSIGNED,
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    FOREIGN KEY (shift_id) REFERENCES shifts(id),
    FOREIGN KEY (store_id) REFERENCES stores(id),
    FOREIGN KEY (leave_request_id) REFERENCES leave_requests(id),
    UNIQUE (employee_id, work_date),
    INDEX (store_id, work_date),
    CHECK (planned_end_at > planned_start_at)
) ENGINE=InnoDB;

CREATE TABLE attendances (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    work_schedule_id INT UNSIGNED NOT NULL UNIQUE,
    check_in_at DATETIME NOT NULL,
    check_out_at DATETIME,
    corrected_by INT UNSIGNED,
    corrected_at DATETIME,
    correction_reason VARCHAR(500),
    FOREIGN KEY (work_schedule_id) REFERENCES work_schedules(id),
    FOREIGN KEY (corrected_by) REFERENCES users(id),
    INDEX (check_in_at, check_out_at),
    CHECK (check_out_at IS NULL OR check_out_at >= check_in_at)
) ENGINE=InnoDB;

CREATE TABLE shift_exchange_requests (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    store_id INT UNSIGNED NOT NULL,
    from_employee_id INT UNSIGNED NOT NULL,
    to_employee_id INT UNSIGNED NOT NULL,
    from_schedule_id INT UNSIGNED NOT NULL,
    to_schedule_id INT UNSIGNED NOT NULL,
    submitted_assignments TEXT NOT NULL,
    reason VARCHAR(500) NOT NULL,
    status ENUM('pending', 'accepted', 'declined', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
    responded_at DATETIME,
    decided_by INT UNSIGNED,
    decided_at DATETIME,
    decision_note VARCHAR(500),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (store_id) REFERENCES stores(id),
    FOREIGN KEY (from_employee_id) REFERENCES employees(id),
    FOREIGN KEY (to_employee_id) REFERENCES employees(id),
    FOREIGN KEY (from_schedule_id) REFERENCES work_schedules(id),
    FOREIGN KEY (to_schedule_id) REFERENCES work_schedules(id),
    FOREIGN KEY (decided_by) REFERENCES users(id),
    CHECK (from_employee_id <> to_employee_id),
    CHECK (from_schedule_id <> to_schedule_id)
) ENGINE=InnoDB;

CREATE TABLE payroll_periods (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    month_start DATE NOT NULL UNIQUE,
    CHECK (DAYOFMONTH(month_start) = 1)
) ENGINE=InnoDB;

CREATE TABLE payrolls (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    payroll_period_id INT UNSIGNED NOT NULL,
    employee_id INT UNSIGNED NOT NULL,
    store_id INT UNSIGNED NOT NULL,
    pay_basis ENUM('hourly', 'monthly') NOT NULL,
    agreed_rate DECIMAL(15,0) UNSIGNED NOT NULL,
    eligible_seconds INT UNSIGNED NOT NULL DEFAULT 0,
    attendance_snapshot TEXT,
    base_pay DECIMAL(15,0) UNSIGNED NOT NULL,
    allowances DECIMAL(15,0) UNSIGNED NOT NULL DEFAULT 0,
    deductions DECIMAL(15,0) UNSIGNED NOT NULL DEFAULT 0,
    total_pay DECIMAL(15,0) UNSIGNED NOT NULL,
    note VARCHAR(500),
    status ENUM('draft', 'confirmed', 'paid') NOT NULL DEFAULT 'draft',
    confirmed_at DATETIME,
    paid_at DATETIME,
    FOREIGN KEY (payroll_period_id) REFERENCES payroll_periods(id),
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    FOREIGN KEY (store_id) REFERENCES stores(id),
    UNIQUE (payroll_period_id, employee_id),
    CHECK (total_pay = base_pay + allowances - deductions)
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    action VARCHAR(40) NOT NULL,
    record_type VARCHAR(40) NOT NULL,
    record_id INT UNSIGNED NOT NULL,
    note TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Mỗi tài khoản demo dùng một hash tạo bằng password_hash().
START TRANSACTION;
INSERT INTO roles (id, code, name) VALUES
    (1, 'admin', 'Quản trị viên'), (2, 'manager', 'Quản lý'), (3, 'employee', 'Nhân viên');
INSERT INTO users (id, role_id, name, email, password_hash) VALUES
    (1, 1, 'Nguyễn Minh An', 'admin@achoen.com', '$2y$10$0PLH4IZ.QiWJlc31PoR1JOxYhUqUKe3uBBtwMq2/SE.eUSg50jXuy'),
    (2, 2, 'Trần Thảo Linh', 'manager@achoen.com', '$2y$10$x9B6gaqVl1AWMgFKshNtJ..3N3lYT28RU5a0y.ucpQo7FLMq7LR7y'),
    (3, 3, 'Lê Gia Hân', 'employee@achoen.com', '$2y$10$VIGb21gQ7q3CEYmrhJlVduiA2YMnJzTxrwYPIrNL48iiJPgyavqdG');
INSERT INTO stores (id, name, address) VALUES
    (1, 'A Choén Bến Sông', '12 đường Bếp Tre, phường An Khánh, TP. Hồ Chí Minh'),
    (2, 'A Choén Vườn Mía', '45 đường Vườn Mía, phường Hải Châu, Đà Nẵng');
INSERT INTO positions (id, code, name, monthly_salary, hourly_rate) VALUES
    (1, 'QL', 'Quản lý cửa hàng', 12000000, 0),
    (2, 'PV', 'Nhân viên phục vụ', 0, 32000),
    (3, 'TN', 'Thu ngân', 0, 36000);
INSERT INTO employees (id, user_id, store_id, position_id, code, hire_date, pay_basis) VALUES
    (1, 2, 1, 1, 'NV001', '2025-08-12', 'monthly'),
    (2, 3, 1, 2, 'NV002', '2025-09-03', 'hourly');
INSERT INTO shifts (id, store_id, code, name, start_time, end_time, break_minutes) VALUES
    (1, 1, 'BS-CHIEU', 'Ca chiều', '14:00:00', '20:00:00', 30),
    (2, 1, 'BS-TOI', 'Ca tối', '18:00:00', '00:30:00', 30);
INSERT INTO leave_requests (id, employee_id, store_id, leave_type, start_date, end_date, reason, status, decided_by, decided_at) VALUES
    (1, 2, 1, 'personal', '2026-11-19', '2026-11-19', 'Giải quyết việc gia đình', 'approved', 2, '2026-11-17 03:00:00');
INSERT INTO work_schedules (id, employee_id, shift_id, store_id, work_date, planned_start_at, planned_end_at, break_minutes) VALUES
    (1, 2, 1, 1, '2026-11-15', '2026-11-15 07:00:00', '2026-11-15 13:00:00', 30);
INSERT INTO attendances (id, work_schedule_id, check_in_at, check_out_at) VALUES
    (1, 1, '2026-11-15 07:00:00', '2026-11-15 13:00:00');
INSERT INTO payroll_periods (id, month_start) VALUES (1, '2026-11-01');
INSERT INTO payrolls (payroll_period_id, employee_id, store_id, pay_basis, agreed_rate, eligible_seconds,
    attendance_snapshot, base_pay, total_pay, note, status, confirmed_at) VALUES
    (1, 2, 1, 'hourly', 32000, 21600, 'Chấm công #1: 21600 giây', 192000, 192000,
     'Phiếu lương mẫu tháng 11', 'confirmed', '2026-12-01 03:00:00');
-- Lịch tương lai tính theo ngày Việt Nam để có dữ liệu minh họa sau khi nhập.
SET @first_demo_day = DATE_ADD(DATE(UTC_TIMESTAMP() + INTERVAL 7 HOUR), INTERVAL 7 DAY);
SET @second_demo_day = DATE_ADD(@first_demo_day, INTERVAL 1 DAY);
INSERT INTO work_schedules (id, employee_id, shift_id, store_id, work_date, planned_start_at, planned_end_at, break_minutes) VALUES
    (2, 2, 2, 1, @first_demo_day, TIMESTAMP(@first_demo_day, '11:00:00'), TIMESTAMP(@first_demo_day, '17:30:00'), 30),
    (3, 1, 1, 1, @second_demo_day, TIMESTAMP(@second_demo_day, '07:00:00'), TIMESTAMP(@second_demo_day, '13:00:00'), 30);
INSERT INTO shift_exchange_requests (store_id, from_employee_id, to_employee_id, from_schedule_id, to_schedule_id,
    submitted_assignments, reason) VALUES
    (1, 2, 1, 2, 3, JSON_OBJECT('from', JSON_OBJECT('shift_id', 2, 'work_date', @first_demo_day),
                               'to', JSON_OBJECT('shift_id', 1, 'work_date', @second_demo_day)),
     'Xin đổi ca để tham dự buổi học');
COMMIT;
