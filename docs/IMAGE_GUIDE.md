# Hướng dẫn tạo và chèn hình Chương III

Tạo các ERD từ cơ sở dữ liệu MariaDB đã triển khai. Ba hình triển khai sử dụng ảnh chụp kết quả thực tế. Tên hình và số thứ tự bên dưới tương ứng với các vị trí đánh dấu trong [Chương III](CHUONG_III.md).

## Hình 3.1. Sơ đồ ERD tổng thể hệ thống

Chèn tại mục **3.3**. Các bảng xuất hiện gồm `vai_tro`, `tai_khoan`, `cua_hang`, `chuc_vu`, `nhan_vien`, `ca_lam_viec`, `lich_lam_viec`, `cham_cong`, `yeu_cau_nghi_phep`, `yeu_cau_doi_ca`, `ky_luong`, `bang_luong`, `chi_tiet_luong`, `phan_bo_cham_cong`, `nhat_ky_hoat_dong`, `thong_bao`.

Bố trí theo nhóm tài khoản và nhân sự, lịch và yêu cầu, tiền lương. Đặt nhật ký và thông báo cạnh tài khoản. Hiển thị tên bảng cùng PK, FK và các cột UNIQUE quyết định bội số.

| Nguồn và FK | Đích | Đích / nguồn | Nguồn / đích |
| --- | --- | --- | --- |
| `tai_khoan.vai_tro_id` | `vai_tro.id` | 0..1 | 0..N |
| `nhan_vien.chuc_vu_id` | `chuc_vu.id` | 1 | 0..N |
| `nhan_vien.cua_hang_id` | `cua_hang.id` | 1 | 0..N |
| `nhan_vien.tai_khoan_id` | `tai_khoan.id` | 1 | 0..1 |
| `ca_lam_viec.chuc_vu_id` | `chuc_vu.id` | 0..1 | 0..N |
| `ca_lam_viec.cua_hang_id` | `cua_hang.id` | 1 | 0..N |
| `lich_lam_viec.yeu_cau_nghi_phep_huy_id` | `yeu_cau_nghi_phep.id` | 0..1 | 0..N |
| `lich_lam_viec.nhan_vien_id` | `nhan_vien.id` | 1 | 0..N |
| `lich_lam_viec.ca_lam_viec_id` | `ca_lam_viec.id` | 1 | 0..N |
| `lich_lam_viec.cua_hang_id` | `cua_hang.id` | 1 | 0..N |
| `cham_cong.nhan_vien_id` | `nhan_vien.id` | 1 | 0..N |
| `cham_cong.ca_lam_viec_id` | `ca_lam_viec.id` | 0..1 | 0..N |
| `cham_cong.lich_lam_viec_id` | `lich_lam_viec.id` | 0..1 | 0..1 |
| `yeu_cau_nghi_phep.nguoi_duyet_id` | `tai_khoan.id` | 0..1 | 0..N |
| `yeu_cau_nghi_phep.nhan_vien_id` | `nhan_vien.id` | 1 | 0..N |
| `yeu_cau_nghi_phep.cua_hang_id` | `cua_hang.id` | 0..1 | 0..N |
| `yeu_cau_doi_ca.nguoi_duyet_id` | `tai_khoan.id` | 0..1 | 0..N |
| `yeu_cau_doi_ca.nhan_vien_gui_id` | `nhan_vien.id` | 1 | 0..N |
| `yeu_cau_doi_ca.cua_hang_id` | `cua_hang.id` | 0..1 | 0..N |
| `yeu_cau_doi_ca.lich_dich_id` | `lich_lam_viec.id` | 0..1 | 0..N |
| `yeu_cau_doi_ca.nhan_vien_nhan_id` | `nhan_vien.id` | 1 | 0..N |
| `yeu_cau_doi_ca.lich_lam_viec_id` | `lich_lam_viec.id` | 1 | 0..N |
| `bang_luong.nhan_vien_id` | `nhan_vien.id` | 1 | 0..N |
| `bang_luong.ky_luong_id` | `ky_luong.id` | 1 | 0..N |
| `bang_luong.cua_hang_id` | `cua_hang.id` | 0..1 | 0..N |
| `chi_tiet_luong.bang_luong_id` | `bang_luong.id` | 1 | 0..N |
| `phan_bo_cham_cong.cham_cong_id` | `cham_cong.id` | 1 | 0..1 |
| `phan_bo_cham_cong.bang_luong_id` | `bang_luong.id` | 1 | 0..N |
| `nhat_ky_hoat_dong.tai_khoan_id` | `tai_khoan.id` | 0..1 | 0..N |
| `thong_bao.tai_khoan_id` | `tai_khoan.id` | 1 | 0..N |

