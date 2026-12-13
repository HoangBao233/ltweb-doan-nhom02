# ClassQuiz — Hệ thống Thi trắc nghiệm trực tuyến (Đề tài LTW11)

Đồ án học phần **Thiết kế và Lập trình Web** — Học kỳ 1, năm học 2026–2027  
**Khoa Toán – Tin, Trường Đại học Sư phạm – Đại học Đà Nẵng** | **Nhóm 02**  
**Địa chỉ bản triển khai (Hosting):** https://classquiz-nhom02.free.nf

---

## 1. Phân công thành viên Nhóm 02

| STT | Họ và tên | MSSV | Vai trò & Phần phụ trách chính (LTW11) |
|:---:|---|---|---|
| 1 | **Lê Hoàng Bảo** | `3120124003` | Nhóm trưởng • Điều phối nhóm, Phòng thi trắc nghiệm thời gian thực (đồng hồ server, tự lưu đáp án `fetch`, tự thu bài/chấm điểm), Ngân hàng câu hỏi & Nhập CSV, Quản lý bài kiểm tra ma trận đề & KaTeX nội bộ, Lọc/phân trang Trang chủ & phân quyền lớp, CRUD quản trị, Hồ sơ & Cài đặt tài khoản |
| 2 | **Nguyễn Tiến Thịnh** | `3120222126` | Footer & các trang thông tin tĩnh, Phân tích khảo thí & Thống kê phổ điểm (`GROUP BY` theo khoảng ngày, 5 ngưỡng học lực, biểu đồ SVG thuần chuẩn CSP, phân tích độ khó/độ phân biệt `D`/phương án nhiễu, xuất bảng điểm CSV), Đóng gói triển khai Docker (`Dockerfile`, `docker-compose.yml`) |
| 3 | **Nguyễn Cảnh Tấn** | `3120124027` | Khung dự án Laravel 12, Giao diện Header, Favicon, khử `?i=1` & Tìm kiếm học phần có dấu/không dấu, Quản lý tài liệu bài học linh hoạt, Nhập CSV tài khoản & mở lớp tự động, Khóa chặt khung giờ thi, Cấu hình Gmail SMTP mã hóa, REST API Học phần (`GET`/`POST`/`DELETE`), Bảo mật CSP, kiểm thử & triển khai tự động InfinityFree |
| 4 | **Lê Thị Xuân Châu** | `3120124006` | Thiết kế & chuẩn hóa CSDL chuẩn 3NF (`database/schema.sql`, migrations, `UNIQUE`/`CHECK`/chỉ mục, dữ liệu mẫu), Tách biệt tên đăng nhập với email khôi phục, Giao diện Đăng nhập, chống brute-force HTTP `429`, Chức năng Quên mật khẩu & Đặt lại mật khẩu |

---

## 2. Yêu cầu môi trường & Cài đặt nhanh

- **Framework & Nền tảng:** **Laravel 12** (`12.77.0`), **PHP** `>= 8.2`, **Composer**, **MySQL / MariaDB** (khuyến nghị XAMPP).
- Cấu hình `.env` từ `.env.example` (mặc định DB MySQL `ltweb_nhom02` hoặc SQLite khi kiểm thử):

```powershell
composer install
copy .env.example .env
php artisan key:generate
```

