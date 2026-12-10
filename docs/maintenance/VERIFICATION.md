# Kiểm thử và khôi phục A Choén HRM

## Bộ cài cơ sở

Thư mục migration đang dùng có một tệp `2026_12_10_000001_tao_co_so_du_lieu_nhan_su.php`. Laravel tạo sổ `migrations` và migration cơ sở tạo trực tiếp 23 bảng còn lại. Tệp SQL có cùng DDL và một dòng ghi nhận migration cơ sở. Dùng một trong hai cách để cài trên cơ sở dữ liệu trống.

Với cơ sở dữ liệu đang sử dụng, sao lưu rồi chạy `php laravel-app/artisan migrate` bằng PHP của XAMPP. Bộ cài kiểm tra đủ bảng, lịch sử và toàn bộ định nghĩa bảng trước khi Artisan ghi nhận migration cơ sở. Nó giữ nguyên các dòng lịch sử hiện có. Nếu cấu trúc khác hoặc thiếu bảng, xử lý sai lệch trên bản sao trước khi triển khai.

- Bản sao lưu ngay trước đợt đóng gói nằm tại `.local-backups/achoen_php-before-baseline-migrations-20261210-092623.sql`. SHA-256 là `6ad9014813a6547cbcc2d8433e3e3cbdca816ee7d5dfbbfbc31e7732dc4a0d91`.
- 27 tệp migration ở lần phát hành trước được lưu cục bộ tại `.local-backups/migrations-before-baseline/`. Các tệp lưu trữ nằm ngoài đường dẫn Artisan tải khi cài đặt.
- Muốn khôi phục dữ liệu, nhập bản sao lưu vào cơ sở dữ liệu trống riêng, xác minh dữ liệu trước khi trỏ cấu hình ứng dụng sang bản khôi phục. Migration cơ sở chặn rollback khi cơ sở dữ liệu có lịch sử trước đó hoặc bảng có dữ liệu. Giữ nguyên cơ sở dữ liệu đang dùng trong lúc kiểm chứng bản khôi phục.

### Kết quả nghiệm thu bộ cài

| Kiểm tra | Kết quả |
| --- | --- |
| Cài mới bằng Migration và Seeder | Đạt 74/74 lượt HTTP. Có một dòng trong sổ migration. |
| Nhập tệp SQL | Đạt 74/74 lượt HTTP. Artisan xác nhận không còn migration chờ chạy. |
| Nâng cấp bản sao từ cơ sở dữ liệu đang dùng | Đạt 74/74 lượt HTTP. Giữ nguyên 27 dòng lịch sử và dữ liệu 23 bảng, thêm đúng một dòng migration cơ sở. |
| So sánh cấu trúc | Ba phương án đều khớp DDL và có 24 bảng, 222 cột, 30 FK, 24 PK, 12 UNIQUE ngoài PK, 5 CHECK, 18 cột AUTO_INCREMENT. |
| Hồi quy nghiệp vụ | Đạt 30 kiểm tra. Kiểm tra bổ sung trên Firefox xác nhận nút in và nội dung số tiền trong PDF. |
| Xử lý khi cấu trúc không hợp lệ | Cơ sở dữ liệu thiếu bảng bị từ chối. Rollback trên bản sao có lịch sử bị chặn, rollback trên bản cài trống thành công. |
| Cơ sở dữ liệu `achoen_php` đang dùng | Migration cơ sở đã được ghi nhận. Giữ nguyên 27 dòng lịch sử, DDL và mã băm nội dung của 23 bảng ngoài sổ migration. Trang đăng nhập XAMPP trả HTTP 200. |

Các phép thử dùng PHP 8.2.12, Apache XAMPP 2.4.58 và MariaDB 10.4.32. Môi trường MariaDB khác phiên bản này chưa được kiểm tra. Các tên chỉ mục và khóa ngoại giữ theo cấu trúc hiện hành.

### Tệp thay đổi trong đợt đóng gói