## Hình 3.2. Sơ đồ ERD nhóm tài khoản, nhân sự, lịch làm việc và yêu cầu

Chèn tại mục **3.3**. Các bảng xuất hiện gồm `vai_tro`, `tai_khoan`, `cua_hang`, `chuc_vu`, `nhan_vien`, `ca_lam_viec`, `lich_lam_viec`, `cham_cong`, `yeu_cau_nghi_phep`, `yeu_cau_doi_ca`, `nhat_ky_hoat_dong`, `thong_bao`.

Đặt lịch làm giữa nhân viên, ca làm và chấm công. Tách đường nối lịch nguồn và lịch đích của đơn đổi ca, cùng hai đường nối theo vai trò nhân viên đề nghị và nhân viên nhận đề nghị.

| Nguồn và FK | Đích | Đích / nguồn | Nguồn / đích |
| --- | --- | --- | --- |
| `tai_khoan.vai_tro_id` | `vai_tro.id` | 0..1 | 0..N |
| `nhan_vien.chuc_vu_id` | `chuc_vu.id` | 1 | 0..N |
| `nhan_vien.cua_hang_id` | `cua_hang.id` | 1 | 0..N |
| `nhan_vien.tai_khoan_id` | `tai_khoan.id` | 1 | 0..1 |
| `ca_lam_viec.chuc_vu_id` | `chuc_vu.id` | 0..1 | 0..N |
| `ca_lam_viec.cua_hang_id` | `cua_hang.id` | 1 | 0..N |
| `lich_lam_viec.yeu_cau_nghi_phep_huy_id` | `yeu_cau_nghi_phep.id` | 0..1 | 0..N |
| `lich_lam_viec.nhan_vien_id` | `nhan_vien.id` | 1 | 0..N |
| `lich_lam_viec.ca_lam_viec_id` | `ca_lam_viec.id` | 1 | 0..N |
| `lich_lam_viec.cua_hang_id` | `cua_hang.id` | 1 | 0..N |
| `cham_cong.nhan_vien_id` | `nhan_vien.id` | 1 | 0..N |
| `cham_cong.ca_lam_viec_id` | `ca_lam_viec.id` | 0..1 | 0..N |
| `cham_cong.lich_lam_viec_id` | `lich_lam_viec.id` | 0..1 | 0..1 |
| `yeu_cau_nghi_phep.nguoi_duyet_id` | `tai_khoan.id` | 0..1 | 0..N |
| `yeu_cau_nghi_phep.nhan_vien_id` | `nhan_vien.id` | 1 | 0..N |
| `yeu_cau_nghi_phep.cua_hang_id` | `cua_hang.id` | 0..1 | 0..N |
| `yeu_cau_doi_ca.nguoi_duyet_id` | `tai_khoan.id` | 0..1 | 0..N |
| `yeu_cau_doi_ca.nhan_vien_gui_id` | `nhan_vien.id` | 1 | 0..N |
| `yeu_cau_doi_ca.cua_hang_id` | `cua_hang.id` | 0..1 | 0..N |
| `yeu_cau_doi_ca.lich_dich_id` | `lich_lam_viec.id` | 0..1 | 0..N |
| `yeu_cau_doi_ca.nhan_vien_nhan_id` | `nhan_vien.id` | 1 | 0..N |
| `yeu_cau_doi_ca.lich_lam_viec_id` | `lich_lam_viec.id` | 1 | 0..N |
| `nhat_ky_hoat_dong.tai_khoan_id` | `tai_khoan.id` | 0..1 | 0..N |
| `thong_bao.tai_khoan_id` | `tai_khoan.id` | 1 | 0..N |

## Hình 3.3. Sơ đồ ERD nhóm quản lý tiền lương

Chèn tại mục **3.3**. Các bảng xuất hiện gồm `cua_hang`, `nhan_vien`, `cham_cong`, `ky_luong`, `bang_luong`, `chi_tiet_luong`, `phan_bo_cham_cong`.

