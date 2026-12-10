# CHƯƠNG III. THIẾT KẾ CƠ SỞ DỮ LIỆU

## 3.1. Thiết kế cơ sở dữ liệu mức khái niệm

### 3.1.1. Xác định các thực thể

Hệ thống quản lý tài khoản, nhân sự, lịch làm việc, yêu cầu và tiền lương. Mô hình khái niệm gồm 16 thực thể nghiệp vụ. Phân bổ chấm công là thực thể liên kết, còn thông báo và nhật ký lưu thông tin phục vụ theo dõi trong hệ thống.

**Bảng 3.1. Các thực thể nghiệp vụ**

| Thực thể | Tên bảng | Thuộc tính chính | Ý nghĩa |
| --- | --- | --- | --- |
| Vai trò | `vai_tro` | `ten`, `slug` | Danh mục vai trò dùng để phân quyền tài khoản. |
| Tài khoản | `tai_khoan` | `ten`, `email`, `vai_tro_id`, `dang_hoat_dong` | Thông tin định danh, xác thực và trạng thái truy cập. |
| Cửa hàng | `cua_hang` | `ten`, `dia_chi`, `dang_hoat_dong` | Địa điểm làm việc và đơn vị quản lý nhân sự. |
| Chức vụ | `chuc_vu` | `ten`, `ma`, `luong_co_ban`, `luong_theo_gio` | Danh mục chức vụ và mức lương cấu hình. |
| Nhân viên | `nhan_vien` | `ma_nhan_vien`, `tai_khoan_id`, `cua_hang_id`, `chuc_vu_id`, `hinh_thuc_tra_luong` | Hồ sơ nhân viên liên kết với tài khoản, cửa hàng và chức vụ. |
| Ca làm | `ca_lam_viec` | `ma`, `gio_bat_dau`, `gio_ket_thuc`, `so_phut_nghi` | Mẫu khung giờ làm việc và thời gian nghỉ tại cửa hàng. |
| Lịch làm việc | `lich_lam_viec` | `nhan_vien_id`, `ca_lam_viec_id`, `ngay_lam_viec`, `trang_thai` | Phân công ca theo ngày, bao gồm lịch đã hủy. |
| Chấm công | `cham_cong` | `lich_lam_viec_id`, `thoi_diem_vao`, `thoi_diem_ra`, `so_giay_lam_thuc_te` | Lượt ghi nhận giờ vào, giờ ra và số giây làm việc thực tế. |
| Đơn nghỉ phép | `yeu_cau_nghi_phep` | `nhan_vien_id`, `ngay_bat_dau`, `ngay_ket_thuc`, `trang_thai` | Hồ sơ xin nghỉ và kết quả xử lý. |
| Đơn đổi ca | `yeu_cau_doi_ca` | `nhan_vien_gui_id`, `nhan_vien_nhan_id`, `lich_lam_viec_id`, `lich_dich_id`, `trang_thai` | Hồ sơ đề nghị đổi lịch giữa hai nhân viên và kết quả xử lý. |
| Kỳ lương | `ky_luong` | `ten`, `ngay_bat_dau`, `ngay_ket_thuc`, `trang_thai` | Khoảng thời gian tính lương và trạng thái xử lý kỳ. |
| Phiếu lương | `bang_luong` | `ky_luong_id`, `nhan_vien_id`, `hinh_thuc_tra_luong`, `tong_luong`, `trang_thai` | Kết quả tính lương của một nhân viên trong một kỳ. |
| Chi tiết lương | `chi_tiet_luong` | `bang_luong_id`, `loai`, `mo_ta`, `so_tien` | Các khoản chi tiết gắn với phiếu lương. |
| Phân bổ chấm công | `phan_bo_cham_cong` | `cham_cong_id`, `bang_luong_id` | Ghi nhận lượt chấm công đã được phân bổ cho phiếu lương. |
| Nhật ký thao tác | `nhat_ky_hoat_dong` | `tai_khoan_id`, `hanh_dong`, `ten_bang`, `ban_ghi_id` | Lưu thao tác, đối tượng và dữ liệu trước hoặc sau khi thay đổi. |
| Thông báo | `thong_bao` | `tai_khoan_id`, `tieu_de`, `loai`, `da_doc` | Lưu bản ghi thông báo định danh theo tài khoản người nhận. |

### 3.1.2. Xác định mối quan hệ giữa các thực thể

Bội số được đọc theo hai chiều. Cột thứ tư cho biết một bản ghi tham chiếu đến bao nhiêu bản ghi đích. Cột thứ năm cho biết một bản ghi đích có thể được bao nhiêu bản ghi nguồn tham chiếu. `N` biểu thị số lượng nhiều. Các bội số trong bảng xuất phát từ khóa ngoại, khả năng NULL và tính duy nhất của cột nguồn.

**Bảng 3.2. Mối quan hệ giữa các thực thể**

