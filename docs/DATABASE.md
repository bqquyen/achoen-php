# Cơ sở dữ liệu A Choén HRM

Đồ án dùng MariaDB, InnoDB và utf8mb4. Migrations trong `laravel-app/database/migrations` quản lý schema. `database/achoen_php.sql` chứa schema, sổ migration và dữ liệu tổng hợp cho cài đặt mới.

Schema gồm 16 bảng nghiệp vụ dùng tên tiếng Việt không dấu và 8 bảng hạ tầng Laravel. Trên cơ sở dữ liệu trống, Laravel tạo bảng `migrations` và migration cơ sở tạo 23 bảng còn lại theo thứ tự khóa ngoại. Phương án nhập SQL tạo cùng cấu trúc và có sẵn bản ghi migration cơ sở. Thực hiện một trong hai phương án trên cơ sở dữ liệu trống. [Tài liệu bảo trì](maintenance/VERIFICATION.md)

| Nhóm | Bảng |
| --- | --- |
| Tài khoản và tổ chức | `vai_tro`, `tai_khoan`, `nhan_vien`, `cua_hang`, `chuc_vu` |
| Ca làm và yêu cầu | `ca_lam_viec`, `lich_lam_viec`, `cham_cong`, `yeu_cau_nghi_phep`, `yeu_cau_doi_ca` |
| Tính lương | `ky_luong`, `bang_luong`, `chi_tiet_luong`, `phan_bo_cham_cong` |
| Nhật ký và thông báo | `nhat_ky_hoat_dong`, `thong_bao` |
| Hạ tầng Laravel | `migrations`, `sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |

Các bảng hạ tầng mặc định vẫn được migrations quản lý. Runtime local lưu session vào file, dùng database cache cho bộ đếm giới hạn truy cập, chạy queue đồng bộ và hiển thị phản hồi trong ứng dụng.

## Ràng buộc nghiệp vụ

- Mỗi nhân viên liên kết một tài khoản. Email, mã nhân viên và mã ca có chỉ mục duy nhất tương ứng.
- `lich_lam_viec` giữ một lịch mỗi nhân viên mỗi ngày, kể cả khi lịch được hủy. Quy tắc chồng giờ xét cả đoạn ca qua đêm.
- `cham_cong.lich_lam_viec_id` duy nhất cho mỗi lượt đã liên kết. Kết quả dùng giờ UTC và hiển thị theo giờ Việt Nam.
- Bảng lương duy nhất cho cặp kỳ lương và nhân viên. Khóa chính `phan_bo_cham_cong.cham_cong_id` giữ một lượt chấm công cho tối đa một phiếu. Việc xác nhận đồng thời kiểm tra và lưu bản chụp.
- Các hồ sơ nghiệp vụ liên kết qua khóa ngoại. Phạm vi quyền cửa hàng và chủ sở hữu được kiểm tra trong Laravel, cùng các khóa giao dịch khi duyệt hoặc đối soát.
