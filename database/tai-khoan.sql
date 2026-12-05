-- database/tai-khoan.sql — Chạy MỘT lần bằng tài khoản root (phpMyAdmin hoặc mysql CLI)
-- Học phần: Thiết kế và Lập trình Web — Đề tài LTW11: ClassQuiz (Nhóm 02)
-- Phụ trách CSDL: Lê Thị Xuân Châu (MSSV: 3120124006)
--
-- Mục đích: Tạo tài khoản ứng dụng 'nhom02_app' với quyền tối thiểu
-- (chỉ SELECT, INSERT, UPDATE, DELETE trên ltweb_nhom02.*),
-- KHÔNG có quyền DDL (DROP, ALTER, CREATE) hay quản trị hệ thống (GRANT, SHUTDOWN).
--
-- Lưu ý triển khai: Thay mật khẩu giữ chỗ bên dưới bằng mật khẩu ngẫu nhiên dài
-- trước khi áp dụng lên máy chủ thật và cập nhật vào tệp .env (không commit .env).

CREATE USER IF NOT EXISTS 'nhom02_app'@'localhost'
  IDENTIFIED BY 'thay-bang-mat-khau-dai-ngau-nhien';

GRANT SELECT, INSERT, UPDATE, DELETE
  ON ltweb_nhom02.* TO 'nhom02_app'@'localhost';

FLUSH PRIVILEGES;