| Bảng nguồn | Khóa ngoại | Bảng đích | Đích / nguồn | Nguồn / đích | Vai trò |
| --- | --- | --- | --- | --- | --- |
| `tai_khoan` | `vai_tro_id` | `vai_tro` | 0..1 | 0..N | Vai trò của tài khoản |
| `nhan_vien` | `chuc_vu_id` | `chuc_vu` | 1 | 0..N | Chức vụ liên kết |
| `nhan_vien` | `cua_hang_id` | `cua_hang` | 1 | 0..N | Cửa hàng liên kết |
| `nhan_vien` | `tai_khoan_id` | `tai_khoan` | 1 | 0..1 | Tài khoản của nhân viên |
| `ca_lam_viec` | `chuc_vu_id` | `chuc_vu` | 0..1 | 0..N | Chức vụ liên kết |
| `ca_lam_viec` | `cua_hang_id` | `cua_hang` | 1 | 0..N | Cửa hàng liên kết |
| `lich_lam_viec` | `yeu_cau_nghi_phep_huy_id` | `yeu_cau_nghi_phep` | 0..1 | 0..N | Đơn nghỉ dẫn đến hủy lịch |
| `lich_lam_viec` | `nhan_vien_id` | `nhan_vien` | 1 | 0..N | Nhân viên liên kết |
| `lich_lam_viec` | `ca_lam_viec_id` | `ca_lam_viec` | 1 | 0..N | Ca làm liên kết |
| `lich_lam_viec` | `cua_hang_id` | `cua_hang` | 1 | 0..N | Cửa hàng liên kết |
| `cham_cong` | `nhan_vien_id` | `nhan_vien` | 1 | 0..N | Nhân viên liên kết |
| `cham_cong` | `ca_lam_viec_id` | `ca_lam_viec` | 0..1 | 0..N | Ca làm liên kết |
| `cham_cong` | `lich_lam_viec_id` | `lich_lam_viec` | 0..1 | 0..1 | Lịch gắn với lượt chấm công |
| `yeu_cau_nghi_phep` | `nguoi_duyet_id` | `tai_khoan` | 0..1 | 0..N | Tài khoản xử lý yêu cầu |
| `yeu_cau_nghi_phep` | `nhan_vien_id` | `nhan_vien` | 1 | 0..N | Nhân viên liên kết |
| `yeu_cau_nghi_phep` | `cua_hang_id` | `cua_hang` | 0..1 | 0..N | Cửa hàng liên kết |
| `yeu_cau_doi_ca` | `nguoi_duyet_id` | `tai_khoan` | 0..1 | 0..N | Tài khoản xử lý yêu cầu |
| `yeu_cau_doi_ca` | `nhan_vien_gui_id` | `nhan_vien` | 1 | 0..N | Nhân viên đề nghị đổi |
| `yeu_cau_doi_ca` | `cua_hang_id` | `cua_hang` | 0..1 | 0..N | Cửa hàng liên kết |
| `yeu_cau_doi_ca` | `lich_dich_id` | `lich_lam_viec` | 0..1 | 0..N | Lịch đích của yêu cầu đổi |
| `yeu_cau_doi_ca` | `nhan_vien_nhan_id` | `nhan_vien` | 1 | 0..N | Nhân viên được đề nghị đổi |
| `yeu_cau_doi_ca` | `lich_lam_viec_id` | `lich_lam_viec` | 1 | 0..N | Lịch nguồn của yêu cầu đổi |
| `bang_luong` | `nhan_vien_id` | `nhan_vien` | 1 | 0..N | Nhân viên liên kết |
| `bang_luong` | `ky_luong_id` | `ky_luong` | 1 | 0..N | Kỳ tính lương |
| `bang_luong` | `cua_hang_id` | `cua_hang` | 0..1 | 0..N | Cửa hàng liên kết |
| `chi_tiet_luong` | `bang_luong_id` | `bang_luong` | 1 | 0..N | Phiếu lương liên kết |
| `phan_bo_cham_cong` | `cham_cong_id` | `cham_cong` | 1 | 0..1 | Lượt chấm công đã phân bổ |
| `phan_bo_cham_cong` | `bang_luong_id` | `bang_luong` | 1 | 0..N | Phiếu lương liên kết |
| `nhat_ky_hoat_dong` | `tai_khoan_id` | `tai_khoan` | 0..1 | 0..N | Tài khoản thực hiện thao tác |
| `thong_bao` | `tai_khoan_id` | `tai_khoan` | 1 | 0..N | Tài khoản nhận thông báo |

Hồ sơ nhân viên phải có một tài khoản, còn tài khoản có thể chưa có hồ sơ nhân viên. Lượt chấm công có thể thiếu liên kết lịch. Khi liên kết tồn tại, mỗi lịch có tối đa một lượt nhờ UNIQUE trên `cham_cong.lich_lam_viec_id`. Một phiếu lương có thể có nhiều lượt được phân bổ, còn mỗi lượt chỉ có tối đa một bản ghi phân bổ.

Các FK riêng lẻ xác nhận sự tồn tại của bản ghi tham chiếu. Laravel kiểm tra thêm điều kiện cùng cửa hàng, ca phù hợp với chức vụ, khoảng lịch không giao nhau và phạm vi người xử lý yêu cầu. `nhat_ky_hoat_dong.ten_bang` kết hợp `ban_ghi_id` nhận diện đối tượng của thao tác theo quy ước ứng dụng. Hai cột này có thể mô tả nhiều loại đối tượng và không tạo FK tới một bảng đích cố định.

## 3.2. Thiết kế cơ sở dữ liệu mức logic

### 3.2.1. Chuyển các thực thể thành quan hệ

Ký hiệu `[PK]` là khóa chính, `[FK]` là khóa ngoại. Quan hệ một–nhiều đặt FK ở phía nhiều. Liên kết tùy chọn dùng FK cho phép NULL. Liên kết tối đa một ở mỗi phía dùng FK duy nhất. Hai vai trò khác nhau với cùng bảng đích dùng các cột riêng, như lịch nguồn và lịch đích của đơn đổi ca. Bảng phân bổ dùng `cham_cong_id` vừa là PK vừa là FK, còn `bang_luong_id` là FK về phiếu lương. Cặp kỳ lương và nhân viên là khóa duy nhất của phiếu lương bên cạnh PK `id`.

**Bảng 3.3. Lược đồ quan hệ của các bảng nghiệp vụ**

