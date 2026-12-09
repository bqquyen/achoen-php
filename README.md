# A Choén HRM · Đồ án Web PHP

Giai đoạn 1 gồm lược đồ dữ liệu, PDO, đăng nhập, đăng xuất và kiểm tra ba vai trò. Sau khi đăng nhập, trang **Tài khoản** hiển thị tên, vai trò và nút đăng xuất. Quản trị viên có thêm liên kết kiểm tra quyền. Trang tổng quan và các nghiệp vụ sẽ được triển khai trong những giai đoạn tiếp theo.

## Cài đặt trên XAMPP

1. Chép thư mục dự án vào `htdocs/achoen-php`. Giữ tệp `.htaccess` khi sao chép.
2. Mở XAMPP Control Panel và bật **Apache** cùng **MySQL**. PHP cần extension `pdo_mysql`. Apache cần bật `mod_rewrite` và cho phép `AllowOverride All` trong thư mục dự án để áp dụng quy tắc truy cập trong `.htaccess`.
3. Mở `http://localhost/phpmyadmin`, chọn **Import/Nhập**, chọn `database/achoen_php.sql`, rồi thực hiện nhập. Tệp tạo và chọn cơ sở dữ liệu `achoen_php`. Nhập một lần trên cơ sở dữ liệu mới. Tài khoản dùng để nhập cần quyền tạo cơ sở dữ liệu và bảng.
4. Sao chép `config/database.example.php` thành `config/database.php`. Điền đúng host, cổng, tên và mật khẩu của tài khoản MariaDB cục bộ có quyền đọc và cập nhật trên `achoen_php` cho Giai đoạn 1. Tên cơ sở dữ liệu được cố định trong PHP. Nếu dùng cổng MySQL khác, sửa `port`.
5. Mở `http://localhost/achoen-php/` và đăng nhập. Kiểm tra `http://localhost/achoen-php/config/database.php` và `http://localhost/achoen-php/database/achoen_php.sql` trả 403 hoặc 404.

| Vai trò | Email mẫu | Mật khẩu mẫu |
| --- | --- | --- |
| Quản trị viên | `admin@achoen.com` | `Admin123` |
| Quản lý | `manager@achoen.com` | `Manager123` |
| Nhân viên | `employee@achoen.com` | `Employee123` |

Nếu đã nhập dữ liệu demo cũ, mở cơ sở dữ liệu `achoen_php` trong phpMyAdmin và nhập riêng tệp [update_demo_accounts.sql](database/update_demo_accounts.sql). Giữ nguyên cơ sở dữ liệu hiện có.

Kiểm tra phân quyền bằng cách đăng nhập với từng tài khoản và truy cập `http://localhost/achoen-php/index.php?page=admin-access`. Quản trị viên thấy trang xác nhận quyền. Quản lý và nhân viên nhận HTTP 403. Khi chưa đăng nhập, đường dẫn chuyển về trang đăng nhập.

Xem [kế hoạch chuyển đổi](docs/PHP_CONVERSION_PLAN.md) và [tài liệu hệ thống tham chiếu](docs/architecture.md).