| Phạm vi | Tệp và thư mục |
| --- | --- |
| Bộ cài | `laravel-app/database/migrations/2026_12_10_000001_tao_co_so_du_lieu_nhan_su.php`, `database/achoen_php.sql`. 27 tệp cũ được chuyển sang kho sao lưu cục bộ. |
| Hướng dẫn và thiết kế | `README.md`, `docs/DATABASE.md`, `docs/REQUIREMENTS.md`, `docs/CHUONG_III.md`. |
| Ảnh minh họa đổi tên, giữ nguyên nội dung | `yeu-cau-doi-ca.png`, `nghi-phep-xu-ly.png`, `danh-sach-nghi-phep.png`, `chi-tiet-bang-luong.png`, `danh-sach-bang-luong.png`, `phieu-luong-di-dong.png`, `bao-cao-giao-dien-toi.png` trong `docs/screenshots/`. |
| Hồ sơ bảo trì | `DATABASE_MAPPING.md`, `REFACTOR_REPORT.md`, `VERIFICATION.md`, `VERIFICATION_CHUONG_III.md`, `PHP_CONVERSION_PLAN.md` và sơ đồ UML cũ nằm trong `docs/maintenance/`. |

## Hồ sơ kiểm thử đợt Việt hóa trước đó

Các lệnh khôi phục trong phần lịch sử dưới đây chỉ áp dụng cho cây mã và migration của đợt Việt hóa. Bộ cài cơ sở hiện tại dùng hướng dẫn ở đầu tài liệu.

## Môi trường và phạm vi

Kiểm thử trên Apache XAMPP 2.4.58, PHP 8.2.12, Laravel 12.76.0 và MariaDB 10.4.32. Các tác vụ tạo, sửa, xóa, chấm công và phê duyệt sử dụng dữ liệu tổng hợp trên máy chủ thử nghiệm cô lập. PHP lint, biên dịch Blade và kiểm tra 74 route đều thành công. Đối chiếu khai báo route xác nhận URL, tên và phương thức HTTP khớp với checkpoint.

## Kiểm chứng schema và dữ liệu

| Hạng mục | Trước refactor | Cài mới Migration + Seeder | Cài mới bằng SQL | Nâng cấp bản sao database đang dùng |
| --- | ---: | ---: | ---: | ---: |
| Bảng | 24 | 24 | 24 | 24 |
| Cột | 222 | 222 | 222 | 222 |
| Khóa ngoại | 30 | 30 | 30 | 30 |
| Khóa chính | 24 | 24 | 24 | 24 |
| UNIQUE ngoài khóa chính | 12 | 12 | 12 | 12 |
| CHECK | 5 | 5 | 5 | 5 |
| Cột AUTO_INCREMENT | 18 | 18 | 18 | 18 |

Hai bộ cài sinh cùng kiểu cột, NULL, DEFAULT, PK, UNIQUE, CHECK, khóa ngoại, hành động tham chiếu, index và tùy chọn bảng. Bản sao lấy từ backup đang dùng cho cùng cấu trúc sau nâng cấp. Kiểm tra mã băm dữ liệu của các bảng trên bản sao cho kết quả trùng trước và sau khi đổi tên, ngoại trừ bảng `migrations` được thêm bản ghi. Rollback thử khôi phục schema cũ và chạy lại migration thành công. Sau khi nhập SQL, Artisan báo `Nothing to migrate`.

Migration đổi tên đã áp dụng trên `achoen_php` đang dùng sau khi nghiệm thu bản thử nghiệm. Mã băm dữ liệu của 23 bảng ngoài `migrations` trùng trước và sau. Số bảng, cột và ràng buộc trên database đang dùng khớp toàn bộ các dòng của bảng trên. Ứng dụng đã thoát chế độ bảo trì và trang đăng nhập XAMPP trả HTTP 200.

## Hồi quy ứng dụng