| Thực thể | Lược đồ quan hệ |
| --- | --- |
| Vai trò | `VAI_TRO(id [PK], ten, slug, mo_ta, created_at, updated_at)` |
| Tài khoản | `TAI_KHOAN(id [PK], ten, email, email_verified_at, password, vai_tro_id [FK], remember_token, deleted_at, created_at, updated_at, session_version, dang_hoat_dong)` |
| Cửa hàng | `CUA_HANG(id [PK], ten, dia_chi, so_dien_thoai, email, ten_quan_ly, dang_hoat_dong, deleted_at, created_at, updated_at)` |
| Chức vụ | `CHUC_VU(id [PK], ten, ma, luong_co_ban, luong_theo_gio, mo_ta, dang_hoat_dong, deleted_at, created_at, updated_at)` |
| Nhân viên | `NHAN_VIEN(id [PK], tai_khoan_id [FK], cua_hang_id [FK], chuc_vu_id [FK], ma_nhan_vien, so_dien_thoai, dia_chi, ngay_sinh, ngay_vao_lam, dang_hoat_dong, deleted_at, created_at, updated_at, hinh_thuc_tra_luong)` |
| Ca làm | `CA_LAM_VIEC(id [PK], cua_hang_id [FK], chuc_vu_id [FK], ten, ma, gio_bat_dau, gio_ket_thuc, so_phut_nghi, dang_hoat_dong, deleted_at, created_at, updated_at)` |
| Lịch làm việc | `LICH_LAM_VIEC(id [PK], nhan_vien_id [FK], ca_lam_viec_id [FK], cua_hang_id [FK], ngay_lam_viec, gio_vao, gio_ra, trang_thai, ghi_chu, created_at, updated_at, phien_ban_cham_cong, yeu_cau_nghi_phep_huy_id [FK])` |
| Chấm công | `CHAM_CONG(id [PK], nhan_vien_id [FK], lich_lam_viec_id [FK], ca_lam_viec_id [FK], thoi_diem_vao, thoi_diem_ra, so_phut_di_muon, so_phut_ve_som, so_phut_tang_ca, trang_thai, ghi_chu, created_at, updated_at, bat_dau_du_kien, ket_thuc_du_kien, so_phut_nghi_du_kien, so_giay_lam_thuc_te, phien_ban)` |
| Đơn nghỉ phép | `YEU_CAU_NGHI_PHEP(id [PK], nhan_vien_id [FK], nguoi_duyet_id [FK], loai_nghi_phep, ngay_bat_dau, ngay_ket_thuc, tong_so_ngay, ly_do, trang_thai, ghi_chu_nguoi_duyet, deleted_at, created_at, updated_at, cua_hang_id [FK], thoi_diem_xu_ly, lich_su_lich_lam)` |
| Đơn đổi ca | `YEU_CAU_DOI_CA(id [PK], nhan_vien_gui_id [FK], nhan_vien_nhan_id [FK], lich_lam_viec_id [FK], nguoi_duyet_id [FK], ly_do, trang_thai, ghi_chu_nguoi_duyet, deleted_at, created_at, updated_at, cua_hang_id [FK], thoi_diem_xu_ly, lich_su_lich_lam, lich_dich_id [FK], phien_ban_dong_y, thoi_diem_phan_hoi)` |
| Kỳ lương | `KY_LUONG(id [PK], ten, ngay_bat_dau, ngay_ket_thuc, trang_thai, created_at, updated_at)` |
| Phiếu lương | `BANG_LUONG(id [PK], ky_luong_id [FK], nhan_vien_id [FK], luong_co_ban, tien_tang_ca, phu_cap, khau_tru, tong_luong, trang_thai, created_at, updated_at, cua_hang_id [FK], so_giay_lam_thuc_te, hinh_thuc_tra_luong, luong_theo_gio, dau_vao_tinh_luong, ma_bam_nguon)` |
| Chi tiết lương | `CHI_TIET_LUONG(id [PK], bang_luong_id [FK], mo_ta, so_tien, loai, created_at, updated_at)` |
| Phân bổ chấm công | `PHAN_BO_CHAM_CONG(cham_cong_id [PK] [FK], bang_luong_id [FK])` |
| Nhật ký thao tác | `NHAT_KY_HOAT_DONG(id [PK], tai_khoan_id [FK], hanh_dong, ten_bang, ban_ghi_id, gia_tri_cu, gia_tri_moi, dia_chi_ip, created_at, updated_at)` |
| Thông báo | `THONG_BAO(id [PK], tai_khoan_id [FK], tieu_de, noi_dung, loai, da_doc, url_hanh_dong, created_at, updated_at)` |

**Bảng 3.4. Lược đồ quan hệ của các bảng hạ tầng**

| Bảng | Lược đồ quan hệ |
| --- | --- |
| `migrations` | `MIGRATIONS(id [PK], migration, batch)` |
| `sessions` | `SESSIONS(id [PK], user_id, ip_address, user_agent, payload, last_activity)` |
| `password_reset_tokens` | `PASSWORD_RESET_TOKENS(email [PK], token, created_at)` |
| `cache` | `CACHE(key [PK], value, expiration)` |
| `cache_locks` | `CACHE_LOCKS(key [PK], owner, expiration)` |
| `jobs` | `JOBS(id [PK], queue, payload, attempts, reserved_at, available_at, created_at)` |
| `job_batches` | `JOB_BATCHES(id [PK], name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at)` |
| `failed_jobs` | `FAILED_JOBS(id [PK], uuid, connection, queue, payload, exception, failed_at)` |

### 3.2.2. Chuẩn hóa các quan hệ

**a. Dạng chuẩn thứ nhất (1NF)**

Mỗi hồ sơ có khóa xác định và các thuộc tính nghiệp vụ chính có giá trị đơn trên một dòng. Ví dụ, `chi_tiet_luong` lưu từng khoản bằng một dòng có `loai`, `mo_ta` và `so_tien`. Tương tự, mỗi lượt chấm công đưa vào một phiếu lương được ghi bằng một dòng phân bổ. Các cột JSON được lưu như một giá trị tài liệu trên mỗi dòng. Cấu trúc bên trong tài liệu có thể chứa các nhóm dữ liệu lặp và được phân tích riêng ở phần lưu trữ có chủ đích.

**b. Dạng chuẩn thứ hai (2NF)**

Khóa ứng viên phải xác định duy nhất một dòng và có số thuộc tính tối thiểu. Trong `nhan_vien`, `id`, `tai_khoan_id` và `ma_nhan_vien` đều là khóa ứng viên đơn vì được ràng buộc duy nhất và bắt buộc có giá trị. Trong `lich_lam_viec`, ngoài `id`, cặp `(nhan_vien_id, ngay_lam_viec)` là khóa ứng viên ghép. Chỉ biết nhân viên hoặc chỉ biết ngày chưa đủ để xác định `ca_lam_viec_id` và `trang_thai` của một lịch. Trong `bang_luong`, cặp `(ky_luong_id, nhan_vien_id)` xác định một phiếu. `tong_luong` và `trang_thai` thuộc về phiếu của nhân viên trong kỳ, nên không được xác định chỉ bởi một thành phần của khóa ghép. `cham_cong.lich_lam_viec_id` tuy duy nhất với giá trị khác NULL nhưng không là khóa ứng viên của toàn bảng vì cột cho phép NULL.

**c. Dạng chuẩn thứ ba (3NF)**

Việc tách danh mục giảm phụ thuộc bắc cầu. Nếu tên chức vụ được lưu trong hồ sơ nhân viên, sẽ xuất hiện chuỗi `nhan_vien.id → chuc_vu_id → chuc_vu.ten`. Trong lược đồ hiện tại, `nhan_vien` lưu `chuc_vu_id` và lấy tên từ `chuc_vu`. Tương tự, `tai_khoan.id → vai_tro_id → vai_tro.slug` được xử lý qua liên kết giữa tài khoản và danh mục vai trò. Các ví dụ này giải thích những phụ thuộc được xử lý khi thiết kế. Dữ liệu ngữ cảnh và bản chụp trong các quan hệ nghiệp vụ cần được đánh giá theo thời điểm ghi nhận, vì vậy các ví dụ không đủ để kết luận toàn bộ cơ sở dữ liệu đạt 3NF.

**d. Các trường hợp lưu trữ dữ liệu có chủ đích**

