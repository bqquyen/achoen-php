# Refactor Việt hóa A Choén HRM

## Cơ sở dữ liệu

Migration `2026_12_10_000001_viet_hoa_schema_nghiep_vu` chuyển tên 16 bảng nghiệp vụ và các cột tương ứng ngay trên bản ghi hiện có. Tám bảng hạ tầng Laravel và các cột dùng cho xác thực giữ nguyên. MariaDB 10.4 dùng định nghĩa cột đầy đủ khi đổi tên để giữ kiểu, DEFAULT, collation và CHECK. Migration kiểm tra tình trạng tên trước khi đổi, nhận biết bảng hoặc cột đã đổi tên nếu lần chạy bị ngắt và có chiều hoàn tác.

Các migration cũ vẫn mô tả lịch sử schema. Một lần cài đặt mới bằng Artisan chạy lịch sử đó trước, sau đó chạy migration đổi tên. Tệp `database/achoen_php.sql` đã chứa schema mới, dữ liệu demo và bản ghi migration đổi tên trong sổ theo dõi. Khi khởi tạo bằng SQL, Artisan nhận biết migration đã chạy.

Tên vật lý của các khóa ngoại và chỉ mục giữ nguyên. Cột, bảng tham chiếu và hành động ràng buộc theo schema mới. Xem [DATABASE_MAPPING.md](DATABASE_MAPPING.md) để đối chiếu 24 bảng và 222 cột.

## Laravel và giao diện

- 14 model Eloquent có tên PascalCase tiếng Việt, khai báo rõ `$table`, kiểu ép, trường được ghi và khóa quan hệ. Xác thực Laravel dùng model `TaiKhoan` và giữ các trường kỹ thuật phục vụ phiên, email, mật khẩu và đăng nhập ghi nhớ.
- Controller, service, policy, middleware và resource nghiệp vụ được đổi tên. Policy gắn tường minh với model sau đổi tên. Các bước phân quyền và các phương thức do Laravel gọi vẫn được giữ theo hợp đồng.
- Truy vấn, join, điều kiện sắp xếp, validation, seeder và thuộc tính dùng trong Blade đã tham chiếu schema mới. Tên form, URL, route, bộ lọc và cấu trúc phản hồi giữ nguyên để biểu mẫu, JavaScript và những dữ liệu đã lưu tiếp tục hoạt động. Tên thuộc tính được chuyển khi ghi từ hợp đồng cũ vào model.
- Mã trạng thái, chuỗi hành động nhật ký và các khóa JSON lịch sử tiếp tục dùng định dạng gốc. Các mã này xuất hiện trong dữ liệu hiện có và trong phần tính mã băm của bản chụp lương.

README và tài liệu thiết kế cơ sở dữ liệu được cập nhật theo schema mới. Tệp ghi nhận kiểm chứng Chương III trước đây và sơ đồ UML trước refactor là tài liệu lịch sử.

## Checkpoint và bản sao lưu

- Tag Git cục bộ `checkpoint-truoc-viet-hoa-schema` trỏ đến `3777e0bd5bb13ac69c31f8a2c6c5bdbfce85ddb4`.
- Bản sao lưu đầy đủ tại `.local-backups/achoen_php-before-viet-hoa-20261210-084538.sql`. SHA-256 là `badd6c2f60229678c49c15c727a706f66e69c98d5bb011cd29c08e40675ed5cc`.
- Xem [VERIFICATION.md](VERIFICATION.md) để biết các phép thử và cách khôi phục.
