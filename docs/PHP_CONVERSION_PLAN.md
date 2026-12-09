# Kế hoạch chuyển A Choén HRM sang Laravel MVC và Blade

**Trạng thái — đã triển khai đến Phase 5 Requests & Payroll trên XAMPP cục bộ (10/12/2026).** Bước cầu nối đã chuyển dữ liệu Phase 1 sang schema Laravel, giữ backup và các bảng cũ. Đã mở Nhân viên, Cửa hàng, Chức vụ và Hồ sơ cá nhân. Ca làm, Lịch làm việc và Chấm công đã được chuyển sang Blade. Nghỉ phép, Đổi ca, Bảng lương và Báo cáo đã mở. Phase 6 Final Review chờ duyệt. Mọi tham chiếu mã nguồn trong tài liệu thuộc bản sao `achoen-php`.

## 1. Kiến trúc và tương thích XAMPP

- Dùng **Laravel 12.x** cho MVC, Eloquent hoặc Query Builder, Blade, HTML, CSS và JavaScript thuần. Controller nhận yêu cầu web, Form Request kiểm tra dữ liệu, Policy kiểm tra quyền, Model đọc hoặc ghi dữ liệu, Blade render HTML. Chỉ giữ service riêng khi luồng có nghiệp vụ dùng chung hoặc giao dịch nhiều bảng.
- XAMPP hiện có **PHP 8.2.12** và **MariaDB 10.4.32** theo các binary đã kiểm tra. Ứng dụng dùng Apache XAMPP, PDO MySQL và MariaDB tại `127.0.0.1:3306`. Laravel 12 yêu cầu PHP từ 8.2 và hỗ trợ MariaDB từ 10.3. Đây là mức tương thích của framework. Migration, truy vấn thực tế và module PHP của Apache cần kiểm tra ở bước triển khai. [Yêu cầu máy chủ Laravel 12](https://laravel.com/docs/12.x/deployment#server-requirements), [cơ sở dữ liệu được hỗ trợ](https://laravel.com/docs/12.x/database#introduction).
- [Composer manifest](../backend/composer.json) của bản tham chiếu yêu cầu PHP `^8.3`, Laravel `^13.17` và PHPUnit `^12.5.12`. [Lockfile](../backend/composer.lock) đang khóa Laravel `13.44.1`, Sanctum `4.5.0`, Tinker `3.2.0`, PHPUnit `12.5.45` và Pint `1.32.3`. Chạy `check-platform-reqs --lock` bằng PHP của XAMPP đã xác nhận Laravel 13 chặn PHP 8.2.12. PHPUnit 12, Pint đang khóa và PAO đang khóa cũng yêu cầu PHP 8.3. Sanctum và Tinker trong lockfile chấp nhận PHP 8.2 ở điều kiện riêng của gói, nhưng không cần cho phạm vi web đề xuất. [Phiên bản Laravel được hỗ trợ](https://laravel.com/docs/12.x/releases#support-policy), [tương thích PHPUnit](https://phpunit.de/supported-versions.html).
- Khi được duyệt, dựng bằng skeleton Laravel 12 và tạo lockfile mới riêng, giải dependencies với Composer platform `php=8.2.12`. Chạy Composer bằng PHP XAMPP, kiểm tra cả bộ runtime và dev bằng `composer check-platform-reqs` và `composer audit`. Dùng PHPUnit 11.5 cho các bài kiểm thử được chuyển sang. Giữ các package thực sự cần thiết. Kiểm tra `pdo_mysql` và các extension Laravel yêu cầu ở CLI lẫn Apache, rồi chạy thử migrations và HTTP request trên XAMPP trước khi chuyển module. Tránh bỏ qua platform requirements.
- Composer dùng khi cài đặt hoặc cập nhật thư viện PHP. Gói chạy trên XAMPP có `vendor/` và các tài nguyên tĩnh đã chuẩn bị. Ưu tiên CSS/JS tĩnh đặt trong `public/assets` để bước đầu có thể bỏ cả build frontend. Nếu về sau chọn công cụ build CSS, đóng gói đầu ra trước khi chạy. Apache phục vụ tài nguyên cục bộ, không cần Node.js, React, Next.js hay dev server.

### Cấu trúc đề xuất

Đặt ứng dụng mới trong `achoen-php/laravel-app/`. Giữ `backend/`, `frontend/` và bản PHP thuần Phase 1 để đối chiếu trong lúc chuyển. Trong ứng dụng mới, dùng `routes/web.php`, `app/Http/{Controllers,Requests,Middleware}`, `app/{Models,Policies,Services}`, `resources/views/{layouts,components,auth,...}`, `database/{migrations,seeders}` và `public/assets/`.

Trên XAMPP, cấu hình VirtualHost cục bộ với DocumentRoot là `laravel-app/public`, hoặc dùng Apache Alias nếu cần giữ URL `http://localhost/achoen-php/`. App root và mã tham chiếu nằm ngoài cây được Apache phục vụ trực tiếp. Bật rewrite cho thư mục public, dùng URL sinh từ named routes và kiểm tra `.env`, `vendor`, `storage` và mã tham chiếu không truy cập được qua HTTP. Chỉ chuyển URL demo sang Laravel sau khi qua kiểm tra chấp nhận.

## 2. Phần Laravel có thể tái sử dụng

| Thành phần trong bản sao | Đề xuất và điều kiện |
| --- | --- |
| [Models](../backend/app/Models/) | Tái sử dụng cao cho quan hệ, casts, soft delete và truy vấn của `User`, `Role`, `Employee`, `Store`, `Position`, `Shift`, `WorkSchedule` và các bản ghi nghiệp vụ. Các model phụ thuộc tên cột và schema của bản Laravel. Kiểm tra diff Laravel 13 → 12 và schema trước khi chuyển. |
| [Controllers API](../backend/app/Http/Controllers/Api/V1/) và [Form Requests](../backend/app/Http/Requests/) | Giữ validation, điều kiện lọc/phân trang, transaction và các lệnh `Gate::authorize`. Viết controller web mỏng trả view hoặc redirect kèm thông báo. AJAX chỉ dùng nếu một tương tác cụ thể cần. Chuyển xử lý lỗi và tên trường theo form Blade. `BaseController`, JSON Resources và lớp bọc response API chủ yếu là tham chiếu. |
| [Policies](../backend/app/Policies/) | Tái sử dụng cao đối với quyền Admin, Manager theo cửa hàng và Employee theo chủ sở hữu. Kiểm tra riêng phạm vi query danh sách, chi tiết, thao tác ghi và báo cáo. Nút ẩn theo `@can` hỗ trợ giao diện, còn Laravel vẫn kiểm quyền tại máy chủ. |
| [SchedulingRules, AttendanceClock và AttendanceService](../backend/app/Services/) | Giữ phép tính ca qua đêm, kiểm tra trùng lịch, snapshot cần thiết và giờ chấm công từ máy chủ. Chuyển cùng các tests nghiệp vụ phù hợp. |
| [WorkforceRequests](../backend/app/Services/WorkforceRequests.php) | Giữ chuyển trạng thái nghỉ phép/đổi ca, xác nhận của đồng nghiệp, phê duyệt theo cửa hàng và cập nhật lịch nguyên tử. Giữ khóa giao dịch ở nơi hai lượt duyệt có thể ảnh hưởng cùng lịch. |
| [PayrollInputs, CompensationHistory](../backend/app/Services/) và [PayrollController](../backend/app/Http/Controllers/Api/V1/PayrollController.php) | Tái sử dụng có chọn lọc. Giữ nguồn giờ làm hợp lệ, VND nguyên, duy nhất một phiếu mỗi nhân viên/kỳ, việc chốt và giới hạn xem phiếu. MVP dùng một mức lương giờ đã xác minh mỗi kỳ hoặc mức tháng do Admin xác nhận. Giữ các phụ thuộc schema và test của phần được chuyển. |
| [Tests](../backend/tests/) và [migrations](../backend/database/migrations/) | Dùng các tình huống phân quyền, ca qua đêm, chấm công, duyệt yêu cầu và chốt lương làm bộ kiểm hồi quy. Thay assertion JSON bằng kiểm tra HTML, redirect và dữ liệu; chạy các ca phụ thuộc SQL/khóa trên MariaDB thật. |

Khi bảo vệ, trình bày một luồng điển hình theo thứ tự route, middleware, request validation, policy, controller, database và Blade. Chú thích ngắn bằng tiếng Việt tại quy tắc như phân quyền cửa hàng, qua ngày và chốt phiếu lương.

## 3. Session Auth và dữ liệu độc lập

Bản tham chiếu đã gọi guard `web` trong [AuthController](../backend/app/Http/Controllers/Api/V1/AuthController.php), nhưng trình khách cũ lấy cookie CSRF qua Sanctum rồi gọi API. Bản Blade dùng `GET /login`, form `POST /login` có `@csrf`, middleware `guest` và `auth`, guard `web` và session driver `file`. Giữ giới hạn thử đăng nhập, kiểm tra trạng thái tài khoản/nhân viên, đổi mã phiên sau đăng nhập và hủy phiên, tạo lại CSRF token sau đăng xuất. Giữ cơ chế vô hiệu hóa phiên khi đổi quyền hoặc khóa tài khoản nếu dùng `session_version`. Dùng tên cookie và `APP_KEY` riêng. [Laravel Authentication](https://laravel.com/docs/12.x/authentication), [Laravel Session](https://laravel.com/docs/12.x/session).

**Migration Laravel là nguồn schema chính.** Tận dụng cấu trúc migrations nghiệp vụ của backend để giảm viết lại models và services. Giữ khóa ngoại, unique, dữ liệu lịch sử và trường bắt buộc của các service được chuyển. Có thể bỏ bảng hạ tầng queue/cache/session khi dùng xử lý đồng bộ và lưu file. Giữ quy ước InnoDB, utf8mb4, giờ nghiệp vụ Việt Nam và VND nguyên.

Phase 1 PHP thuần và schema Laravel có khác biệt thực tế, ví dụ `users.password_hash → users.password`, `roles.code → roles.slug`, `employees.code → employees.employee_code`, cùng soft delete, timestamps và các bảng hoặc cột snapshot. Tái sử dụng ảnh, CSS/JS, dữ liệu giả lập, hash demo hợp lệ và kịch bản test của Phase 1. Chuyển dữ liệu theo bản đồ cột và lưu hash hiện có trực tiếp dưới dạng hash, giữ liên kết tài khoản–nhân viên–cửa hàng, ánh xạ trạng thái hoạt động và xác minh khóa ngoại. Phase 1 vẫn chạy qua cấu hình hiện tại trong lúc chuẩn bị. [SQL Phase 1](../database/achoen_php.sql), [script tài khoản demo](../database/update_demo_accounts.sql).

- Khi triển khai, thử migrations và chuyển dữ liệu trên schema thử nghiệm dành riêng cho bản sao, ví dụ `achoen_php_laravel_check`, cùng binary MariaDB XAMPP. Runtime cuối dùng `achoen_php` trên cổng 3306, với tài khoản DB có quyền giới hạn và cấu hình riêng.
- Trước khi chuyển runtime, sao lưu `achoen_php` hiện có, đối chiếu số dòng và quan hệ, thử đăng nhập đủ ba vai trò và thử khôi phục bản sao. Nếu chỉ có dữ liệu demo, có thể dùng seed Laravel tương đương sau khi duyệt. Nếu có dữ liệu nhập tay, chuyển có đối soát. Không chạy `migrate:fresh` hoặc ghi đè dữ liệu hiện tại trong lúc kiểm thử.
- Không dùng database, credentials, thư mục cấu hình, dịch vụ hoặc tài nguyên Phase 7 của QLDA gốc. Bản SQL PHP thuần là tài liệu tham chiếu và nguồn chuyển dữ liệu; không áp dụng cùng với migrations Laravel trên cùng schema.

## 4. Chuyển Next.js sang Blade và giữ giao diện

- Dùng [frontend tham chiếu](../frontend/src/app/) làm chuẩn cho lưới, spacing, typography, sidebar/topbar, thẻ dashboard, bảng, form, hover/focus, badge, responsive và light/dark. Đưa các phần chung vào Blade layouts và components. Dùng form web, `old()`, `@error` và output escaping mặc định của Blade. Giữ danh sách URL/nhãn tiếng Việt và truyền bộ lọc GET vào phân trang.
- Mang sang [ảnh đăng nhập gốc](../assets/images/login-bg.jpg) và [CSS Phase 1](../assets/css/app.css). Giữ ảnh 1440 × 1800, `cover`, `center`, opacity 100%, lớp phủ 70% và thiết kế không blur theo chỉnh sửa mới nhất. Dùng lại nút hiện mật khẩu, logo/biểu tượng khi có quyền sử dụng và cách lưu theme. Tái tạo Sidebar, Topbar và các tương tác cần thiết bằng CSS/JS cục bộ.
- Giữ bố cục lịch và biểu đồ, màu, nhãn, trục, chú giải và tooltip nhìn thấy được. Ưu tiên lịch Blade với JS tăng cường và biểu đồ JS cục bộ hoặc Canvas/SVG với bảng dữ liệu tương ứng. Đối chiếu ảnh chụp desktop/mobile và hai theme theo từng trang. Ví dụ, phase CRUD phải khớp bố cục bảng, form, filter, trạng thái rỗng và lỗi của React.
- Các nhóm trang cần chuyển gồm đăng nhập/đổi mật khẩu, dashboard/hồ sơ/cài đặt, Nhân viên/Cửa hàng/Chức vụ, Ca/Lịch/Chấm công, Nghỉ phép/Đổi ca, Bảng lương/Phiếu lương và Báo cáo. Quyền theo module giữ từ [đặc tả F01–F17](REQUIREMENTS.md) và policies đã rà soát.

## 5. Lộ trình, tiêu chí nghiệm thu và ước lượng

Ước lượng **60–91 giờ** cho một người, tính cả chuyển nền tảng và kiểm thử. Giả định phạm vi đồ án, UI đối chiếu theo các trang hiện có và tái sử dụng các service sau khi qua kiểm tra tương thích.

| Bước | Tiêu chí nghiệm thu | Giờ |
| --- | --- | --- |
| Cầu nối Phase 1 → Laravel | Lockfile mới qua kiểm tra platform/audit; Apache chạy từ public; migrations và seed chạy trên MariaDB kiểm thử; ba vai trò đăng nhập/đăng xuất, sai vai trò bị chặn, CSRF và account eligibility hoạt động; login đạt đối chiếu UI. | 8–12 |
| Phase 3 · Core HRM | Blade shell, sidebar, theme và CRUD Nhân viên/Cửa hàng/Chức vụ; filter và phân trang giữ query; Manager chỉ thao tác trong phạm vi và không nâng quyền tài khoản. | 10–15 |
| Phase 4 · Lịch và chấm công (đã triển khai) | CRUD ca, phân lịch/personal agenda, ca qua đêm và check-in/out; các ca trùng và lần chấm công trùng bị chặn; có kiểm thử MariaDB. | 12–18 |
| Phase 5 · Nghỉ phép và đổi ca (đã triển khai) | Submit, withdraw, phản hồi và phê duyệt theo đúng quyền; lịch và trạng thái đổi cùng giao dịch; chặn dữ liệu đã thay đổi hoặc xung đột. | 10–16 |
| Phase 5 · Lương và báo cáo (đã triển khai) | Dashboard theo vai trò, đồ thị và tổng đối chiếu được, lương có ca tính tay đối chứng, Employee chỉ xem phiếu của mình đã chốt. | 12–18 |
| Phase 6 · Final Review | Kiểm tra trên XAMPP sạch, diễn tập chuyển và hoàn tác dữ liệu Phase 1, xác nhận vận hành khi Node.js không chạy, nghiệm thu giao diện và viết hướng dẫn bảo vệ. | 8–12 |

## 6. Rủi ro và điểm quyết định

| Rủi ro | Cách xử lý |
| --- | --- |
| PHP 8.2.12 và Laravel 12 có cửa sổ hỗ trợ ngắn | Chọn Laravel 12 để đáp ứng XAMPP hiện tại và demo cục bộ. PHP 8.2 kết thúc hỗ trợ bảo mật ngày 31/12/2026; Laravel 12 ngày 24/02/2027. Tương thích kỹ thuật với PHP 8.2.12 không đồng nghĩa bản vá hiện hành. Nếu đồ án tiếp tục sau giai đoạn demo, đánh giá nâng runtime XAMPP và Laravel trước khi công khai. [PHP Supported Versions](https://www.php.net/supported-versions.php), [Laravel Support Policy](https://laravel.com/docs/12.x/releases#support-policy). |
| Hạ nền từ Laravel 13 sang 12 | Dựng skeleton 12 mới và chuyển từng module. Rà cú pháp chỉ có ở PHP 8.3, API framework, package lock và tests trước khi đưa vào app. |
| Lệch schema và MariaDB 10.4 | Chạy cả đường cài mới và chuyển dữ liệu, chú trọng JSON, index, rollback migration, khóa và các điều kiện SQL đang phân biệt driver MySQL. Chưa có kết quả smoke test bản Laravel mới ở bước lập kế hoạch. |
| Quyền bị lệch khi chuyển JSON sang Blade | Kiểm tra trực tiếp URL và form của ba vai trò, ID khác cửa hàng, hồ sơ cá nhân, vai trò gửi giả qua form và phiếu lương của người khác. |
| UI lệch hoặc âm thầm lệ thuộc build Node | So sánh screenshot theo trang, kiểm tra tài nguyên cục bộ trên Apache và chạy với mọi dev server frontend đã tắt. |
| Hai runtime ghi cùng database hoặc nhầm môi trường | Chỉ thử bản mới trên schema kiểm thử riêng, xác minh cấu hình trước chạy migration và chỉ chuyển URL sau khi có bản sao lưu cùng phương án quay về Phase 1. |

## 7. Kết quả Phase 4

- Tái sử dụng kiểm tra phạm vi Policy, mô hình phân công và giao dịch của backend tham chiếu. Lịch tháng/tuần/ngày được dựng từ ca thật, với đoạn ca sau nửa đêm xuất hiện ở đúng ngày. Lịch đã hủy vẫn giữ ID phục vụ lịch sử.
- Luồng chấm công dùng AttendanceClock và AttendanceService hiện có. Kiểm tra thời điểm check-in/out, chấm công chồng lấn và quyền sở hữu trên máy chủ. Admin và Manager có thể đối soát theo phạm vi quyền với lý do được ghi vào nhật ký.
- Giữ schema hiện tại. Seeder local chỉ thêm lịch vào ngày trống của Employee demo, với dữ liệu chấm công đã hoàn tất để xem biểu đồ. Ảnh giao diện và cách seed được ghi ở [README](../README.md#phase-4--workforce-management).
- Checkpoint Core HRM trước khi triển khai là `80ce4a3`.

## 8. Kết quả Phase 5

- Blade dùng lại `WorkforceRequests`, `WorkforceRequestPolicy`, `PayrollInputs`, `CompensationHistory` và quy tắc tính/chốt từ controller Laravel tham chiếu. Chấm công ca qua đêm được gắn với ngày phân ca. Xác nhận so khớp phiên bản và bản chụp nguồn, rồi phân bổ lượt chấm công trong cùng transaction.
- Hoàn thiện nhật ký gửi và xử lý yêu cầu, tính/xác nhận/ghi thanh toán bảng lương và chuyển trạng thái kỳ. Phân quyền áp dụng trên từng route, truy vấn và giao dịch. Giữ khả năng in phiếu từ bản tham chiếu.
- Schema hiện tại đủ dùng. Giữ kỳ mẫu lương theo giờ và dữ liệu yêu cầu, phân ca, chấm công của tài khoản demo. Xem [kịch bản và ảnh XAMPP](../README.md#phase-5--requests--payroll).
- Checkpoint Phase 4 trước chuyển đổi là `8d5516b`.

**Điểm dừng hiện tại.** Duyệt Phase 5 trước Phase 6 — Final Review.