- `cham_cong` lưu `bat_dau_du_kien`, `ket_thuc_du_kien` và `so_phut_nghi_du_kien` để giữ khung giờ dự kiến dùng khi đối soát. Thời điểm vào, ra và số giây làm việc thực tế được lưu riêng. `DongHoChamCong` xử lý quy đổi theo cấu hình `Asia/Ho_Chi_Minh` và sử dụng UTC khi lưu thời điểm chấm công.
- `chuc_vu` chứa mức lương cấu hình. `nhan_vien.hinh_thuc_tra_luong` mô tả phương thức trả lương của nhân viên. Khi tính lương, `DauVaoTinhLuong` thu thập đầu vào và `LichSuCheDoLuong` hỗ trợ xác định mức lương theo lịch sử. Phiếu lương lưu `hinh_thuc_tra_luong`, `luong_theo_gio`, `so_giay_lam_thuc_te`, các khoản tiền và `tong_luong` dùng để đối chiếu kết quả theo kỳ.
- `bang_luong.dau_vao_tinh_luong` lưu bản chụp đầu vào, còn `ma_bam_nguon` dùng để đối chiếu phiên bản đầu vào lúc xác nhận. Phân bổ lưu riêng để khóa việc dùng lại cùng lượt chấm công cho phiếu khác.
- `nhat_ky_hoat_dong.gia_tri_cu` và `gia_tri_moi` lưu trạng thái trước và sau thao tác. `lich_su_lich_lam` trong hai bảng yêu cầu lưu lịch sử liên quan đến lịch làm. Trong bản SQL MariaDB, các trường này cùng `dau_vao_tinh_luong` dùng `longtext` với CHECK `json_valid(...)`. CHECK xác nhận cú pháp JSON. Cấu trúc và nội dung từng tài liệu do ứng dụng xử lý.

## 3.3. Sơ đồ ERD

ERD tổng thể thể hiện các thực thể nghiệp vụ. Sơ đồ thứ hai làm rõ tổ chức, phân công, chấm công và các vai trò của yêu cầu. Sơ đồ thứ ba tập trung vào kỳ lương, phiếu lương, chi tiết và nguồn chấm công được phân bổ. Các đường nối dùng FK và bội số ở Bảng 3.2.

> [Vị trí chèn Hình 3.1]

*Hình 3.1. Sơ đồ ERD tổng thể hệ thống.*

> [Vị trí chèn Hình 3.2]

*Hình 3.2. Sơ đồ ERD nhóm tài khoản, nhân sự, lịch làm việc và yêu cầu.*

> [Vị trí chèn Hình 3.3]

*Hình 3.3. Sơ đồ ERD nhóm quản lý tiền lương.*

## 3.4. Thiết kế cơ sở dữ liệu mức vật lý

Từ điển dữ liệu dựa trên DDL của `database/achoen_php.sql`, gồm **24 bảng và 222 cột**. Có 16 bảng nghiệp vụ và 8 bảng hạ tầng Laravel. Tệp SQL khai báo InnoDB và `utf8mb4_unicode_ci` cho các bảng. Ký hiệu “—” ở cột mặc định biểu thị DDL không khai báo DEFAULT. Các cột có `DEFAULT NULL` được ghi riêng. PK ghép hoặc UNIQUE ghép, nếu có, được ghi theo tập cột thay vì coi mỗi cột là duy nhất. FK không có mệnh đề hành động tường minh dùng hành vi mặc định của MariaDB, tức chặn thao tác làm mất tham chiếu.

**Bảng 3.5. Từ điển dữ liệu bảng `vai_tro`**

Danh mục vai trò dùng để phân quyền tài khoản. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `ten` | `varchar(255)` | Không | — | UNIQUE |
| `slug` | `varchar(255)` | Không | — | UNIQUE |
| `mo_ta` | `text` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |

Chỉ mục UNIQUE gồm `roles_name_unique(ten)`, `roles_slug_unique(slug)`.

**Bảng 3.6. Từ điển dữ liệu bảng `tai_khoan`**

Thông tin định danh, xác thực và trạng thái truy cập. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `ten` | `varchar(255)` | Không | — | — |
| `email` | `varchar(255)` | Không | — | UNIQUE |
| `email_verified_at` | `timestamp` | Có | `NULL` | — |
| `password` | `varchar(255)` | Không | — | — |
| `vai_tro_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `vai_tro.id` |
| `remember_token` | `varchar(100)` | Có | `NULL` | — |
| `deleted_at` | `timestamp` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |
| `session_version` | `bigint(20) unsigned` | Không | `0` | — |
| `dang_hoat_dong` | `tinyint(1)` | Không | `1` | — |

Chỉ mục UNIQUE gồm `users_email_unique(email)`.

Chỉ mục thường gồm `users_role_id_foreign(vai_tro_id)`.

**Bảng 3.7. Từ điển dữ liệu bảng `cua_hang`**

Địa điểm làm việc và đơn vị quản lý nhân sự. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `ten` | `varchar(255)` | Không | — | — |
| `dia_chi` | `varchar(255)` | Không | — | — |
| `so_dien_thoai` | `varchar(255)` | Không | — | — |
| `email` | `varchar(255)` | Có | `NULL` | — |
| `ten_quan_ly` | `varchar(255)` | Có | `NULL` | — |
| `dang_hoat_dong` | `tinyint(1)` | Không | `1` | — |
| `deleted_at` | `timestamp` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |

Chỉ mục thường gồm `stores_is_active_index(dang_hoat_dong)`.

**Bảng 3.8. Từ điển dữ liệu bảng `chuc_vu`**

Danh mục chức vụ và mức lương cấu hình. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `ten` | `varchar(255)` | Không | — | UNIQUE |
| `ma` | `varchar(255)` | Không | — | UNIQUE |
| `luong_co_ban` | `decimal(15,0)` | Không | `0` | — |
| `luong_theo_gio` | `decimal(15,0)` | Không | `0` | — |
| `mo_ta` | `text` | Có | `NULL` | — |
| `dang_hoat_dong` | `tinyint(1)` | Không | `1` | — |
| `deleted_at` | `timestamp` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |

Chỉ mục UNIQUE gồm `positions_name_unique(ten)`, `positions_code_unique(ma)`.

Chỉ mục thường gồm `positions_is_active_index(dang_hoat_dong)`.

**Bảng 3.9. Từ điển dữ liệu bảng `nhan_vien`**

Hồ sơ nhân viên liên kết với tài khoản, cửa hàng và chức vụ. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `tai_khoan_id` | `bigint(20) unsigned` | Không | — | FK → `tai_khoan.id` · `ON DELETE CASCADE` · UNIQUE |
| `cua_hang_id` | `bigint(20) unsigned` | Không | — | FK → `cua_hang.id` |
| `chuc_vu_id` | `bigint(20) unsigned` | Không | — | FK → `chuc_vu.id` |
| `ma_nhan_vien` | `varchar(255)` | Không | — | UNIQUE |
| `so_dien_thoai` | `varchar(255)` | Có | `NULL` | — |
| `dia_chi` | `varchar(255)` | Có | `NULL` | — |
| `ngay_sinh` | `date` | Có | `NULL` | — |
| `ngay_vao_lam` | `date` | Có | `NULL` | — |
| `dang_hoat_dong` | `tinyint(1)` | Không | `1` | — |
| `deleted_at` | `timestamp` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |
| `hinh_thuc_tra_luong` | `varchar(12)` | Có | `NULL` | — |

Chỉ mục UNIQUE gồm `employees_user_id_unique(tai_khoan_id)`, `employees_employee_code_unique(ma_nhan_vien)`.

Chỉ mục thường gồm `employees_position_id_foreign(chuc_vu_id)`, `employees_store_id_position_id_is_active_index(cua_hang_id, chuc_vu_id, dang_hoat_dong)`.

**Bảng 3.10. Từ điển dữ liệu bảng `ca_lam_viec`**

Mẫu khung giờ làm việc và thời gian nghỉ tại cửa hàng. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `cua_hang_id` | `bigint(20) unsigned` | Không | — | FK → `cua_hang.id` |
| `chuc_vu_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `chuc_vu.id` |
| `ten` | `varchar(255)` | Không | — | — |
| `ma` | `varchar(255)` | Không | — | UNIQUE |
| `gio_bat_dau` | `time` | Không | — | — |
| `gio_ket_thuc` | `time` | Không | — | — |
| `so_phut_nghi` | `int(10) unsigned` | Không | `0` | — |
| `dang_hoat_dong` | `tinyint(1)` | Không | `1` | — |
| `deleted_at` | `timestamp` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |

