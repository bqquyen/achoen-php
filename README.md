# A Choén HRM · Laravel và Blade

Bản đồ án chạy tại **http://localhost/php-study/achoen-php/**. Laravel 12 render Blade với CSS và JavaScript tĩnh. Phần hiện tại gồm đăng nhập/đăng xuất, kiểm tra phiên và trạng thái tài khoản, Dashboard theo vai trò, thanh bên responsive, thanh trên, tìm trang và hai chế độ màu. Phase 3 đã mở Nhân viên, Cửa hàng, Chức vụ và Hồ sơ cá nhân. Phase 4 đã mở Ca làm, Lịch làm việc và Chấm công. Phase 5 đã mở Nghỉ phép, Đổi ca, Bảng lương và Báo cáo. Các mục nghiệp vụ tiếp theo trên thanh bên sẽ mở theo phase đã duyệt.

## Chạy trên XAMPP

1. Bật Apache và MariaDB của XAMPP. Đặt workspace dưới đường dẫn web `/php-study/achoen-php/`, ví dụ qua thư mục hoặc liên kết `htdocs/php-study` đã cấu hình. Bật `mod_rewrite` và cho phép Apache đọc `.htaccess`. File này chỉ cho truy cập điểm vào, các route hiện hành và tài nguyên tĩnh được liệt kê.
2. Trong `laravel-app`, cài dependencies từ lockfile bằng Composer chạy với PHP 8.2.12 của XAMPP. Trên máy Linux hiện tại, dùng `/opt/lampp/bin/php /usr/bin/composer --working-dir=laravel-app install --no-dev` từ thư mục dự án. Máy mở ứng dụng cần thư mục `vendor/` đã được cài và các tài nguyên tĩnh trong `laravel-app/public/assets`.
3. Tạo `laravel-app/.env` từ `laravel-app/.env.example`, đặt thông tin MariaDB cục bộ cho database `achoen_php` tại cổng 3306. Tạo khóa bằng `/opt/lampp/bin/php laravel-app/artisan key:generate`. Cấp quyền đọc `.env` và quyền ghi `laravel-app/storage`, `laravel-app/bootstrap/cache` cho tài khoản worker Apache. Kiểm tra tài khoản worker thực tế, vì cấu hình có thể dùng `nobody` hoặc một tên khác.
4. Nếu schema đã chuyển, dùng `/opt/lampp/bin/php laravel-app/artisan migrate:status` để kiểm tra. Với bộ dữ liệu Phase 1, làm theo phần chuyển schema bên dưới. Mở URL trên và xác nhận các URL `/laravel-app/.env`, `/backend/routes/api.php`, `/config/database.php` dưới URL ứng dụng trả 403.

| Vai trò | Email demo local | Mật khẩu |
| --- | --- | --- |
| Quản trị viên | `admin@achoen.com` | `Admin123` |
| Quản lý | `manager@achoen.com` | `Manager123` |
| Nhân viên | `employee@achoen.com` | `Employee123` |

## Chuyển schema Phase 1

1. Sao lưu database `achoen_php` trước khi đổi schema. Với cài đặt mới chỉ cần dữ liệu mẫu, [SQL Phase 1](database/achoen_php.sql) có thể tạo nguồn mẫu để chạy quy trình dưới đây. Chỉ nhập file này vào database mới trống.
2. Tạo schema staging MariaDB cục bộ `achoen_php_laravel_check` với utf8mb4. Dùng `DB_DATABASE=achoen_php_laravel_check /opt/lampp/bin/php laravel-app/artisan migrate`, rồi chạy [import_phase1.sql](laravel-app/database/upgrade/import_phase1.sql) trên schema staging. Script đọc dữ liệu từ `achoen_php` và giữ các ID khi đổi cấu trúc cột.
3. Nếu dùng ba tài khoản mẫu, chạy `DB_DATABASE=achoen_php_laravel_check /opt/lampp/bin/php laravel-app/database/upgrade/demo_accounts.php`. Script này chỉ dành cho local và tạo hash bằng Laravel.
4. Đặt bản sao lưu không rỗng trong `.local-backups/achoen_php-before-laravel-*.sql`. Chạy `/opt/lampp/bin/php laravel-app/database/upgrade/switch.php` để đối chiếu bảng và số dòng. Thêm `--apply` sau khi đã kiểm tra staging và đã dừng ghi dữ liệu Phase 1. Lệnh chuyển các bảng Laravel sang `achoen_php` và giữ bảng cũ dưới tiền tố `phase1_`.
5. Đăng nhập đủ ba vai trò. Giữ bản sao lưu cho đến khi nghiệm thu. Quay lui bằng checkpoint Git `3561584` và khôi phục dữ liệu từ backup sau khi bảo toàn các thay đổi mới nếu có.

Mã Laravel và Next.js tham chiếu nằm ở `backend/` và `frontend/`. Tài liệu quyết định kiến trúc ở [kế hoạch chuyển đổi](docs/PHP_CONVERSION_PLAN.md).

Ảnh chụp từ XAMPP: [Đăng nhập](docs/screenshots/laravel-login-light.png), [Dashboard sáng](docs/screenshots/laravel-dashboard-light.png), [Dashboard tối](docs/screenshots/laravel-dashboard-dark.png), [Dashboard mobile](docs/screenshots/laravel-dashboard-mobile-dark.png).

## Phase 3 · Core HRM