| Luồng | Kết quả |
| --- | --- |
| Xác thực và phân quyền | Đăng nhập, đăng xuất, truy cập khi chưa đăng nhập và quyền Admin, Manager, Employee qua HTTP. Manager bị từ chối khi truy cập cửa hàng khác. |
| Tài khoản, nhân viên, cửa hàng và chức vụ | Thêm, xem, cập nhật và xóa mềm qua HTTP. Tạo tài khoản qua luồng thêm nhân viên, đăng nhập tài khoản mới, kiểm tra xóa mềm tài khoản và thu hồi phiên. |
| Ca làm và tra cứu | Thêm, xem, sửa, xóa mềm ca. Tìm theo mã nhân viên, lọc trạng thái, sắp xếp và phân trang qua HTTP. |
| Phân ca | Tạo lịch và xác nhận HTTP 422 khi gửi lịch trùng. |
| Chấm công | Chấm công vào và ra qua HTTP. Kiểm tra riêng ca 20:00–05:00 bằng đồng hồ cố định trong service, ghi 32.400 giây và hiển thị đúng ngày, giờ trên trang chi tiết. Truy cập lịch chấm công của nhân viên khác bị chặn. |
| Đổi ca và nghỉ phép | Nhân viên gửi yêu cầu, người nhận đồng ý đổi ca, quản lý phê duyệt. Xác nhận đổi ngày và ca theo đúng lịch của từng nhân viên. Xác nhận lịch bị hủy khi duyệt nghỉ. |
| Lương, thanh toán và in | Tính 432.000 đồng cho 9 giờ ở mức 48.000 đồng/giờ, xác nhận bảng lương, kiểm tra phân bổ chấm công, đánh dấu đã trả và kiểm tra quyền xem. Firefox headless bắt được lệnh in khi nhấn nút và xuất PDF có số tiền đúng. |
| Báo cáo và nhật ký | Trang thống kê hiển thị qua HTTP. Năm nhật ký của luồng gửi, phản hồi và duyệt hai loại yêu cầu được ghi đủ. |

## Lưu ý môi trường

Danh mục routine và event của bản MariaDB đang chạy có dấu hiệu chưa được nâng cấp từ phiên bản cũ. Khi yêu cầu `mysqldump` đọc các danh mục này qua lệnh SHOW, máy chủ trả lỗi. Truy vấn trực tiếp xác nhận schema dự án có 0 routine và 0 event. Bản sao lưu hoàn tất với dữ liệu, cấu trúc và tùy chọn sao lưu trigger. Bản sao lưu đã được nhập thành công vào MariaDB thử nghiệm. Các bảng hệ thống MariaDB nằm ngoài phạm vi refactor.

## Khôi phục

1. Bật bảo trì để ngăn các yêu cầu ghi khi đổi lớp ứng dụng và schema.
2. Nếu migration đổi tên là migration cuối và đã hoàn tất, giữ mã hiện tại trong lúc chạy lệnh rollback sau bằng PHP của XAMPP. Kiểm tra `migrate:status` trước và xác nhận bảng `users`, `employees`, `payrolls` đã được khôi phục.

   ```bash
   php laravel-app/artisan migrate:rollback --step=1 --path=database/migrations/2026_12_10_000001_viet_hoa_schema_nghiep_vu.php
   ```
3. Khôi phục phiên bản mã ứng dụng từ tag `checkpoint-truoc-viet-hoa-schema`. Nếu khôi phục ngay trong cây làm việc, lưu riêng các tệp mới của refactor, đặc biệt là `laravel-app/config/auth.php` và migration đổi tên, trước khi khôi phục tệp theo tag. Giữ riêng chỉnh sửa và tài liệu khác của người dùng. Xóa cache cấu hình, route và Blade, rồi tắt bảo trì sau khi kiểm tra đăng nhập.
4. Nếu đổi tên bị ngắt giữa chừng hoặc cần khôi phục về thời điểm sao lưu, nhập `.local-backups/achoen_php-before-viet-hoa-20261210-084538.sql` vào một database trống riêng và kiểm tra trước khi trỏ ứng dụng tại checkpoint sang database đó. Bản sao lưu phản ánh thời điểm tạo. Bảo toàn database hiện tại để xử lý dữ liệu phát sinh sau mốc sao lưu.

SHA-256 của bản sao lưu là `badd6c2f60229678c49c15c727a706f66e69c98d5bb011cd29c08e40675ed5cc`.