Đặt phiếu lương ở trung tâm và đặt bảng phân bổ giữa phiếu lương với chấm công. Hiển thị khóa UNIQUE ghép của phiếu lương và vai trò PK/FK của `cham_cong_id`.

| Nguồn và FK | Đích | Đích / nguồn | Nguồn / đích |
| --- | --- | --- | --- |
| `nhan_vien.cua_hang_id` | `cua_hang.id` | 1 | 0..N |
| `cham_cong.nhan_vien_id` | `nhan_vien.id` | 1 | 0..N |
| `bang_luong.nhan_vien_id` | `nhan_vien.id` | 1 | 0..N |
| `bang_luong.ky_luong_id` | `ky_luong.id` | 1 | 0..N |
| `bang_luong.cua_hang_id` | `cua_hang.id` | 0..1 | 0..N |
| `chi_tiet_luong.bang_luong_id` | `bang_luong.id` | 1 | 0..N |
| `phan_bo_cham_cong.cham_cong_id` | `cham_cong.id` | 1 | 0..1 |
| `phan_bo_cham_cong.bang_luong_id` | `bang_luong.id` | 1 | 0..N |

## Tạo ERD trong DBeaver

1. Tạo kết nối **MariaDB** tới cơ sở dữ liệu thử nghiệm đã triển khai. Trong **Database Navigator**, mở `achoen_php` và kiểm tra danh sách bảng.
2. Tạo một **Custom Diagram** cho mỗi nhóm hoặc mở sơ đồ của schema rồi chọn các bảng theo danh sách từng hình. Với sơ đồ tùy chỉnh, kéo bảng từ **Database Navigator** vào sơ đồ. Dùng metadata của bảng để kiểm tra các cạnh được nạp.
3. Bật ký pháp **Crow’s Foot**. Đối chiếu từng đầu đường nối với bảng bội số bên trên. Với quan hệ `0..1` ở phía nguồn, kiểm tra UNIQUE hoặc PK của FK. Với `0..1` ở phía đích, kiểm tra cột FK cho phép NULL. Nếu hình không hiển thị đầy đủ tính tùy chọn hoặc có hai cạnh cùng cặp bảng, bổ sung nhãn bằng ghi chú trên sơ đồ.
4. Thu gọn danh sách cột để ưu tiên PK, FK và cột quyết định UNIQUE. Sắp xếp các nhóm bảng, dùng lệnh xuất sơ đồ và kiểm tra độ rõ của chữ ở kích thước chèn vào báo cáo. Giữ nguyên ràng buộc vật lý trong cơ sở dữ liệu khi chỉnh bố cục. [Tài liệu sơ đồ DBeaver](https://dbeaver.com/docs/dbeaver/ER-Diagrams/)

## Hình 3.4. Quy trình khởi tạo cơ sở dữ liệu

Chèn tại mục **3.5.1**. Chụp SQL Editor hoặc phpMyAdmin khi thực hiện tạo schema `achoen_php` với bộ ký tự `utf8mb4`. Khung hình cần có lệnh hoặc lựa chọn tạo schema, kết quả thành công và tên schema trên thanh điều hướng.

## Hình 3.5. Giao diện cơ sở dữ liệu sau khi triển khai

Chèn tại mục **3.5.2**. Chụp giao diện DBeaver hoặc phpMyAdmin sau khi nhập SQL. Mở schema để hiện danh sách bảng. Nếu danh sách dài, dùng vùng kết quả kiểm đếm để thể hiện đủ 24 bảng, 222 cột và 30 FK.

## Hình 3.6. Kết quả thực hiện Migration và Seeder

Chèn tại mục **3.5.3**. Chụp terminal khi chạy `php laravel-app/artisan migrate --seed` trên cơ sở dữ liệu trống, có phần kết thúc migration và kết quả các seeder. Có thể kèm kết quả `migrate:trang_thai` trong cùng khung nếu chữ vẫn đọc được.

Trước khi chèn ảnh, cắt vùng không liên quan và che thông tin đăng nhập, đường dẫn cá nhân hoặc dữ liệu cá nhân nếu có. Giữ nguyên chú thích hình và kiểm tra cách ngắt trang sau khi dàn trang.
