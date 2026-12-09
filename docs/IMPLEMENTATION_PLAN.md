# IMPLEMENTATION_PLAN.md — Kế hoạch triển khai 7 Phase

## Trạng thái hiện tại

**Đã nghiệm thu Phase 5.** Phase 4C.1 đã qua review độc lập. Mốc kiểm tra build và phụ thuộc dùng baseline `ef6e1a8`.

| Phase | Tên | Trạng thái | Ghi chú |
|-------|-----|-----------|---------|
| Phase 1 | Project Initialization | **HOÀN TẤT** | Khởi tạo repo, Docker, Next.js, Laravel |
| Phase 2 | Foundation | **HOÀN TẤT** | DB schema, Auth, RBAC, Design system, Layout |
| Phase 3 | Core Management | **HOÀN TẤT** | Quản lý nhân viên, cửa hàng và chức vụ (`cff8470`) |
| Phase 4 | Workforce Management | **HOÀN TẤT ĐẾN 4C.1** | Ca làm, lịch, chấm công, nghỉ phép và đổi ca. Kéo thả lịch vẫn còn trong kế hoạch. |
| Pre-Phase 5 | Repository và build | **HOÀN TẤT** | Dọn tệp sinh tự động (`cc3f638`), ổn định build và dọn phụ thuộc frontend (`ef6e1a8`) |
| Phase 5 | Payroll and Reports | **HOÀN TẤT** | F09, F10 và F17 |
| Phase 6 | Employee Portal | Đã có một phần từ các phase trước | Có hồ sơ, lịch cá nhân, chấm công và nghỉ phép. Bảng lương cá nhân đã được nghiệm thu trong Phase 5. |
| Phase 7 | Testing and Deployment | Chưa bắt đầu đợt nghiệm thu | Đã có kiểm thử và xác minh build theo từng phase. Nghiệm thu và triển khai tổng thể còn lại. |

## Phase 1 — Project Initialization (Chi tiết)

### Mục tiêu
Thiết lập cơ sở hạ tầng, cấu trúc repository, container dev, và scaffold hai dự án frontend/backend.

### Công việc
1. [x] Tạo cấu trúc thư mục: `frontend/`, `backend/`, `docs/`
2. [x] Tạo `docker-compose.yml`: MySQL 8.0, Redis, Mailhog, phpMyAdmin
3. [x] Tạo `.gitignore` cho Next.js + Laravel + Docker
4. [x] Tạo `README.md` với hướng dẫn cài đặt và tài khoản demo
5. [x] Tạo `docs/REQUIREMENTS.md` — ánh xạ F01–F17
6. [x] Tạo `docs/IMPLEMENTATION_PLAN.md` — theo dõi tiến độ
7. [x] Tạo `docs/architecture.md` — kiến trúc hệ thống
8. [x] Tạo `docs/database.md` — ERD Mermaid, thiết kế CSDL
9. [x] Khởi tạo Next.js (App Router, TypeScript, Tailwind, shadcn/ui)
10. [x] Khởi tạo Laravel (Sanctum, RBAC, MySQL)
11. [x] Commit lần đầu

### Kiểm tra điểm dừng (Checkpoint)
Sau khi xong Phase 1, dừng lại để người dùng kiểm tra và xác nhận trước khi sang Phase 2.

## Phase 2 — Foundation (HOÀN TẤT)

### Công việc
- [x] Tạo migrations cho tất cả 14 bảng + pivot tables
- [x] Tạo Eloquent Models với relationships
- [x] Tạo factories và seeders (5 cửa hàng, 50 nhân viên, 3 vai trò, 15 ca làm)
- [x] Xác thực Laravel Sanctum (login, logout, get user, change password)
- [x] Middleware RBAC (EnsureRole, CheckStoreAccess)
- [x] CORS configuration cho frontend domain
- [x] Rate limiting cho login
- [x] Design system shadcn/ui: Button, Input, Card, Badge, Skeleton, Toast, Dialog, DropdownMenu
- [x] Layout dashboard: Sidebar (thu gọn), Topbar, dark mode, responsive
- [x] Trang đăng nhập với validation Zod + React Hook Form
- [x] Trang đổi mật khẩu
- [x] Trang unauthorized
- [x] Dashboard hiển thị trạng thái "chưa có dữ liệu" cho các tính năng chưa triển khai
- [x] Middleware auth Next.js (redirect login/dashboard)
- [x] Kết nối frontend ↔ backend qua axios + cookie-based session

