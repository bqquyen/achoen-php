# Kiểm chứng Chương III

## Phạm vi đối chiếu

| Nội dung | Nguồn trong repository |
| --- | --- |
| Tên bảng, tên cột, DDL, dữ liệu mẫu và lịch sử migration | `database/achoen_php.sql`, `laravel-app/database/migrations/` |
| Quan hệ Eloquent, kiểu ép và thuộc tính nghiệp vụ | `laravel-app/app/Models/` |
| Kiểm tra lịch, chấm công, duyệt yêu cầu và lịch sử lương | `SchedulingRules`, `AttendanceClock`, `AttendanceService`, `WorkforceRequests`, `PayrollInputs` và `CompensationHistory` trong `laravel-app/app/Services/` |
| Phân công, quy tắc kỳ lương, xác nhận lương và phân bổ | `WorkScheduleController`, `PayrollPeriodController` và `PayrollController` trong `laravel-app/app/Http/Controllers/` |
| Cấu hình triển khai và dữ liệu mẫu | `README.md`, `docs/DATABASE.md`, `laravel-app/.env.example`, `laravel-app/config/database.php`, `laravel-app/config/attendance.php` và `laravel-app/database/seeders/` |

## Kết quả triển khai và đối chiếu cấu trúc

Hai phương án được thực hiện trên hai cơ sở dữ liệu trống của một máy chủ MariaDB 10.4.32 tạm, tách biệt với cơ sở dữ liệu đang sử dụng. Một cơ sở dữ liệu nhập tệp SQL. Cơ sở dữ liệu còn lại chạy `migrate --seed` bằng PHP của XAMPP. Toàn bộ 26 migration đã chạy thành công và hai seeder nghiệp vụ hoàn tất.

| Hạng mục | Nhập SQL | Migration và Seeder |
| --- | ---: | ---: |
| Bảng | 24 | 24 |
| Cột | 222 | 222 |
| Bảng nghiệp vụ | 16 | 16 |
| Cột nghiệp vụ | 180 | 180 |
| Bảng hạ tầng | 8 | 8 |
| Cột hạ tầng | 42 | 42 |
| Khóa ngoại | 30 | 30 |
| Khóa chính | 24 | 24 |
| Chỉ mục UNIQUE ngoài PK | 12 | 12 |
| CHECK | 5 | 5 |
| Cột AUTO_INCREMENT | 18 | 18 |

DDL xuất từ hai cơ sở dữ liệu trùng nhau sau khi bỏ dòng thông tin tên schema. DDL của tệp nguồn cũng khớp theo từng bảng về tập cột, kiểu dữ liệu và thuộc tính kiểu, NULL, DEFAULT, khóa chính, khóa ngoại, UNIQUE, chỉ mục thường, CHECK, AUTO_INCREMENT và tùy chọn bảng.

- Hai UNIQUE ghép hiện hành là `work_schedules(employee_id, work_date)` và `payrolls(payroll_period_id, employee_id)`. Toàn bộ PK là khóa đơn.
- Ba FK nguồn có tính duy nhất là `employees.user_id`, `attendances.work_schedule_id` và `payroll_attendance_allocations.attendance_id`. FK chấm công đến lịch cho phép NULL. Năm FK có `ON DELETE SET NULL`, mười FK có `ON DELETE CASCADE`, mười lăm FK dùng hành vi mặc định khi xóa. DDL không khai báo `ON UPDATE` cho FK.
- `sessions.user_id` có chỉ mục thường. `audit_logs.table_name` và `record_id` liên kết đối tượng theo quy ước ứng dụng. Các cột này không tạo FK vật lý. `notifications.user_id` có FK thật đến `users.id`, song chưa xác định được luồng ghi thông báo đang hoạt động từ mã nghiệp vụ hiện tại.
- Bảng phân bổ chấm công được ghi qua Query Builder trong `PayrollController`. Bảng thông báo có migration và DDL riêng. Hai bảng này được tính trong thiết kế nghiệp vụ cùng 14 bảng có lớp Eloquent.

## Nội dung đã chỉnh và kiểm tra

- Giữ bố cục 3.1–3.6, trình bày riêng 16 thực thể, 30 quan hệ và đầy đủ lược đồ của 24 bảng.
- Bổ sung **Bảng 3.5** theo yêu cầu. Số bảng liên tục từ 3.1 đến 3.28, trong đó 3.5–3.28 là 24 bảng từ điển. Sáu vị trí ảnh và caption được đánh số liên tục từ 3.1 đến 3.6.
- Ghi rõ phạm vi của các nhận xét 1NF, 2NF, 3NF và lý do lưu các bản chụp. Tách các quy tắc PHP khỏi ràng buộc MariaDB.
- Hướng dẫn ảnh dùng chung danh sách thực thể, FK và bội số từ phần thiết kế khái niệm. ERD tổng thể hiện đủ 30 FK. Các ERD nhóm hiện những FK có cả hai đầu nằm trong phạm vi của hình.
- Không chỉnh sửa mã nguồn, migration, cơ sở dữ liệu triển khai hoặc tài liệu gốc. Ba tệp Markdown được tạo riêng theo yêu cầu. Chưa tạo hoặc chèn ảnh.

## Điểm chưa thể xác minh

Bản Chương III cũ và báo cáo Nhóm 1 không có trong tệp đính kèm đã cung cấp hoặc trong repository. Do đó, lỗi thiếu Bảng 3.5 được ghi nhận theo yêu cầu của người dùng, còn việc rà từng lỗi của bản cũ và tham khảo cách dàn trang của Nhóm 1 chưa thực hiện được. Nội dung mới được kiểm chứng độc lập bằng mã nguồn và kết quả triển khai thử. Phiên bản của cơ sở dữ liệu đang được sử dụng bên ngoài môi trường thử nghiệm chưa được đo.