Chỉ mục UNIQUE gồm `shifts_code_unique(ma)`.

Chỉ mục thường gồm `shifts_position_id_foreign(chuc_vu_id)`, `shifts_store_id_is_active_index(cua_hang_id, dang_hoat_dong)`.

**Bảng 3.11. Từ điển dữ liệu bảng `lich_lam_viec`**

Phân công ca theo ngày, bao gồm lịch đã hủy. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `nhan_vien_id` | `bigint(20) unsigned` | Không | — | FK → `nhan_vien.id` · `ON DELETE CASCADE` |
| `ca_lam_viec_id` | `bigint(20) unsigned` | Không | — | FK → `ca_lam_viec.id` |
| `cua_hang_id` | `bigint(20) unsigned` | Không | — | FK → `cua_hang.id` |
| `ngay_lam_viec` | `date` | Không | — | — |
| `gio_vao` | `time` | Có | `NULL` | — |
| `gio_ra` | `time` | Có | `NULL` | — |
| `trang_thai` | `varchar(255)` | Không | `'scheduled'` | — |
| `ghi_chu` | `text` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |
| `phien_ban_cham_cong` | `bigint(20) unsigned` | Không | `0` | — |
| `yeu_cau_nghi_phep_huy_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `yeu_cau_nghi_phep.id` |

Chỉ mục UNIQUE gồm `work_schedules_employee_id_work_date_unique(nhan_vien_id, ngay_lam_viec)`.

Chỉ mục thường gồm `work_schedules_shift_id_foreign(ca_lam_viec_id)`, `work_schedules_store_id_work_date_shift_id_index(cua_hang_id, ngay_lam_viec, ca_lam_viec_id)`, `work_schedules_cancelled_by_leave_request_id_foreign(yeu_cau_nghi_phep_huy_id)`.

**Bảng 3.12. Từ điển dữ liệu bảng `cham_cong`**

Lượt ghi nhận giờ vào, giờ ra và số giây làm việc thực tế. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `nhan_vien_id` | `bigint(20) unsigned` | Không | — | FK → `nhan_vien.id` · `ON DELETE CASCADE` |
| `lich_lam_viec_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `lich_lam_viec.id` · `ON DELETE SET NULL` · UNIQUE |
| `ca_lam_viec_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `ca_lam_viec.id` · `ON DELETE SET NULL` |
| `thoi_diem_vao` | `datetime` | Có | `NULL` | — |
| `thoi_diem_ra` | `datetime` | Có | `NULL` | — |
| `so_phut_di_muon` | `int(10) unsigned` | Không | `0` | — |
| `so_phut_ve_som` | `int(10) unsigned` | Không | `0` | — |
| `so_phut_tang_ca` | `int(10) unsigned` | Không | `0` | — |
| `trang_thai` | `varchar(255)` | Không | `'present'` | — |
| `ghi_chu` | `text` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |
| `bat_dau_du_kien` | `datetime` | Có | `NULL` | — |
| `ket_thuc_du_kien` | `datetime` | Có | `NULL` | — |
| `so_phut_nghi_du_kien` | `smallint(5) unsigned` | Có | `NULL` | — |
| `so_giay_lam_thuc_te` | `int(10) unsigned` | Có | `NULL` | — |
| `phien_ban` | `int(10) unsigned` | Không | `0` | — |

Chỉ mục UNIQUE gồm `attendances_work_schedule_id_unique(lich_lam_viec_id)`.

Chỉ mục thường gồm `attendances_shift_id_foreign(ca_lam_viec_id)`, `attendances_employee_id_work_schedule_id_shift_id_index(nhan_vien_id, lich_lam_viec_id, ca_lam_viec_id)`, `attendance_employee_interval_index(nhan_vien_id, thoi_diem_ra, thoi_diem_vao)`.

**Bảng 3.13. Từ điển dữ liệu bảng `yeu_cau_nghi_phep`**

Hồ sơ xin nghỉ và kết quả xử lý. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `nhan_vien_id` | `bigint(20) unsigned` | Không | — | FK → `nhan_vien.id` · `ON DELETE CASCADE` |
| `nguoi_duyet_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `tai_khoan.id` · `ON DELETE SET NULL` |
| `loai_nghi_phep` | `varchar(255)` | Không | — | — |
| `ngay_bat_dau` | `date` | Không | — | — |
| `ngay_ket_thuc` | `date` | Không | — | — |
| `tong_so_ngay` | `int(10) unsigned` | Không | — | — |
| `ly_do` | `text` | Không | — | — |
| `trang_thai` | `varchar(255)` | Không | `'pending'` | — |
| `ghi_chu_nguoi_duyet` | `text` | Có | `NULL` | — |
| `deleted_at` | `timestamp` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |
| `cua_hang_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `cua_hang.id` |
| `thoi_diem_xu_ly` | `datetime` | Có | `NULL` | — |
| `lich_su_lich_lam` | `longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin` | Có | `NULL` | `CHECK (json_valid(`schedule_history`))` |

Chỉ mục thường gồm `leave_requests_approved_by_id_foreign(nguoi_duyet_id)`, `leave_requests_employee_id_status_index(nhan_vien_id, trang_thai)`, `leave_requests_store_id_status_index(cua_hang_id, trang_thai)`.

**Bảng 3.14. Từ điển dữ liệu bảng `yeu_cau_doi_ca`**

Hồ sơ đề nghị đổi lịch giữa hai nhân viên và kết quả xử lý. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `nhan_vien_gui_id` | `bigint(20) unsigned` | Không | — | FK → `nhan_vien.id` · `ON DELETE CASCADE` |
| `nhan_vien_nhan_id` | `bigint(20) unsigned` | Không | — | FK → `nhan_vien.id` · `ON DELETE CASCADE` |
| `lich_lam_viec_id` | `bigint(20) unsigned` | Không | — | FK → `lich_lam_viec.id` · `ON DELETE CASCADE` |
| `nguoi_duyet_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `tai_khoan.id` · `ON DELETE SET NULL` |
| `ly_do` | `text` | Không | — | — |
| `trang_thai` | `varchar(255)` | Không | `'pending'` | — |
| `ghi_chu_nguoi_duyet` | `text` | Có | `NULL` | — |
| `deleted_at` | `timestamp` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |
| `cua_hang_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `cua_hang.id` |
| `thoi_diem_xu_ly` | `datetime` | Có | `NULL` | — |
| `lich_su_lich_lam` | `longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin` | Có | `NULL` | `CHECK (json_valid(`schedule_history`))` |
| `lich_dich_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `lich_lam_viec.id` |
| `phien_ban_dong_y` | `varchar(64)` | Có | `NULL` | — |
| `thoi_diem_phan_hoi` | `datetime` | Có | `NULL` | — |