### Kiểm tra điểm dừng (Checkpoint)
Sau khi xong Phase 2, dừng lại để người dùng kiểm tra giao diện và chức năng trước khi sang Phase 3.

## Phase 3 — Core Management (HOÀN TẤT)

- F02: Employee Management (CRUD, soft delete, tìm kiếm lọc)
- F03: Store Management (CRUD, danh sách nhân viên theo cửa hàng)
- F04: Position Management (CRUD, mức lương cơ bản/giờ)

## Phase 4 — Workforce Management

- [x] Phase 4A (`eb79b3a`). Quản lý ca làm và phân công lịch qua biểu mẫu trên FullCalendar (F05, F06).
- [x] Phase 4B (`8bec45b`). Chấm công vào/ra, lịch sử và tính giờ (F07). Các mốc 4B.1–4B.2 bổ sung kiểm tra tính toàn vẹn, xử lý đồng thời và đối soát giờ chồng lấn.
- [x] Phase 4C (`c2e3929`). Yêu cầu và phê duyệt nghỉ phép, đổi ca và cập nhật lịch sau khi duyệt (F08, F12).
- [x] Phase 4C.1 (`9e4f0b5`). Bổ sung kiểm tra xung đột giữa nghỉ phép và chấm công. Đã qua review độc lập.
- [ ] Kéo thả để đổi lịch trên FullCalendar (F06).

## Pre-Phase 5 — Repository và build (HOÀN TẤT)

- [x] Gỡ 13 tệp sinh tự động trong `.next` ở thư mục gốc khỏi Git, cập nhật quy tắc bỏ qua và dọn cache (`cc3f638`). Bộ kiểm thử backend mặc định đạt 80/80 trên SQLite in-memory.
- [x] Dùng chung Tailwind PostCSS cho Turbopack và Webpack, bỏ các phụ thuộc trực tiếp FullCalendar 6 dư thừa (`ef6e1a8`). Cả hai bản build production, TypeScript, ESLint, kiểm thử cache và kiểm thử lịch trên Chromium đều đạt.

## Phase 5 — Payroll and Reports

- F09: Payroll (kỳ lương, tổng hợp, Draft/Confirmed/Paid). Dùng điều kiện chung `AttendanceClock::applyPayrollEligibility()` trước khi tổng hợp giờ thực tế. Loại bỏ bản ghi còn cần đối soát, bao gồm khoảng giờ thực tế giao với kỳ nghỉ đã duyệt, ngay cả khi kỳ nghỉ ở cửa hàng khác hoặc ngoài kỳ truy vấn.
- F10: Báo cáo có khoảng lọc, phạm vi cửa hàng, biểu đồ ca và chấm công, thống kê nghỉ phép và tiền lương theo trạng thái. Dashboard bổ sung ca hoàn tất có giờ vào đúng hạn.
- F17: Nhân viên xem bảng lương đã xác nhận hoặc thanh toán của mình.
- [Quy tắc lương](REQUIREMENTS.md#phase-5--tính-lương-và-báo-cáo) và [API Phase 5](payroll-api.md) ghi rõ dữ liệu nguồn, đối soát và thao tác được phép.
- Đã kiểm tra Laravel, rollback và áp dụng lại migration trên MySQL 8, các ca tranh chấp khi xác nhận, Webpack production và ba vai trò trong Chromium. Quản lý xem báo cáo vận hành theo cửa hàng; admin quản lý lương và xem báo cáo tài chính.

## Phase 6 — Employee Portal

- [x] F13 — Xem và cập nhật hồ sơ cá nhân.
- [x] F14 — Xem lịch làm việc cá nhân.
- [x] F15 — Chấm công cá nhân (check-in/out).
- [x] F16 — Gửi và theo dõi yêu cầu nghỉ phép.
- [x] F17 — Xem bảng lương cá nhân đã xác nhận hoặc thanh toán, triển khai trong Phase 5.

## Phase 7 — Testing and Deployment

- Unit tests, Feature tests, API tests, Authorization tests
- Responsive UI testing (desktop, tablet, mobile)
- Build verification (Next.js build, Laravel optimize)
- Hoàn thiện tài liệu
