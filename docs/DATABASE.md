# Cơ sở dữ liệu A Choén HRM

Đồ án dùng MariaDB, InnoDB và utf8mb4. Migrations trong `laravel-app/database/migrations` quản lý schema. `database/achoen_php.sql` chứa schema, migration ledger và dữ liệu tổng hợp cho cài đặt mới.

| Nhóm | Bảng |
| --- | --- |
| Tài khoản và tổ chức | `roles`, `users`, `employees`, `stores`, `positions` |
| Ca làm và yêu cầu | `shifts`, `work_schedules`, `attendances`, `leave_requests`, `shift_exchange_requests` |
| Tính lương | `payroll_periods`, `payrolls`, `payroll_details`, `payroll_attendance_allocations` |
| Nhật ký và hạ tầng | `audit_logs`, `notifications`, `migrations`, `sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |

Các bảng hạ tầng mặc định vẫn được migrations quản lý. Runtime local lưu session vào file, dùng database cache cho bộ đếm giới hạn truy cập, chạy queue đồng bộ và hiển thị phản hồi trong ứng dụng.

## Ràng buộc nghiệp vụ

- Mỗi nhân viên liên kết một tài khoản. Email, mã nhân viên và mã ca có chỉ mục duy nhất tương ứng.
- `work_schedules` giữ một lịch mỗi nhân viên mỗi ngày, kể cả khi lịch được hủy. Quy tắc chồng giờ xét cả đoạn ca qua đêm.
- `attendances.work_schedule_id` duy nhất cho mỗi lượt đã liên kết. Kết quả dùng giờ UTC và hiển thị theo giờ Việt Nam.
- Bảng lương duy nhất cho cặp kỳ lương và nhân viên. Khóa chính `payroll_attendance_allocations.attendance_id` giữ một lượt chấm công cho tối đa một phiếu. Việc xác nhận đồng thời kiểm tra và lưu bản chụp.
- Các hồ sơ nghiệp vụ liên kết qua khóa ngoại. Phạm vi quyền cửa hàng và chủ sở hữu được kiểm tra trong Laravel, cùng các khóa giao dịch khi duyệt hoặc đối soát.