Chỉ mục thường gồm `shift_exchange_requests_to_employee_id_foreign(nhan_vien_nhan_id)`, `shift_exchange_requests_work_schedule_id_foreign(lich_lam_viec_id)`, `shift_exchange_requests_approved_by_id_foreign(nguoi_duyet_id)`, `ser_status_idx(nhan_vien_gui_id, nhan_vien_nhan_id, trang_thai)`, `shift_exchange_requests_store_id_status_index(cua_hang_id, trang_thai)`, `shift_exchange_requests_target_schedule_id_status_index(lich_dich_id, trang_thai)`.

**Bảng 3.15. Từ điển dữ liệu bảng `ky_luong`**

Khoảng thời gian tính lương và trạng thái xử lý kỳ. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `ten` | `varchar(255)` | Không | — | — |
| `ngay_bat_dau` | `date` | Không | — | — |
| `ngay_ket_thuc` | `date` | Không | — | — |
| `trang_thai` | `varchar(255)` | Không | `'open'` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |

**Bảng 3.16. Từ điển dữ liệu bảng `bang_luong`**

Kết quả tính lương của một nhân viên trong một kỳ. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `ky_luong_id` | `bigint(20) unsigned` | Không | — | FK → `ky_luong.id` · `ON DELETE CASCADE` |
| `nhan_vien_id` | `bigint(20) unsigned` | Không | — | FK → `nhan_vien.id` |
| `luong_co_ban` | `decimal(15,0)` | Không | `0` | — |
| `tien_tang_ca` | `decimal(15,0)` | Không | `0` | — |
| `phu_cap` | `decimal(15,0)` | Không | `0` | — |
| `khau_tru` | `decimal(15,0)` | Không | `0` | — |
| `tong_luong` | `decimal(15,0)` | Không | `0` | — |
| `trang_thai` | `varchar(255)` | Không | `'draft'` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |
| `cua_hang_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `cua_hang.id` |
| `so_giay_lam_thuc_te` | `bigint(20) unsigned` | Có | `NULL` | — |
| `hinh_thuc_tra_luong` | `varchar(12)` | Có | `NULL` | — |
| `luong_theo_gio` | `decimal(15,0)` | Có | `NULL` | — |
| `dau_vao_tinh_luong` | `longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin` | Có | `NULL` | `CHECK (json_valid(`calculation_inputs`))` |
| `ma_bam_nguon` | `varchar(64)` | Có | `NULL` | — |

Chỉ mục UNIQUE gồm `payrolls_payroll_period_id_employee_id_unique(ky_luong_id, nhan_vien_id)`.

Chỉ mục thường gồm `payrolls_employee_id_foreign(nhan_vien_id)`, `payrolls_payroll_period_id_status_index(ky_luong_id, trang_thai)`, `payrolls_store_id_foreign(cua_hang_id)`.

**Bảng 3.17. Từ điển dữ liệu bảng `chi_tiet_luong`**

Các khoản chi tiết gắn với phiếu lương. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `bang_luong_id` | `bigint(20) unsigned` | Không | — | FK → `bang_luong.id` · `ON DELETE CASCADE` |
| `mo_ta` | `varchar(255)` | Không | — | — |
| `so_tien` | `decimal(15,0)` | Không | — | — |
| `loai` | `varchar(255)` | Không | — | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |

Chỉ mục thường gồm `payroll_details_payroll_id_foreign(bang_luong_id)`.

**Bảng 3.18. Từ điển dữ liệu bảng `phan_bo_cham_cong`**

Ghi nhận lượt chấm công đã được phân bổ cho phiếu lương. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `cham_cong_id` | `bigint(20) unsigned` | Không | — | PK · FK → `cham_cong.id` |
| `bang_luong_id` | `bigint(20) unsigned` | Không | — | FK → `bang_luong.id` |

Chỉ mục thường gồm `payroll_attendance_allocations_payroll_id_foreign(bang_luong_id)`.

**Bảng 3.19. Từ điển dữ liệu bảng `nhat_ky_hoat_dong`**

Lưu thao tác, đối tượng và dữ liệu trước hoặc sau khi thay đổi. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `tai_khoan_id` | `bigint(20) unsigned` | Có | `NULL` | FK → `tai_khoan.id` · `ON DELETE SET NULL` |
| `hanh_dong` | `varchar(255)` | Không | — | — |
| `ten_bang` | `varchar(255)` | Không | — | — |
| `ban_ghi_id` | `bigint(20) unsigned` | Có | `NULL` | — |
| `gia_tri_cu` | `longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin` | Có | `NULL` | `CHECK (json_valid(`old_values`))` |
| `gia_tri_moi` | `longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin` | Có | `NULL` | `CHECK (json_valid(`new_values`))` |
| `dia_chi_ip` | `varchar(45)` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |

Chỉ mục thường gồm `audit_logs_user_id_created_at_table_name_index(tai_khoan_id, created_at, ten_bang)`, `audit_compensation_history(ten_bang, ban_ghi_id, hanh_dong, created_at)`.

**Bảng 3.20. Từ điển dữ liệu bảng `thong_bao`**

Lưu bản ghi thông báo định danh theo tài khoản người nhận. Nhóm nghiệp vụ.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `tai_khoan_id` | `bigint(20) unsigned` | Không | — | FK → `tai_khoan.id` · `ON DELETE CASCADE` |
| `tieu_de` | `varchar(255)` | Không | — | — |
| `noi_dung` | `text` | Không | — | — |
| `loai` | `varchar(255)` | Không | `'info'` | — |
| `da_doc` | `tinyint(1)` | Không | `0` | — |
| `url_hanh_dong` | `varchar(255)` | Có | `NULL` | — |
| `created_at` | `timestamp` | Có | `NULL` | — |
| `updated_at` | `timestamp` | Có | `NULL` | — |

Chỉ mục thường gồm `notifications_user_id_is_read_index(tai_khoan_id, da_doc)`.

**Bảng 3.21. Từ điển dữ liệu bảng `migrations`**

Theo dõi tên migration và đợt đã thực hiện. Nhóm hạ tầng Laravel.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `int(10) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `migration` | `varchar(255)` | Không | — | — |
| `batch` | `int(11)` | Không | — | — |

