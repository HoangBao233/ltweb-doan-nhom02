# EduQuiz UED — Hệ thống Thi Trắc Nghiệm Trực Tuyến Cho Lớp Học (Đề tài LTW11 — Nhóm 02)

> **Mã đề tài:** `LTW11` — *Thi trắc nghiệm trực tuyến cho lớp học*  
> **Học phần:** Thiết kế và Lập trình Web — Học kỳ 1, năm học 2026–2027 (Khoa Toán – Tin, Trường ĐH Sư phạm – ĐH Đà Nẵng)  
> **Nền tảng:** Laravel 12 (PHP ≥ 8.2), MySQL/MariaDB (Eloquent ORM & Query Builder), Blade Template, HTML5, CSS3, JavaScript thuần (`fetch`)

---

## 👥 Bảng phân công chức năng chính (Nhóm 02)

> *Mỗi thành viên phụ trách trọn vẹn từ CSDL đến giao diện trên nhánh `feature/<chức-năng>` riêng và hợp nhất về `main` sau khi kiểm thử (theo mục 6.1).*

| STT | Họ và tên | Mã sinh viên | Tài khoản GitHub | Chức năng chính phụ trách (LTW11) | Nhánh Git |
|:---:|:---|:---:|:---:|:---|:---|
| 1 | **Nguyễn Cảnh Tấn** | `3120124027` | `beotan19-cpu` | Khởi tạo khung **Laravel 12** & CSDL nền, xây dựng **Header & Bố cục dùng chung** (`IT-EDU`), dự kiến phụ trách **Giao diện phòng thi & đồng hồ đếm ngược / tự lưu `fetch`** | `feature/laravel`, `feature/header` |
| 2 | **Lê Hoàng Bảo** | `3120124003` | `HoangBao233` | *Chờ nhóm cập nhật phân công chính thức* | — |
| 3 | **Lê Thị Xuân Châu** | `3120124006` | `XuanChau-06` | *Chờ nhóm cập nhật phân công chính thức* | — |
| 4 | **Nguyễn Tiến Thịnh** | `3120222126` | `cowt1310` | *Chờ nhóm cập nhật phân công chính thức* | — |

---

## 🌳 Quy ước nhánh & thẻ Git (Mục 6.1)

- **`btn7`**: Thẻ (tag) đánh dấu trạng thái hoàn tất Bài tập nhóm 7 (`7a032e1`) trước khi chuyển sang Laravel & đề tài `LTW11`.
- **`feature/laravel`**: Chuyển đổi bộ khung sang Laravel 12, thiết kế lại CSDL (`migrations` & `seeders`), cấu hình bảo mật (CSP, CSRF, Session `HttpOnly`) và cổng Đăng nhập nền.
- **`feature/header`**: Xây dựng lại Header & giao diện dùng chung mới (`IT-EDU` tiếng Việt, thân thiện, gọn gàng, không có trang tự đăng ký vì Admin/Giảng viên cấp tài khoản).
- **`feature/<chuc-nang>`**, **`fix/<loi>`**: Các nhánh chức năng và sửa lỗi tiếp theo của từng thành viên, hợp nhất về `main`.

---

## 🗄️ Cấu trúc Cơ sở dữ liệu LTW11 (12 bảng nghiệp vụ)

CSDL được xây dựng lại từ đầu bằng Laravel Migrations & Seeders (`database/migrations/` & `database/seeders/DatabaseSeeder.php`):
- **`nguoi_dung`**, **`dang_nhap_sai`**: Tài khoản 3 vai trò (`quan_tri`, `giang_vien`, `sinh_vien`) và ghi nhận giới hạn đăng nhập sai (chống Brute-force).
- **`hoc_phan`**, **`chuong`**: 10 học phần Công nghệ Thông tin và các chương tương ứng.
- **`cau_hoi`**, **`lua_chon`**: Ngân hàng câu hỏi (`mot_dap_an`, `nhieu_dap_an`) theo chương và 3 mức độ (`nhan_biet`, `thong_hieu`, `van_dung`), tối thiểu 36 câu hỏi mẫu thực tế.
- **`lop`**, **`lop_sinh_vien`**: Quản lý lớp học phần và ghi danh sinh viên ($n - n$).
- **`bai_kiem_tra`**, **`ma_tran`**: Bài kiểm tra và ma trận sinh đề ($\text{chương} \times \text{mức độ} \times \text{số câu}$).
- **`bai_lam`**, **`chi_tiet_bai_lam`**: Phiên làm bài (thời gian `bat_dau` / `han_nop` do máy chủ quyết định), đề thi riêng đã xáo và lưu đáp án từng câu.

---

## 🚀 Cài đặt và chạy dự án

### 1. Cài đặt thư viện Composer
*(Dự án đính kèm `composer.phar`, có thể chạy trực tiếp bằng PHP của XAMPP)*
```bash
php composer.phar install
```

### 2. Cấu hình môi trường (`.env`)
```bash
copy .env.example .env
php artisan key:generate
```
Kiểm tra cấu hình MySQL trong `.env` (tạo trước database rỗng `ltweb_nhom02` trong phpMyAdmin/MySQL nếu chưa có):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ltweb_nhom02
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Khởi tạo CSDL & Dữ liệu mẫu
```bash
php artisan migrate:fresh --seed
```

### 4. Khởi chạy Website
- **Cách 1 — PHP/Laravel Server (khuyên dùng khi phát triển):**
  ```bash
  php artisan serve
  ```
  Truy cập: `http://127.0.0.1:8000`
- **Cách 2 — Apache XAMPP:**
  Bật Apache & MySQL trong XAMPP Control Panel và truy cập:  
  `http://localhost/ltweb-doan-nhom02/`

---

## 🔐 Tài khoản thử nghiệm (Mật khẩu chung: `matkhau123`)

> **Lưu ý:** Hệ thống không mở chức năng tự đăng ký công khai; tài khoản do Quản trị viên (nhà trường / thầy cô) cấp và quản lý.

| Vai trò | Email đăng nhập | Mật khẩu | Mô tả |
|:---|:---|:---:|:---|
| **Quản trị viên (`quan_tri`)** | `admin@ued.vn` | `matkhau123` | Quản lý hệ thống, tài khoản, học phần và thống kê |
| **Giảng viên (`giang_vien`)** | `gv@ued.vn` | `matkhau123` | Quản lý ngân hàng câu hỏi, lớp học, ma trận đề và bảng điểm |
| **Sinh viên (`sinh_vien`)** | `tan@ued.vn` | `matkhau123` | Sinh viên Nguyễn Cảnh Tấn (`3120124027`) — kiểm thử làm bài thi |
| **Sinh viên (`sinh_vien`)** | `lan@ued.vn` | `matkhau123` | Sinh viên Nguyễn Thị Lan (`3120124011`) |

---

## 🔗 Bảng URL & Chức năng hiện có (Khung nền & Header)

| URL | Phương thức | Mô tả |
|:---|:---:|:---|
| `/` | `GET` | Trang chủ IT-EDU với Header danh mục Học phần tiếng Việt & tổng quan hệ thống |
| `/dang-nhap` | `GET` / `POST` | Đăng nhập (chống Brute-force, `session_regenerate_id`), **không có đăng ký** |
| `/dang-xuat` | `POST` | Đăng xuất an toàn kèm `@csrf` (gọi `GET` trả về HTTP `405 Method Not Allowed`) |
| `/api/hoc-phan` | `GET` | REST API trả danh sách học phần & số chương dạng JSON (`api.http`) |
| `/api/hoc-phan/{id}` | `GET` | REST API xem chi tiết học phần và các chương (`200` / `400` / `404`) |