- Admin thêm/sửa/xóa nhân viên, cửa hàng và chức vụ. Vai trò đăng nhập được chọn khi tạo tài khoản nhân viên, theo luồng QLDA tham chiếu.
- Manager quản lý nhân viên thường trong cửa hàng của mình, xem cửa hàng được phân công và chức vụ. Thông tin đơn giá lương chỉ dành cho Admin.
- Employee xem và cập nhật hồ sơ của mình, đổi mật khẩu và xem chi tiết nhân viên của chính mình.
- Ảnh từ XAMPP: [Nhân viên](docs/screenshots/core-hrm-employees.png), [Hộp thoại thêm nhân viên](docs/screenshots/core-hrm-employee-modal.png), [Nhân viên mobile](docs/screenshots/core-hrm-employees-mobile.png), [Cửa hàng](docs/screenshots/core-hrm-stores.png), [Chức vụ chế độ tối](docs/screenshots/core-hrm-positions-dark.png), [Hồ sơ](docs/screenshots/core-hrm-profile-dark.png).

## Phase 4 · Workforce Management

- **Ca làm:** tìm kiếm, lọc theo cửa hàng và trạng thái, phân trang, CRUD, kích hoạt và vô hiệu hóa. Ca kết thúc trước giờ bắt đầu được hiển thị qua ngày hôm sau.
- **Lịch làm việc:** xem theo tháng, tuần hoặc ngày. Admin phân công toàn hệ thống, Manager trong cửa hàng của mình và Employee xem lịch cá nhân. Hủy lịch giữ bản ghi để bảo toàn lịch sử. Scheduler kiểm tra phân công cùng ngày, ca chồng chéo qua đêm và nghỉ phép đã duyệt.
- **Chấm công:** Employee chấm công theo giờ máy chủ và xem lịch sử cá nhân. Admin/Manager xem và điều chỉnh chấm công trong phạm vi quyền, có lý do và nhật ký. Thời gian hiển thị theo giờ Việt Nam, gồm thời lượng thực tế và cờ đi muộn/về sớm.
- Nếu muốn thêm dữ liệu Workforce cho tài khoản demo local, chạy `/opt/lampp/bin/php laravel-app/artisan db:seed --class=WorkforceDemoSeeder`. Seeder bỏ qua những ngày đã có lịch.
- Ảnh trên XAMPP: [Ca làm](docs/screenshots/workforce-shifts.png), [Lịch tháng](docs/screenshots/workforce-schedules-month.png), [Lịch tuần](docs/screenshots/workforce-schedules-week.png), [Phân công](docs/screenshots/workforce-schedule-assignment.png), [Chấm công tối](docs/screenshots/workforce-attendance-dark.png), [Chi tiết chấm công](docs/screenshots/workforce-attendance-review.png), [Chấm công cá nhân mobile](docs/screenshots/workforce-personal-mobile.png), [Biểu đồ Dashboard](docs/screenshots/workforce-dashboard-chart.png).

## Phase 5 · Requests & Payroll

- **Nghỉ phép và đổi ca:** gửi, lọc và theo dõi yêu cầu. Người nhận xác nhận đổi ca trước khi quản lý duyệt. Hệ thống kiểm tra lại lịch khi duyệt và lưu lịch trước/sau cùng lý do xử lý.
- **Lương:** Admin tạo kỳ, tính hoặc tính lại bản nháp, xác nhận, ghi nhận thanh toán, đóng và khóa kỳ. Bản tính theo giờ dựa trên giây chấm công hợp lệ và làm tròn VND một lần. Hỗ trợ lương tháng hoặc mức cố định đã xác minh. Kiểm tra bản chụp nguồn trước khi xác nhận và phân bổ mỗi lượt chấm công tối đa một lần. Employee xem và in phiếu đã công bố của mình. Manager xem báo cáo vận hành trong phạm vi cửa hàng, với số liệu lương giới hạn cho Admin.
- **Thông báo và nhật ký:** phản hồi ngay sau thao tác và có lịch sử quyết định, tính lương và chuyển trạng thái. Bản tham chiếu hỗ trợ in phiếu lương, không có luồng xuất CSV hoặc hộp thư thông báo riêng để chuyển.

### Demo trên XAMPP

Dữ liệu demo của máy hiện tại đã được chuẩn bị. Trên bản cài local mới, có thể chạy `/opt/lampp/bin/php laravel-app/artisan db:seed --class=RequestsPayrollDemoSeeder`. Seeder chỉ thêm bản ghi mẫu và bỏ qua ngày đã có lịch.

1. Mở Nghỉ phép bằng tài khoản Employee để xem yêu cầu **Demo Phase 5 · Nghỉ việc riêng**. Mở bằng Manager và duyệt để thấy ca liên quan chuyển sang đã hủy.
2. Mở Đổi ca bằng tài khoản demo đồng nghiệp `colleague@achoen.test` / `Colleague123!` và đồng ý yêu cầu mẫu. Sau đó dùng Manager duyệt, đối chiếu hai ca trước và sau trên lịch.
3. Admin mở kỳ **Demo Phase 5 · Lương theo giờ** cho **Ngô Minh Khoa (Demo)**. Ca đêm mẫu có 8 giờ hợp lệ, đơn giá 36.000 ₫/giờ, cho bản nháp **288.000 ₫** khi phụ cấp và khấu trừ đều bằng 0. Xác nhận, ghi nhận thanh toán, đóng rồi khóa kỳ để hoàn tất. Tài khoản đồng nghiệp có thể mở và in phiếu sau khi được xác nhận.

Ảnh XAMPP: [Nghỉ phép](docs/screenshots/phase5-leave.png), [Duyệt nghỉ](docs/screenshots/phase5-leave-review.png), [Đổi ca](docs/screenshots/phase5-exchange.png), [Bảng lương](docs/screenshots/phase5-payroll.png), [Chi tiết lương](docs/screenshots/phase5-payroll-detail.png), [Phiếu lương mobile](docs/screenshots/phase5-payslip-mobile.png), [Báo cáo tối](docs/screenshots/phase5-reports-dark.png).