**Bảng 3.22. Từ điển dữ liệu bảng `sessions`**

Lưu phiên khi sử dụng trình điều khiển session cơ sở dữ liệu. Nhóm hạ tầng Laravel.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `varchar(255)` | Không | — | PK |
| `user_id` | `bigint(20) unsigned` | Có | `NULL` | — |
| `ip_address` | `varchar(45)` | Có | `NULL` | — |
| `user_agent` | `text` | Có | `NULL` | — |
| `payload` | `longtext` | Không | — | — |
| `last_activity` | `int(11)` | Không | — | — |

Chỉ mục thường gồm `sessions_user_id_index(user_id)`, `sessions_last_activity_index(last_activity)`.

**Bảng 3.23. Từ điển dữ liệu bảng `password_reset_tokens`**

Lưu mã đặt lại mật khẩu theo email. Nhóm hạ tầng Laravel.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `email` | `varchar(255)` | Không | — | PK |
| `token` | `varchar(255)` | Không | — | — |
| `created_at` | `timestamp` | Có | `NULL` | — |

**Bảng 3.24. Từ điển dữ liệu bảng `cache`**

Lưu giá trị bộ nhớ đệm và thời điểm hết hạn. Nhóm hạ tầng Laravel.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `key` | `varchar(255)` | Không | — | PK |
| `value` | `mediumtext` | Không | — | — |
| `expiration` | `bigint(20)` | Không | — | — |

Chỉ mục thường gồm `cache_expiration_index(expiration)`.

**Bảng 3.25. Từ điển dữ liệu bảng `cache_locks`**

Lưu quyền sở hữu và thời hạn khóa của bộ nhớ đệm. Nhóm hạ tầng Laravel.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `key` | `varchar(255)` | Không | — | PK |
| `owner` | `varchar(255)` | Không | — | — |
| `expiration` | `bigint(20)` | Không | — | — |

Chỉ mục thường gồm `cache_locks_expiration_index(expiration)`.

**Bảng 3.26. Từ điển dữ liệu bảng `jobs`**

Lưu công việc chờ xử lý khi sử dụng hàng đợi cơ sở dữ liệu. Nhóm hạ tầng Laravel.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `queue` | `varchar(255)` | Không | — | — |
| `payload` | `longtext` | Không | — | — |
| `attempts` | `smallint(5) unsigned` | Không | — | — |
| `reserved_at` | `int(10) unsigned` | Có | `NULL` | — |
| `available_at` | `int(10) unsigned` | Không | — | — |
| `created_at` | `int(10) unsigned` | Không | — | — |

Chỉ mục thường gồm `jobs_queue_index(queue)`.

**Bảng 3.27. Từ điển dữ liệu bảng `job_batches`**

Lưu trạng thái và thống kê của từng lô công việc. Nhóm hạ tầng Laravel.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `varchar(255)` | Không | — | PK |
| `name` | `varchar(255)` | Không | — | — |
| `total_jobs` | `int(11)` | Không | — | — |
| `pending_jobs` | `int(11)` | Không | — | — |
| `failed_jobs` | `int(11)` | Không | — | — |
| `failed_job_ids` | `longtext` | Không | — | — |
| `options` | `mediumtext` | Có | `NULL` | — |
| `cancelled_at` | `int(11)` | Có | `NULL` | — |
| `created_at` | `int(11)` | Không | — | — |
| `finished_at` | `int(11)` | Có | `NULL` | — |

**Bảng 3.28. Từ điển dữ liệu bảng `failed_jobs`**

Lưu thông tin công việc hàng đợi thực hiện thất bại. Nhóm hạ tầng Laravel.

| Cột | Kiểu dữ liệu | NULL | Mặc định | Khóa và ràng buộc |
| --- | --- | --- | --- | --- |
| `id` | `bigint(20) unsigned` | Không | — | PK · `AUTO_INCREMENT` |
| `uuid` | `varchar(255)` | Không | — | UNIQUE |
| `connection` | `varchar(255)` | Không | — | — |
| `queue` | `varchar(255)` | Không | — | — |
| `payload` | `longtext` | Không | — | — |
| `exception` | `longtext` | Không | — | — |
| `failed_at` | `timestamp` | Không | `current_timestamp()` | — |

Chỉ mục UNIQUE gồm `failed_jobs_uuid_unique(uuid)`.

Chỉ mục thường gồm `failed_jobs_connection_queue_failed_at_index(connection, queue, failed_at)`.

## 3.5. Triển khai cơ sở dữ liệu bằng MariaDB

### 3.5.1. Khởi tạo cơ sở dữ liệu

Dự án sử dụng MariaDB 10.4.32 theo cấu hình XAMPP được mô tả trong README. MariaDB là hệ quản trị cơ sở dữ liệu, còn `mysql` là trình điều khiển kết nối Laravel dùng với extension `pdo_mysql`. Tệp `.env.example` cấu hình `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306` và `DB_DATABASE=achoen_php`. Thông tin xác thực được cấu hình riêng ở môi trường triển khai. Cấu hình mẫu sử dụng session dạng tệp, bộ nhớ đệm cơ sở dữ liệu và hàng đợi đồng bộ.

