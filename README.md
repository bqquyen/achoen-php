# A Choén HRM

A Choén HRM là đồ án Lập trình Web PHP quản lý nhân sự cho chuỗi cửa hàng. Dữ liệu mẫu mô phỏng quy trình từ phân ca, chấm công và gửi yêu cầu đến xác nhận phiếu lương.

## Công nghệ và cấu trúc

Laravel 12 MVC, Blade, HTML/CSS/JavaScript, MariaDB 10.4 và Apache XAMPP. Ứng dụng dùng Composer để cài thư viện PHP và chạy trực tiếp với tài nguyên tĩnh.

| Thành phần | Vị trí |
| --- | --- |
| Routes, xác thực và controllers | `laravel-app/routes/web.php`, `laravel-app/app/Http/` |
| Models, kiểm quyền và nghiệp vụ | `laravel-app/app/{Models,Policies,Services}/` |
| Blade và tài nguyên | `laravel-app/resources/views/`, `laravel-app/public/assets/` |
| Migrations, seeders và SQL | `laravel-app/database/`, `database/achoen_php.sql` |

## Chức năng và quyền

- **Admin** quản lý nhân viên, cửa hàng, chức vụ, ca làm, lịch và chấm công. Có quyền duyệt yêu cầu, tính/chốt lương và xem báo cáo toàn hệ thống.
- **Manager** phân công, đối soát và xử lý yêu cầu theo cửa hàng được giao. Quản lý nhân viên thường trong cửa hàng, xem báo cáo vận hành và không truy cập dữ liệu lương.
- **Employee** xem lịch, chấm công, gửi yêu cầu nghỉ/đổi ca và xem phiếu lương cá nhân đã công bố. Mỗi vai trò có hồ sơ cá nhân, đổi mật khẩu và chọn giao diện sáng/tối/hệ thống.

## Cài đặt trên XAMPP

1. Cài XAMPP với PHP **8.2.12**, MariaDB **10.4.32** và Composer 2. Bật Apache, MySQL/MariaDB cổng **3306**, extension `pdo_mysql` và `mod_rewrite`. Cho phép Apache đọc `.htaccess` trong thư mục dự án.
2. Clone dưới thư mục `htdocs/php-study` để giữ đúng URL.

   ```bash
   git clone https://github.com/bqquyen/achoen-php.git
   cd achoen-php
   ```

3. Cài Composer bằng PHP của XAMPP, sau đó sao chép và cấu hình `.env`. Ví dụ Linux dùng `/opt/lampp/bin/php`. Trên Windows, dùng `C:\\xampp\\php\\php.exe` cho Composer và Artisan.

   ```bash
   /opt/lampp/bin/php /usr/bin/composer --working-dir=laravel-app install --no-dev
   cp laravel-app/.env.example laravel-app/.env
   /opt/lampp/bin/php laravel-app/artisan key:generate
   ```

   Điền `DB_USERNAME` và `DB_PASSWORD` cho MariaDB local, giữ `DB_DATABASE=achoen_php` và cổng `3306`. Cấp cho Apache quyền đọc `.env`, và quyền ghi `laravel-app/storage` cùng `laravel-app/bootstrap/cache`.

4. Tạo database trống `achoen_php` kiểu `utf8mb4`, rồi chọn **một** cách khởi tạo.

   - **phpMyAdmin:** chọn database `achoen_php`, mở **Import/Nhập**, chọn [achoen_php.sql](database/achoen_php.sql). File chứa schema và dữ liệu demo tổng hợp, chỉ dùng với database trống.
   - **Laravel:** chạy `/opt/lampp/bin/php laravel-app/artisan migrate --seed`. Seeder tạo dữ liệu demo theo ngày chạy.

5. Mở [http://localhost/php-study/achoen-php/](http://localhost/php-study/achoen-php/). Quy tắc Apache chỉ phục vụ route và asset được liệt kê. Truy cập trực tiếp `laravel-app/.env` hoặc `database/achoen_php.sql` dưới URL ứng dụng sẽ trả 403.

## Tài khoản demo local

| Vai trò | Email | Mật khẩu |
| --- | --- | --- |
| Admin | `admin@achoen.com` | `Admin123` |
| Manager | `manager@achoen.com` | `Manager123` |
| Employee | `employee@achoen.com` | `Employee123` |
| Employee nhận đổi ca | `colleague@achoen.test` | `Colleague123!` |

Có thể dùng yêu cầu **Demo Phase 5 · Nghỉ việc riêng** và **Demo Phase 5 · Đổi ca với đồng nghiệp** để thử duyệt. Admin mở kỳ **Demo Phase 5 · Lương theo giờ**, xác nhận bản nháp 288.000 ₫ và đăng nhập tài khoản đồng nghiệp để mở phiếu đã công bố. Nếu các ngày trong file SQL tĩnh đã qua, dùng phương án seeder cho cài đặt demo mới.

### Ảnh và giới hạn

[Đăng nhập](docs/screenshots/laravel-login-light.png) · [Dashboard tối](docs/screenshots/laravel-dashboard-dark.png) · [Nhân viên](docs/screenshots/core-hrm-employees.png) · [Lịch tuần](docs/screenshots/workforce-schedules-week.png) · [Chấm công](docs/screenshots/workforce-attendance-dark.png) · [Nghỉ phép](docs/screenshots/phase5-leave-review.png) · [Bảng lương](docs/screenshots/phase5-payroll.png) · [Phiếu lương mobile](docs/screenshots/phase5-payslip-mobile.png) · [Cài đặt giao diện](docs/screenshots/final-settings-dark.png)

Ứng dụng ghi nhận trạng thái thanh toán, in phiếu qua trình duyệt và thông báo kết quả ngay trong giao diện. Tích hợp ngân hàng, dữ liệu thuế và gửi email nằm ngoài phạm vi đồ án. Xem [tài liệu database](docs/DATABASE.md).
