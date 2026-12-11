-- database/schema.sql — Lược đồ CSDL chuẩn 3NF cho đề tài LTW11: ClassQuiz (Nhóm 02)
-- Học phần: Thiết kế và Lập trình Web — Học kỳ 1, năm học 2026–2027 (Khoa Toán – Tin, ĐH Sư phạm – ĐH Đà Nẵng)
-- Phụ trách thiết kế & chuẩn hóa CSDL: Lê Thị Xuân Châu (MSSV: 3120124006)
-- Chú ý: Tệp này đồng bộ hoàn toàn với Laravel Migrations (database/migrations/).
--       Bao gồm 14 bảng nghiệp vụ (yêu cầu >= 8 bảng), đầy đủ quan hệ 1-n và n-n,
--       khóa chính, khóa ngoại, UNIQUE, CHECK và chỉ mục tối ưu.

SET NAMES utf8mb4;
DROP DATABASE IF EXISTS ltweb_nhom02;
CREATE DATABASE ltweb_nhom02
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE ltweb_nhom02;

-- ============================================================================
-- 1. BẢNG NGƯỜI DÙNG (nguoi_dung)
-- Lưu trữ tài khoản đăng nhập cho 3 vai trò (quan_tri, giang_vien, sinh_vien),
-- mật khẩu băm Bcrypt và thông tin hồ sơ/khôi phục mật khẩu.
-- ============================================================================
CREATE TABLE nguoi_dung (
  id                     BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ma_so                  VARCHAR(20) NULL UNIQUE,
  ten_tai_khoan          VARCHAR(60) NOT NULL UNIQUE,
  ho                     VARCHAR(60) NULL,
  ten_dem_va_ten         VARCHAR(100) NULL,
  ho_ten                 VARCHAR(100) NOT NULL,
  email                  VARCHAR(191) NULL UNIQUE,
  email_khoi_phuc        VARCHAR(191) NULL,
  so_dien_thoai          VARCHAR(20) NULL,
  tinh_thanh             VARCHAR(120) NULL,
  quoc_gia               VARCHAR(10) NOT NULL DEFAULT 'VN',
  mui_gio                VARCHAR(64) NOT NULL DEFAULT 'Asia/Ho_Chi_Minh',
  don_vi                 VARCHAR(150) NULL,
  lien_ket_ca_nhan       VARCHAR(255) NULL,
  mo_ta                  TEXT NULL,
  anh_dai_dien           VARCHAR(255) NULL,
  nhan_thong_bao_email   TINYINT(1) NOT NULL DEFAULT 1,
  canh_bao_het_gio       TINYINT(1) NOT NULL DEFAULT 1,
  mat_khau               VARCHAR(255) NOT NULL,
  vai_tro                ENUM('quan_tri', 'giang_vien', 'sinh_vien') NOT NULL DEFAULT 'sinh_vien',
  hoat_dong              TINYINT(1) NOT NULL DEFAULT 1,
  remember_token         VARCHAR(100) NULL,
  created_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_nguoi_dung_email_khoi_phuc (email_khoi_phuc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. BẢNG TOKEN ĐẶT LẠI MẬT KHẨU (password_reset_tokens)
-- Phục vụ chức năng Quên mật khẩu: lưu token đã băm Bcrypt, hết hạn sau 60 phút.
-- ============================================================================
CREATE TABLE password_reset_tokens (
  email       VARCHAR(191) PRIMARY KEY,
  token       VARCHAR(255) NOT NULL,
  created_at  TIMESTAMP NULL,
  CONSTRAINT fk_password_reset_tokens_email
    FOREIGN KEY (email) REFERENCES nguoi_dung(email)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. BẢNG GHI NHẬN ĐĂNG NHẬP SAI (dang_nhap_sai)
-- Chống tấn công dò mật khẩu Brute-force (khóa tạm 15 phút sau 5 lần sai -> HTTP 429).
-- ============================================================================
CREATE TABLE dang_nhap_sai (
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email      VARCHAR(191) NOT NULL,
  ip         VARCHAR(45) NOT NULL,
  thoi_gian  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_dang_nhap_sai_email_tg (email, thoi_gian)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. BẢNG HỌC PHẦN (hoc_phan)
-- Danh mục học phần công nghệ thông tin gắn với giảng viên phụ trách.
-- ============================================================================
CREATE TABLE hoc_phan (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ma_hp             VARCHAR(20) NOT NULL UNIQUE,
  ten               VARCHAR(191) NOT NULL,
  slug              VARCHAR(191) NOT NULL UNIQUE,
  mo_ta             TEXT NULL,
  so_tin_chi        TINYINT UNSIGNED NOT NULL DEFAULT 3,
  thu_tu            INT UNSIGNED NOT NULL DEFAULT 1,
  hien_tren_header  TINYINT(1) NOT NULL DEFAULT 1,
  giang_vien_id     BIGINT UNSIGNED NULL,
  created_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_hp_giang_vien FOREIGN KEY (giang_vien_id) REFERENCES nguoi_dung(id) ON DELETE SET NULL,
  CONSTRAINT chk_hoc_phan_tin_chi CHECK (so_tin_chi >= 1 AND so_tin_chi <= 10),
  CONSTRAINT chk_hoc_phan_thu_tu CHECK (thu_tu >= 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. BẢNG CHƯƠNG HỌC PHẦN (chuong)
-- Quan hệ 1-n từ hoc_phan; mỗi chương có thứ tự duy nhất trong một học phần.
-- ============================================================================
CREATE TABLE chuong (
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  hoc_phan_id  BIGINT UNSIGNED NOT NULL,
  thu_tu       INT UNSIGNED NOT NULL,
  ten          VARCHAR(191) NOT NULL,
  mo_ta        TEXT NULL,
  created_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_chuong_hoc_phan_thu_tu (hoc_phan_id, thu_tu),
  CONSTRAINT fk_chuong_hoc_phan FOREIGN KEY (hoc_phan_id) REFERENCES hoc_phan(id) ON DELETE CASCADE,
  CONSTRAINT chk_chuong_thu_tu CHECK (thu_tu >= 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. BẢNG CÂU HỎI TRẮC NGHIỆM (cau_hoi) — THỰC THỂ CHÍNH CỦA ĐỀ TÀI
-- Gắn với chương và mức độ (nhan_biet, thong_hieu, van_dung), loại (1 hoặc nhiều đáp án).
-- ============================================================================
CREATE TABLE cau_hoi (
  id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  chuong_id      BIGINT UNSIGNED NOT NULL,
  giang_vien_id  BIGINT UNSIGNED NOT NULL,
  loai           ENUM('mot_dap_an', 'nhieu_dap_an') NOT NULL DEFAULT 'mot_dap_an',
  muc_do         ENUM('nhan_biet', 'thong_hieu', 'van_dung') NOT NULL DEFAULT 'nhan_biet',
  noi_dung       TEXT NOT NULL,
  giai_thich     TEXT NULL,
  created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_cau_hoi_chuong_muc_do (chuong_id, muc_do),
  CONSTRAINT fk_ch_chuong FOREIGN KEY (chuong_id) REFERENCES chuong(id),
  CONSTRAINT fk_ch_giang_vien FOREIGN KEY (giang_vien_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 7. BẢNG LỰA CHỌN ĐÁP ÁN (lua_chon)
-- Quan hệ 1-n từ cau_hoi, lưu từng phương án trả lời và cờ đánh dấu đáp án đúng.
-- ============================================================================
CREATE TABLE lua_chon (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cau_hoi_id  BIGINT UNSIGNED NOT NULL,
  noi_dung    TEXT NOT NULL,
  la_dap_an   TINYINT(1) NOT NULL DEFAULT 0,
  thu_tu      INT UNSIGNED NOT NULL DEFAULT 1,
  created_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_lc_cau_hoi FOREIGN KEY (cau_hoi_id) REFERENCES cau_hoi(id) ON DELETE CASCADE,
  CONSTRAINT chk_lua_chon_thu_tu CHECK (thu_tu >= 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 8. BẢNG LỚP HỌC PHẦN (lop)
-- Tổ chức các lớp học theo học kỳ và năm học.
-- ============================================================================
CREATE TABLE lop (
  id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  hoc_phan_id    BIGINT UNSIGNED NOT NULL,
  giang_vien_id  BIGINT UNSIGNED NOT NULL,
  ma_lop         VARCHAR(30) NOT NULL UNIQUE,
  ten_lop        VARCHAR(191) NOT NULL,
  hoc_ky         VARCHAR(20) NOT NULL,
  nam_hoc        VARCHAR(20) NOT NULL,
  created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_lop_hoc_phan FOREIGN KEY (hoc_phan_id) REFERENCES hoc_phan(id),
  CONSTRAINT fk_lop_giang_vien FOREIGN KEY (giang_vien_id) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 9. BẢNG GHI DANH LỚP - SINH VIÊN (lop_sinh_vien) — QUAN HỆ n-n
-- Bảo đảm mỗi sinh viên chỉ ghi danh 1 lần vào cùng 1 lớp.
-- ============================================================================
CREATE TABLE lop_sinh_vien (
  id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lop_id         BIGINT UNSIGNED NOT NULL,
  sinh_vien_id   BIGINT UNSIGNED NOT NULL,
  ngay_tham_gia  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_lop_sinh_vien_cap (lop_id, sinh_vien_id),
  CONSTRAINT fk_lsv_lop FOREIGN KEY (lop_id) REFERENCES lop(id) ON DELETE CASCADE,
  CONSTRAINT fk_lsv_sinh_vien FOREIGN KEY (sinh_vien_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 10. BẢNG BÀI KIỂM TRA (bai_kiem_tra)
-- Cấu hình thời gian mở/đóng, thời lượng (phút), giới hạn số lần làm, mật khẩu phòng.
-- ============================================================================
CREATE TABLE bai_kiem_tra (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lop_id          BIGINT UNSIGNED NOT NULL,
  giang_vien_id   BIGINT UNSIGNED NOT NULL,
  tieu_de         VARCHAR(191) NOT NULL,
  mo_ta           TEXT NULL,
  thoi_gian_phut  INT UNSIGNED NOT NULL DEFAULT 30,
  mo_luc          DATETIME NOT NULL,
  dong_luc        DATETIME NOT NULL,
  so_lan_toi_da   TINYINT UNSIGNED NOT NULL DEFAULT 1,
  mat_khau_phong  VARCHAR(100) NULL,
  cho_xem_dap_an  TINYINT(1) NOT NULL DEFAULT 1,
  xao_cau         TINYINT(1) NOT NULL DEFAULT 1,
  xao_dap_an      TINYINT(1) NOT NULL DEFAULT 1,
  created_at      TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_bkt_lop FOREIGN KEY (lop_id) REFERENCES lop(id),
  CONSTRAINT fk_bkt_giang_vien FOREIGN KEY (giang_vien_id) REFERENCES nguoi_dung(id),
  CONSTRAINT chk_bkt_thoi_gian_phut CHECK (thoi_gian_phut >= 1),
  CONSTRAINT chk_bkt_so_lan_toi_da CHECK (so_lan_toi_da >= 1),
  CONSTRAINT chk_bkt_moc_thoi_gian CHECK (dong_luc > mo_luc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 11. BẢNG MA TRẬN ĐỀ THI (ma_tran) — QUAN HỆ n-n (bài kiểm tra x chương x mức độ)
-- Quy định số lượng câu hỏi lấy từ mỗi chương theo từng mức độ nhận thức.
-- ============================================================================
CREATE TABLE ma_tran (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  bai_kiem_tra_id  BIGINT UNSIGNED NOT NULL,
  chuong_id        BIGINT UNSIGNED NOT NULL,
  muc_do           ENUM('nhan_biet', 'thong_hieu', 'van_dung') NOT NULL,
  so_cau           INT UNSIGNED NOT NULL DEFAULT 1,
  UNIQUE KEY uq_ma_tran_bkt_chuong_muc_do (bai_kiem_tra_id, chuong_id, muc_do),
  CONSTRAINT fk_mt_bai_kiem_tra FOREIGN KEY (bai_kiem_tra_id) REFERENCES bai_kiem_tra(id) ON DELETE CASCADE,
  CONSTRAINT fk_mt_chuong FOREIGN KEY (chuong_id) REFERENCES chuong(id),
  CONSTRAINT chk_ma_tran_so_cau CHECK (so_cau >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 12. BẢNG BÀI LÀM (bai_lam) — PHIÊN LÀM BÀI CỦA SINH VIÊN
-- Lưu thời gian bắt đầu và hạn nộp do máy chủ quyết định, tổng điểm thang 10.
-- ============================================================================
CREATE TABLE bai_lam (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  bai_kiem_tra_id   BIGINT UNSIGNED NOT NULL,
  sinh_vien_id      BIGINT UNSIGNED NOT NULL,
  lan_thu           INT UNSIGNED NOT NULL DEFAULT 1,
  trang_thai        ENUM('dang_lam', 'da_nop', 'het_gio') NOT NULL DEFAULT 'dang_lam',
  bat_dau           DATETIME NOT NULL,
  han_nop           DATETIME NOT NULL,
  nop_luc           DATETIME NULL,
  diem              DECIMAL(5,2) NULL,
  so_cau_dung       INT UNSIGNED NOT NULL DEFAULT 0,
  tong_so_cau       INT UNSIGNED NOT NULL DEFAULT 0,
  so_lan_roi_trang  INT UNSIGNED NOT NULL DEFAULT 0,
  created_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_bai_lam_lan_thu (bai_kiem_tra_id, sinh_vien_id, lan_thu),
  CONSTRAINT fk_bl_bai_kiem_tra FOREIGN KEY (bai_kiem_tra_id) REFERENCES bai_kiem_tra(id),
  CONSTRAINT fk_bl_sinh_vien FOREIGN KEY (sinh_vien_id) REFERENCES nguoi_dung(id),
  CONSTRAINT chk_bai_lam_lan_thu CHECK (lan_thu >= 1),
  CONSTRAINT chk_bai_lam_so_cau_dung CHECK (so_cau_dung >= 0),
  CONSTRAINT chk_bai_lam_tong_so_cau CHECK (tong_so_cau >= 0),
  CONSTRAINT chk_bai_lam_roi_trang CHECK (so_lan_roi_trang >= 0),
  CONSTRAINT chk_bai_lam_diem CHECK (diem IS NULL OR (diem >= 0 AND diem <= 10))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 13. BẢNG CHI TIẾT BÀI LÀM (chi_tiet_bai_lam) — QUAN HỆ n-n (bai_lam x cau_hoi)
-- Lưu đề riêng đã xáo (thứ tự câu & thứ tự đáp án) và các đáp án sinh viên chọn.
-- ============================================================================
CREATE TABLE chi_tiet_bai_lam (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  bai_lam_id        BIGINT UNSIGNED NOT NULL,
  cau_hoi_id        BIGINT UNSIGNED NOT NULL,
  thu_tu_cau        INT UNSIGNED NOT NULL,
  thu_tu_lua_chon   JSON NOT NULL,
  lua_chon_da_chon  JSON NULL,
  dung              TINYINT(1) NULL,
  UNIQUE KEY uq_chi_tiet_bai_lam_cau_hoi (bai_lam_id, cau_hoi_id),
  UNIQUE KEY uq_chi_tiet_bai_lam_thu_tu (bai_lam_id, thu_tu_cau),
  CONSTRAINT fk_ctbl_bai_lam FOREIGN KEY (bai_lam_id) REFERENCES bai_lam(id) ON DELETE CASCADE,
  CONSTRAINT fk_ctbl_cau_hoi FOREIGN KEY (cau_hoi_id) REFERENCES cau_hoi(id),
  CONSTRAINT chk_ctbl_thu_tu_cau CHECK (thu_tu_cau >= 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 14. BẢNG TÀI LIỆU MÔN HỌC (tai_lieu)
-- Lưu slide, tệp đính kèm, liên kết tham khảo hoặc bài giảng ghi chú theo từng chương.
-- ============================================================================
CREATE TABLE tai_lieu (
  id                     BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  chuong_id              BIGINT UNSIGNED NOT NULL,
  giang_vien_id          BIGINT UNSIGNED NOT NULL,
  tieu_de                VARCHAR(200) NOT NULL,
  loai                   ENUM('tep', 'lien_ket', 'bai_giang') NOT NULL DEFAULT 'tep',
  mo_ta                  TEXT NULL,
  duong_dan_tep          VARCHAR(255) NULL,
  ten_tep_goc            VARCHAR(200) NULL,
  dung_luong             INT UNSIGNED NULL,
  lien_ket               VARCHAR(500) NULL,
  noi_dung               TEXT NULL,
  created_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at             TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_tai_lieu_chuong FOREIGN KEY (chuong_id) REFERENCES chuong(id) ON DELETE CASCADE,
  CONSTRAINT fk_tai_lieu_gv FOREIGN KEY (giang_vien_id) REFERENCES nguoi_dung(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- CÁC BẢNG HỖ TRỢ CỦA FRAMEWORK LARAVEL (Cache & Hàng đợi)
-- ============================================================================
CREATE TABLE cache (
  `key`       VARCHAR(191) PRIMARY KEY,
  value       MEDIUMTEXT NOT NULL,
  expiration  INT NOT NULL,
  INDEX idx_cache_expiration (expiration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cache_locks (
  `key`       VARCHAR(191) PRIMARY KEY,
  owner       VARCHAR(191) NOT NULL,
  expiration  INT NOT NULL,
  INDEX idx_cache_locks_expiration (expiration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