```sql
CREATE DATABASE achoen_php
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

> [Vị trí chèn Hình 3.4]

*Hình 3.4. Quy trình khởi tạo cơ sở dữ liệu.*

### 3.5.2. Triển khai bằng tệp SQL

Trong phpMyAdmin, chọn cơ sở dữ liệu trống `achoen_php`, mở chức năng **Nhập** và chọn `database/achoen_php.sql`. Tệp chứa cấu trúc bảng, dữ liệu mẫu tổng hợp và bản ghi migration cơ sở. Sau khi nhập, làm mới danh sách bảng để kiểm tra cấu trúc. Đây là một phương án khởi tạo độc lập. Lần triển khai bằng migration và seeder sử dụng một cơ sở dữ liệu trống riêng.

> [Vị trí chèn Hình 3.5]

*Hình 3.5. Giao diện cơ sở dữ liệu sau khi triển khai.*

### 3.5.3. Triển khai bằng Migration và Seeder

Từ thư mục gốc dự án, sử dụng PHP của môi trường XAMPP có extension `pdo_mysql` để chạy Artisan sau khi cài đặt thư viện Composer, cấu hình môi trường và tạo khóa ứng dụng.

```bash
php laravel-app/artisan key:generate
php laravel-app/artisan migrate --seed
php laravel-app/artisan migrate:status
```

Laravel tạo bảng `migrations`. Migration cơ sở tạo trực tiếp các bảng nghiệp vụ tiếng Việt và các bảng hạ tầng còn lại theo thứ tự khóa ngoại. `DatabaseSeeder` chỉ cho phép dữ liệu mẫu khi môi trường là `local`, máy chủ kết nối là `localhost` hoặc `127.0.0.1` và tên cơ sở dữ liệu là `achoen_php`. Seeder tạo dữ liệu tài khoản, tổ chức và nhân sự, sau đó gọi `DuLieuMauLichLamSeeder` và `DuLieuMauYeuCauLuongSeeder` để bổ sung dữ liệu nghiệp vụ.

> [Vị trí chèn Hình 3.6]

*Hình 3.6. Kết quả thực hiện Migration và Seeder.*

### 3.5.4. Kiểm tra kết quả triển khai

Kiểm tra phiên bản máy chủ, số bảng, số cột và số FK bằng các truy vấn sau. Cấu trúc đối chiếu có **24 bảng, 222 cột và 30 FK**. Có thể xem câu lệnh tạo bảng với `SHOW CREATE TABLE` và đối chiếu khóa ngoại, quy tắc xóa hoặc cập nhật qua `information_schema.REFERENTIAL_CONSTRAINTS`. [Tài liệu MariaDB về SHOW CREATE TABLE](https://mariadb.com/docs/server/reference/sql-statements/administrative-sql-statements/show/show-create-table)

```sql
SELECT VERSION();
SELECT COUNT(*) AS so_bang FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'achoen_php' AND TABLE_TYPE = 'BASE TABLE';
SELECT COUNT(*) AS so_cot FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = 'achoen_php';
SELECT COUNT(*) AS so_fk FROM information_schema.REFERENTIAL_CONSTRAINTS
WHERE CONSTRAINT_SCHEMA = 'achoen_php';
SHOW CREATE TABLE achoen_php.cham_cong;
SHOW CREATE TABLE achoen_php.phan_bo_cham_cong;
```

Đối với phương án migration và seeder, `migrate:trang_thai` cho biết các migration đã được ghi nhận. Kiểm tra bổ sung bằng cách xác nhận có các bản ghi mẫu trong bảng vai trò, lịch làm việc hoặc kỳ lương.

## 3.6. Ràng buộc toàn vẹn dữ liệu

**Toàn vẹn thực thể.** Mỗi bảng có PK để nhận diện duy nhất một dòng. Ví dụ, `nhan_vien.id` tự tăng và `nhan_vien.ma_nhan_vien` có UNIQUE. `lich_lam_viec` dùng UNIQUE ghép `(nhan_vien_id, ngay_lam_viec)`. `phan_bo_cham_cong.cham_cong_id` làm PK, nên cùng một lượt chấm công chỉ được phân bổ một lần.

**Toàn vẹn tham chiếu.** FK duy trì liên kết giữa các bản ghi. Ví dụ, khi xóa vật lý lịch làm, `cham_cong.lich_lam_viec_id` được đặt NULL. Khi xóa vật lý phiếu lương, các dòng chi tiết bị xóa theo CASCADE, với điều kiện các ràng buộc khác cho phép xóa phiếu. Phân bổ còn tham chiếu sẽ chặn xóa phiếu hoặc lượt chấm công. Thao tác xóa mềm qua Eloquent cập nhật `deleted_at`, vì thế không kích hoạt hành động ON DELETE.

**Toàn vẹn miền giá trị.** MariaDB áp dụng kiểu dữ liệu, NULL, DEFAULT và CHECK nêu trong từ điển. Ví dụ, `so_giay_lam_thuc_te` là số nguyên không dấu và có thể NULL, còn `bang_luong.dau_vao_tinh_luong` có CHECK kiểm tra JSON. Giá trị mặc định `pending` của trạng thái yêu cầu chỉ khởi tạo dữ liệu. Tập trạng thái và quy tắc chuyển trạng thái được Laravel kiểm tra.

**Ràng buộc nghiệp vụ.** `QuyTacPhanCa` kiểm tra khoảng ca giao nhau, kể cả ca qua đêm, và đối chiếu với kỳ nghỉ đã duyệt. `DieuKhienLichLamViec` kiểm tra cửa hàng và tình trạng hoạt động của nhân viên, ca làm khi phân công. `DichVuChamCong` xác thực khoảng giờ điều chỉnh, thứ tự vào và ra, quyền thao tác và dữ liệu lịch. Với đổi ca, `XuLyYeuCauNhanSu` kiểm tra hai lịch, hai nhân viên, trạng thái phản hồi và điều kiện phân công trước khi cập nhật lịch. Các điều kiện liên bảng này được thực thi trong ứng dụng.

**Tính nhất quán của giao dịch.** Laravel dùng `DB::transaction()` và `lockForUpdate()` ở các thao tác phân công, chấm công, duyệt yêu cầu và xác nhận lương. Ví dụ, khi xác nhận lương, `DieuKhienBangLuong` khóa kỳ lương, nhân viên và phiếu lương, kiểm tra đầu vào, ghi phân bổ và cập nhật trạng thái trong cùng giao dịch. PK của bảng phân bổ là lớp bảo vệ ở cơ sở dữ liệu khi có các thao tác đồng thời. Nếu giao dịch phát sinh lỗi, các thay đổi của giao dịch được hoàn tác.