- Tạo bảng và nạp dữ liệu mẫu bằng Laravel Migrations & Seeder (hoặc nhập trực tiếp [database/schema.sql](file:///c:/xampp/htdocs/ltweb-doan-nhom02/database/schema.sql)):

```powershell
php artisan migrate:fresh --seed
```

- Chạy ứng dụng:
  - **Bản triển khai trực tuyến (Hosting HTTPS):** `https://classquiz-nhom02.free.nf`
  - **Apache XAMPP:** truy cập `http://localhost/ltweb-doan-nhom02/`
  - **Laravel Dev Server:** chạy `php artisan serve` rồi truy cập `http://127.0.0.1:8000`
  - **Docker Compose (không cần cài sẵn PHP/MySQL/XAMPP):**
    ```bash
    docker compose up -d --build
    ```
    Hệ thống tự động dựng **PHP 8.4 + Apache** và **MySQL 8.0**, tự tạo bảng và nạp dữ liệu mẫu ở lần đầu khởi chạy → truy cập `http://localhost:8080` (tắt bằng `docker compose down`).

---

## 3. Tài khoản mẫu kiểm thử (`DatabaseSeeder`)

Tất cả tài khoản mẫu dùng chung mật khẩu: `matkhau123` (quản trị viên cấp tài khoản, không mở tự đăng ký).

| Vai trò | Tên tài khoản | Mã số | Email khôi phục | Họ tên |
|---|---|---|---|---|
| **Quản trị viên** | `admin` | `QT001` | `admin.classquiz@ued.vn` | Quản trị viên Hệ thống |
| **Giảng viên** | `gv` | `GV001` | `gv.toantin@ued.vn` | Giảng viên Khoa Toán - Tin |
| **Sinh viên** | `bao` | `3120124003` | `bao.le@ued.vn` | Lê Hoàng Bảo |
| **Sinh viên** | `chau` | `3120124006` | `chau.xuanchau@ued.vn` | Lê Thị Xuân Châu |
| **Sinh viên** | `tan` | `3120124027` | `tan.recovery@ued.vn` | Nguyễn Cảnh Tấn |
| **Sinh viên** | `thinh` | `3120222126` | `thinh.nguyen@ued.vn` | Nguyễn Tiến Thịnh |

---

## 4. Kiến trúc, CSDL & Bảo mật

- **Cơ sở dữ liệu chuẩn 3NF:** Gồm **16 bảng** định nghĩa trong `database/schema.sql` (`nguoi_dung`, `dang_nhap_sai`, `hoc_phan`, `chuong`, `cau_hoi`, `lua_chon`, `lop`, `lop_sinh_vien`, `bai_kiem_tra`, `ma_tran`, `bai_lam`, `chi_tiet_bai_lam`, `tai_lieu` cùng 3 bảng hệ thống `password_reset_tokens`, `cache`, `cache_locks`), đầy đủ khóa ngoại, `UNIQUE`, `CHECK` và chỉ mục.
- **Bảo mật:**
  - Mật khẩu băm bằng Bcrypt (`Hash::make` / `Hash::check`).
  - Bảo vệ mọi biểu mẫu bằng CSRF token (`@csrf`), chống brute-force đăng nhập (HTTP `429`), phân quyền `quan_tri` / `giang_vien` / `sinh_vien` qua middleware `role`, chống IDOR ở phòng thi và thao tác bài kiểm tra.
  - Áp dụng Security Headers (`Content-Security-Policy` không dùng inline script/style, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`).

---

## 5. Các tuyến đường chính (Web & REST API)

### Tuyến Web chính
- **Trang chủ & Tìm kiếm học phần (có dấu / không dấu):** `GET /`
- **Chi tiết học phần / Tài liệu chương:** `GET /hoc-phan/{slug}`, `GET /hoc-phan/{slug}/tai-lieu/chuong-{thuTu}`
- **Trang thông tin:** `GET /ve-chung-toi`, `GET /dieu-khoan`, `GET /chinh-sach-bao-mat`
- **Xác thực & Khôi phục mật khẩu:** `GET|POST /dang-nhap`, `GET|POST /quen-mat-khau`, `GET /dat-lai-mat-khau/{token}`, `POST /dang-xuat` (`GET /dang-xuat` trả `405`)
- **Phòng thi Sinh viên:** `GET /bai-kiem-tra/{baiKiemTra}`, `POST /bai-kiem-tra/{baiKiemTra}/bat-dau`, `GET /bai-lam/{baiLam}`, `POST /bai-lam/{baiLam}/luu-dap-an`, `POST /bai-lam/{baiLam}/nop-bai`, `GET /bai-lam/{baiLam}/ket-qua`
- **Tài khoản & Giảng dạy:** `GET /tai-khoan/ho-so`, `GET /tai-khoan/cai-dat`, `GET /tai-khoan/lich-su-lam-bai`, `GET /tai-khoan/quan-ly-bai-kiem-tra`, `GET /tai-khoan/ngan-hang-cau-hoi`, `GET /tai-khoan/tai-lieu`, `GET /tai-khoan/thong-ke`, `GET /tai-khoan/bai-kiem-tra/{baiKiemTra}/thong-ke`, `GET /tai-khoan/bai-kiem-tra/{baiKiemTra}/xuat-csv`, `GET /tai-khoan/quan-tri`

### REST API Học phần (`routes/api.php`)
- `GET /api/hoc-phan?q=...` — Danh sách học phần (hỗ trợ tìm có dấu / không dấu)
- `GET /api/hoc-phan/{id}` — Chi tiết học phần, các chương và bài kiểm tra công bố (`400` / `404`)
- `POST /api/hoc-phan` — Tạo học phần mới (yêu cầu quyền `quan_tri` qua HTTP Basic Auth / phiên xác thực; trả `401` / `403` / `422` / `201`)
- `DELETE /api/hoc-phan/{id}` — Xóa học phần (trả `401` / `403` / `404` / `409` nếu còn dữ liệu phụ thuộc / `200`)

---

## 6. Kiểm thử tự động & Bộ test HTTP

- **Chạy kiểm thử tự động PHPUnit:**

```powershell
c:\xampp\php\php.exe artisan test
```

- **Kiểm thử thủ công bằng VS Code REST Client:**
  - Bộ test REST API: [api.http](file:///c:/xampp/htdocs/ltweb-doan-nhom02/api.http)
  - Bộ test Bảo mật & Phân quyền: [tests/bao-mat.http](file:///c:/xampp/htdocs/ltweb-doan-nhom02/tests/bao-mat.http)
