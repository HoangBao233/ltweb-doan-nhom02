-- database/seed.sql — Dữ liệu mẫu kiểm thử cho đề tài LTW11: ClassQuiz (Nhóm 02)
-- Lưu ý: Tệp này đồng bộ dữ liệu với DatabaseSeeder.php (dùng được khi import trực tiếp phpMyAdmin/MySQL).
--        Chạy SAU khi đã nạp database/schema.sql.
--        Mật khẩu chung cho mọi tài khoản thử nghiệm: matkhau123 (băm Bcrypt rounds=12).

SET NAMES utf8mb4;
USE ltweb_nhom02;

-- ============================================================================
-- 1. NẠP TÀI KHOẢN NGƯỜI DÙNG (9 tài khoản đủ 3 vai trò + 1 tài khoản tạm khóa)
-- ============================================================================
INSERT INTO nguoi_dung (id, ma_so, ten_tai_khoan, ho, ten_dem_va_ten, ho_ten, email, email_khoi_phuc, don_vi, mat_khau, vai_tro, hoat_dong) VALUES
  (1, 'QT001', 'admin', 'Quản trị viên', 'Hệ thống', 'Quản trị viên Hệ thống', 'admin@ued.vn', 'admin.classquiz@ued.vn', 'Khoa Toán – Tin, Trường ĐH Sư phạm – ĐH Đà Nẵng',
   '$2y$12$qHb8qF.xgsQsDEN5nvxo6OsTDLDQmDQmTnjDdlNCp7MqAzd4fkWBG', 'quan_tri', 1),
  (2, 'GV001', 'gv', 'Nguyễn', 'Minh Đức', 'Giảng viên Khoa Toán - Tin', 'gv@ued.vn', 'gv.toantin@ued.vn', 'Khoa Toán – Tin, Trường ĐH Sư phạm – ĐH Đà Nẵng',
   '$2y$12$qHb8qF.xgsQsDEN5nvxo6OsTDLDQmDQmTnjDdlNCp7MqAzd4fkWBG', 'giang_vien', 1),
  (3, '3120124003', 'bao', 'Lê', 'Hoàng Bảo', 'Lê Hoàng Bảo', 'bao@ued.vn', 'bao.le@ued.vn', 'Lớp 24CNTT, Khoa Toán – Tin',
   '$2y$12$qHb8qF.xgsQsDEN5nvxo6OsTDLDQmDQmTnjDdlNCp7MqAzd4fkWBG', 'sinh_vien', 1),
  (4, '3120124006', 'chau', 'Lê Thị', 'Xuân Châu', 'Lê Thị Xuân Châu', 'chau@ued.vn', 'chau.xuanchau@ued.vn', 'Lớp 24CNTT, Khoa Toán – Tin',
   '$2y$12$qHb8qF.xgsQsDEN5nvxo6OsTDLDQmDQmTnjDdlNCp7MqAzd4fkWBG', 'sinh_vien', 1),
  (5, '3120124027', 'tan', 'Nguyễn', 'Cảnh Tấn', 'Nguyễn Cảnh Tấn', 'tan@ued.vn', 'tan.recovery@ued.vn', 'Lớp 24CNTT, Khoa Toán – Tin',
   '$2y$12$qHb8qF.xgsQsDEN5nvxo6OsTDLDQmDQmTnjDdlNCp7MqAzd4fkWBG', 'sinh_vien', 1),
  (6, '3120222126', 'thinh', 'Nguyễn', 'Tiến Thịnh', 'Nguyễn Tiến Thịnh', 'thinh@ued.vn', 'thinh.nguyen@ued.vn', 'Lớp 22CNTT, Khoa Toán – Tin',
   '$2y$12$qHb8qF.xgsQsDEN5nvxo6OsTDLDQmDQmTnjDdlNCp7MqAzd4fkWBG', 'sinh_vien', 1),
  (7, '3120124011', 'lan', 'Nguyễn Thị', 'Lan', 'Nguyễn Thị Lan', 'lan@ued.vn', 'lan.nguyen@ued.vn', 'Lớp 24CNTT, Khoa Toán – Tin',
   '$2y$12$qHb8qF.xgsQsDEN5nvxo6OsTDLDQmDQmTnjDdlNCp7MqAzd4fkWBG', 'sinh_vien', 1),
  (8, '3120124012', 'an', 'Trần Văn', 'An', 'Trần Văn An', 'an@ued.vn', 'an.tran@ued.vn', 'Lớp 24CNTT, Khoa Toán – Tin',
   '$2y$12$qHb8qF.xgsQsDEN5nvxo6OsTDLDQmDQmTnjDdlNCp7MqAzd4fkWBG', 'sinh_vien', 1),
  (9, 'SV_KHOA', 'khoa', 'Tài khoản', 'Tạm khóa', 'Tài khoản Tạm khóa', 'khoa@ued.vn', 'khoa.tam@ued.vn', 'Lớp 24CNTT, Khoa Toán – Tin',
   '$2y$12$qHb8qF.xgsQsDEN5nvxo6OsTDLDQmDQmTnjDdlNCp7MqAzd4fkWBG', 'sinh_vien', 0);

-- ============================================================================
-- 2. NẠP 10 HỌC PHẦN & 20 CHƯƠNG TƯƠNG ỨNG
-- ============================================================================
INSERT INTO hoc_phan (id, ma_hp, ten, slug, mo_ta, so_tin_chi, thu_tu, hien_tren_header, giang_vien_id) VALUES
  (1, 'IT101', 'Kiến trúc máy tính', 'kien-truc-may-tinh', 'Tổng quan về cấu trúc CPU, bộ nhớ, tập lệnh và tổ chức máy tính.', 3, 1, 1, 2),
  (2, 'IT102', 'Hệ điều hành', 'he-dieu-hanh', 'Tiến trình, luồng, định thời CPU, quản lý bộ nhớ và hệ thống tệp.', 3, 2, 1, 2),
  (3, 'IT103', 'Mã nguồn mở', 'ma-nguon-mo', 'Linux, giấy phép phần mềm tự do, Git và công cụ mã nguồn mở.', 2, 3, 1, 2),
  (4, 'IT104', 'An toàn thông tin', 'an-toan-thong-tin', 'Mật mã học cơ bản, an toàn ứng dụng web, OWASP và bảo vệ hệ thống.', 3, 4, 1, 2),
  (5, 'IT105', 'Lập trình nâng cao', 'lap-trinh-nang-cao', 'Lập trình hướng đối tượng, cấu trúc dữ liệu và giải thuật nâng cao.', 3, 5, 1, 2),
  (6, 'IT106', 'Hệ quản trị CSDL', 'he-quan-tri-csdl', 'Mô hình quan hệ, SQL, chuẩn hóa dữ liệu, giao dịch và chỉ mục.', 3, 6, 1, 2),
  (7, 'IT107', 'Lập trình Python cơ bản', 'lap-trinh-python-co-ban', 'Cú pháp Python, kiểu dữ liệu, hàm, tệp và lập trình căn bản.', 3, 7, 1, 2),
  (8, 'IT108', 'Internet vạn vật (IoT)', 'internet-van-vat', 'Cảm biến, vi điều khiển, giao thức MQTT/HTTP và hệ thống nhúng.', 3, 8, 1, 2),
  (9, 'IT109', 'Công nghệ số cơ bản', 'cong-nghe-so-co-ban', 'Chuyển đổi số, điện toán đám mây và kỹ năng công dân số.', 2, 9, 1, 2),
  (10, 'IT110', 'Python phân tích dữ liệu', 'python-phan-tich-du-lieu', 'NumPy, Pandas, trực quan hóa dữ liệu và thống kê ứng dụng.', 3, 10, 1, 2);

INSERT INTO chuong (id, hoc_phan_id, thu_tu, ten, mo_ta) VALUES
  (1, 1, 1, 'Chương 1: Khái niệm nền tảng - Kiến trúc máy tính', 'Kiến thức cốt lõi nhập môn học phần Kiến trúc máy tính'),
  (2, 1, 2, 'Chương 2: Ứng dụng và thực hành - Kiến trúc máy tính', 'Bài tập vận dụng và tình huống thực tế của Kiến trúc máy tính'),
  (3, 2, 1, 'Chương 1: Khái niệm nền tảng - Hệ điều hành', 'Kiến thức cốt lõi nhập môn học phần Hệ điều hành'),
  (4, 2, 2, 'Chương 2: Ứng dụng và thực hành - Hệ điều hành', 'Bài tập vận dụng và tình huống thực tế của Hệ điều hành'),
  (5, 3, 1, 'Chương 1: Khái niệm nền tảng - Mã nguồn mở', 'Kiến thức cốt lõi nhập môn học phần Mã nguồn mở'),
  (6, 3, 2, 'Chương 2: Ứng dụng và thực hành - Mã nguồn mở', 'Bài tập vận dụng và tình huống thực tế của Mã nguồn mở'),
  (7, 4, 1, 'Chương 1: Khái niệm nền tảng - An toàn thông tin', 'Kiến thức cốt lõi nhập môn học phần An toàn thông tin'),
  (8, 4, 2, 'Chương 2: Ứng dụng và thực hành - An toàn thông tin', 'Bài tập vận dụng và tình huống thực tế của An toàn thông tin'),
  (9, 5, 1, 'Chương 1: Khái niệm nền tảng - Lập trình nâng cao', 'Kiến thức cốt lõi nhập môn học phần Lập trình nâng cao'),
  (10, 5, 2, 'Chương 2: Ứng dụng và thực hành - Lập trình nâng cao', 'Bài tập vận dụng và tình huống thực tế của Lập trình nâng cao'),
  (11, 6, 1, 'Chương 1: Khái niệm nền tảng - Hệ quản trị CSDL', 'Kiến thức cốt lõi nhập môn học phần Hệ quản trị CSDL'),
  (12, 6, 2, 'Chương 2: Ứng dụng và thực hành - Hệ quản trị CSDL', 'Bài tập vận dụng và tình huống thực tế của Hệ quản trị CSDL'),
  (13, 7, 1, 'Chương 1: Khái niệm nền tảng - Lập trình Python cơ bản', 'Kiến thức cốt lõi nhập môn học phần Lập trình Python cơ bản'),
  (14, 7, 2, 'Chương 2: Ứng dụng và thực hành - Lập trình Python cơ bản', 'Bài tập vận dụng và tình huống thực tế của Lập trình Python cơ bản'),
  (15, 8, 1, 'Chương 1: Khái niệm nền tảng - Internet vạn vật (IoT)', 'Kiến thức cốt lõi nhập môn học phần Internet vạn vật (IoT)'),
  (16, 8, 2, 'Chương 2: Ứng dụng và thực hành - Internet vạn vật (IoT)', 'Bài tập vận dụng và tình huống thực tế của Internet vạn vật (IoT)'),
  (17, 9, 1, 'Chương 1: Khái niệm nền tảng - Công nghệ số cơ bản', 'Kiến thức cốt lõi nhập môn học phần Công nghệ số cơ bản'),
  (18, 9, 2, 'Chương 2: Ứng dụng và thực hành - Công nghệ số cơ bản', 'Bài tập vận dụng và tình huống thực tế của Công nghệ số cơ bản'),
  (19, 10, 1, 'Chương 1: Khái niệm nền tảng - Python phân tích dữ liệu', 'Kiến thức cốt lõi nhập môn học phần Python phân tích dữ liệu'),
  (20, 10, 2, 'Chương 2: Ứng dụng và thực hành - Python phân tích dữ liệu', 'Bài tập vận dụng và tình huống thực tế của Python phân tích dữ liệu');

-- ============================================================================
-- 3. NẠP NGÂN HÀNG 45 CÂU HỎI TRẮC NGHIỆM THỰC TẾ (>= 30 DÒNG THỰC THỂ CHÍNH)
-- ============================================================================
INSERT INTO cau_hoi (id, chuong_id, giang_vien_id, loai, muc_do, noi_dung, giai_thich) VALUES
  (1, 1, 2, 'mot_dap_an', 'nhan_biet', 'Bộ phận nào trong CPU thực hiện các phép toán số học và logic?', 'Giải thích tham khảo cho câu hỏi học phần IT101'),
  (2, 1, 2, 'mot_dap_an', 'thong_hieu', 'Trong kiến trúc Von Neumann, lệnh và dữ liệu được lưu trữ như thế nào?', 'Giải thích tham khảo cho câu hỏi học phần IT101'),
  (3, 2, 2, 'nhieu_dap_an', 'van_dung', 'Những thành phần nào sau đây thuộc hệ thống nhớ phân cấp tốc độ cao gần CPU?', 'Giải thích tham khảo cho câu hỏi học phần IT101'),
  (4, 2, 2, 'mot_dap_an', 'nhan_biet', 'Số nhị phân 1010 tương ứng với giá trị thập phân nào?', 'Giải thích tham khảo cho câu hỏi học phần IT101'),
  (5, 3, 2, 'mot_dap_an', 'nhan_biet', 'Trạng thái nào KHÔNG phải là trạng thái cơ bản của tiến trình (Process)?', 'Giải thích tham khảo cho câu hỏi học phần IT102'),
  (6, 3, 2, 'mot_dap_an', 'thong_hieu', 'Thuật toán định thời CPU nào dễ gây ra hiện tượng đói tài nguyên (Starvation) cho tiến trình dài?', 'Giải thích tham khảo cho câu hỏi học phần IT102'),
  (7, 4, 2, 'nhieu_dap_an', 'van_dung', 'Bốn điều kiện Coffman dẫn đến bế tắc (Deadlock) bao gồm những điều kiện nào sau đây?', 'Giải thích tham khảo cho câu hỏi học phần IT102'),
  (8, 4, 2, 'mot_dap_an', 'thong_hieu', 'Bộ nhớ ảo (Virtual Memory) thường sử dụng kỹ thuật nào để ánh xạ địa chỉ?', 'Giải thích tham khảo cho câu hỏi học phần IT102'),
  (9, 5, 2, 'mot_dap_an', 'nhan_biet', 'Lệnh Git nào dùng để tạo một nhánh mới và chuyển ngay sang nhánh đó?', 'Giải thích tham khảo cho câu hỏi học phần IT103'),
  (10, 5, 2, 'mot_dap_an', 'thong_hieu', 'Giấy phép nào yêu cầu mọi phần mềm phái sinh cũng phải giữ nguyên giấy phép mở tương tự (Copyleft)?', 'Giải thích tham khảo cho câu hỏi học phần IT103'),
  (11, 6, 2, 'mot_dap_an', 'nhan_biet', 'Trong Linux, lệnh nào liệt kê chi tiết quyền truy cập tệp và thư mục ẩn?', 'Giải thích tham khảo cho câu hỏi học phần IT103'),
  (12, 6, 2, 'nhieu_dap_an', 'van_dung', 'Quy trình chuẩn Git theo nhánh tính năng gồm các bước nào?', 'Giải thích tham khảo cho câu hỏi học phần IT103'),
  (13, 7, 2, 'mot_dap_an', 'nhan_biet', 'Cờ Cookie nào ngăn không cho mã JavaScript đọc được document.cookie?', 'Giải thích tham khảo cho câu hỏi học phần IT104'),
  (14, 7, 2, 'mot_dap_an', 'nhan_biet', 'Hàm nào trong PHP dùng để băm mật khẩu an toàn kèm muối ngẫu nhiên (Salt)?', 'Giải thích tham khảo cho câu hỏi học phần IT104'),
  (15, 7, 2, 'mot_dap_an', 'thong_hieu', 'Biện pháp hiệu quả nhất để chống lỗ hổng SQL Injection trong PHP PDO là gì?', 'Giải thích tham khảo cho câu hỏi học phần IT104'),
  (16, 7, 2, 'mot_dap_an', 'thong_hieu', 'Vì sao mã đặt lại mật khẩu lưu trong bảng password_reset_tokens phải được băm trước khi lưu?', 'Giải thích tham khảo cho câu hỏi học phần IT104'),
  (17, 8, 2, 'nhieu_dap_an', 'van_dung', 'Các header bảo mật HTTP nào giúp chống XSS và giả mạo kiểu nội dung?', 'Giải thích tham khảo cho câu hỏi học phần IT104'),
  (18, 8, 2, 'nhieu_dap_an', 'van_dung', 'Những biện pháp nào giúp bảo vệ luồng Quên mật khẩu an toàn?', 'Giải thích tham khảo cho câu hỏi học phần IT104'),
  (19, 8, 2, 'mot_dap_an', 'thong_hieu', 'Mã trạng thái HTTP 403 dùng để biểu thị điều gì?', 'Giải thích tham khảo cho câu hỏi học phần IT104'),
  (20, 9, 2, 'mot_dap_an', 'nhan_biet', 'Độ phức tạp thời gian trung bình của thuật toán tìm kiếm nhị phân (Binary Search) là bao nhiêu?', 'Giải thích tham khảo cho câu hỏi học phần IT105'),
  (21, 9, 2, 'mot_dap_an', 'thong_hieu', 'Cấu trúc dữ liệu nào hoạt động theo nguyên tắc LIFO (Vào sau ra trước)?', 'Giải thích tham khảo cho câu hỏi học phần IT105'),
  (22, 10, 2, 'mot_dap_an', 'van_dung', 'Trong lập trình hướng đối tượng, tính đa hình (Polymorphism) cho phép điều gì?', 'Giải thích tham khảo cho câu hỏi học phần IT105'),
  (23, 10, 2, 'nhieu_dap_an', 'thong_hieu', 'Trong kiến trúc MVC của Laravel, các lớp nào đảm nhận từng vai trò đúng?', 'Giải thích tham khảo cho câu hỏi học phần IT105'),
  (24, 11, 2, 'mot_dap_an', 'nhan_biet', 'Mã lỗi MySQL 1451 thường xảy ra khi nào?', 'Giải thích tham khảo cho câu hỏi học phần IT106'),
  (25, 11, 2, 'mot_dap_an', 'nhan_biet', 'Điều kiện tiên quyết để một bảng đạt dạng chuẩn 3 (3NF) là gì?', 'Giải thích tham khảo cho câu hỏi học phần IT106'),
  (26, 11, 2, 'mot_dap_an', 'thong_hieu', 'Nhóm lệnh beginTransaction(), commit(), rollBack() dùng để đảm bảo tính chất nào?', 'Giải thích tham khảo cho câu hỏi học phần IT106'),
  (27, 12, 2, 'mot_dap_an', 'van_dung', 'Câu lệnh nào đảm bảo trừ tồn kho an toàn khi 2 người mua cùng lúc?', 'Giải thích tham khảo cho câu hỏi học phần IT106'),
  (28, 12, 2, 'nhieu_dap_an', 'nhan_biet', 'Các ràng buộc toàn vẹn chuẩn trong CSDL quan hệ gồm những gì?', 'Giải thích tham khảo cho câu hỏi học phần IT106'),
  (29, 12, 2, 'mot_dap_an', 'thong_hieu', 'Mục đích chính của ràng buộc CHECK trong MySQL / MariaDB là gì?', 'Giải thích tham khảo cho câu hỏi học phần IT106'),
  (30, 13, 2, 'mot_dap_an', 'nhan_biet', 'Kiểu dữ liệu nào trong Python là bất biến (immutable)?', 'Giải thích tham khảo cho câu hỏi học phần IT107'),
  (31, 13, 2, 'mot_dap_an', 'thong_hieu', 'Kết quả của biểu thức [x * 2 for x in range(3)] trong Python là gì?', 'Giải thích tham khảo cho câu hỏi học phần IT107'),
  (32, 14, 2, 'mot_dap_an', 'van_dung', 'Từ khóa nào dùng để bắt ngoại lệ trong Python?', 'Giải thích tham khảo cho câu hỏi học phần IT107'),
  (33, 14, 2, 'nhieu_dap_an', 'thong_hieu', 'Những cấu trúc nào hỗ trợ vòng lặp trong Python?', 'Giải thích tham khảo cho câu hỏi học phần IT107'),
  (34, 15, 2, 'mot_dap_an', 'nhan_biet', 'Giao thức nhắn tin nhẹ dạng Publish/Subscribe phổ biến nhất trong IoT là gì?', 'Giải thích tham khảo cho câu hỏi học phần IT108'),
  (35, 15, 2, 'mot_dap_an', 'thong_hieu', 'Cảm biến DHT11 / DHT22 thường dùng để đo đại lượng nào?', 'Giải thích tham khảo cho câu hỏi học phần IT108'),
  (36, 16, 2, 'mot_dap_an', 'van_dung', 'Thành phần nào đóng vai trò trung gian phân phối bản tin trong mạng MQTT?', 'Giải thích tham khảo cho câu hỏi học phần IT108'),
  (37, 16, 2, 'mot_dap_an', 'nhan_biet', 'Vi điều khiển ESP32 tích hợp sẵn kết nối không dây nào?', 'Giải thích tham khảo cho câu hỏi học phần IT108'),
  (38, 17, 2, 'mot_dap_an', 'nhan_biet', 'Mô hình điện toán đám mây SaaS viết tắt của cụm từ nào?', 'Giải thích tham khảo cho câu hỏi học phần IT109'),
  (39, 17, 2, 'mot_dap_an', 'thong_hieu', 'Xác thực hai yếu tố (2FA) giúp tăng cường bảo mật tài khoản bằng cách nào?', 'Giải thích tham khảo cho câu hỏi học phần IT109'),
  (40, 18, 2, 'mot_dap_an', 'van_dung', 'Hành động nào giúp phòng tránh rủi ro lừa đảo giả mạo (Phishing) hiệu quả nhất?', 'Giải thích tham khảo cho câu hỏi học phần IT109'),
  (41, 18, 2, 'nhieu_dap_an', 'nhan_biet', 'Những công cụ nào hỗ trợ lưu trữ và đồng bộ tài liệu đám mây phổ biến?', 'Giải thích tham khảo cho câu hỏi học phần IT109'),
  (42, 19, 2, 'mot_dap_an', 'nhan_biet', 'Thư viện Python nào cung cấp cấu trúc DataFrame để xử lý bảng dữ liệu?', 'Giải thích tham khảo cho câu hỏi học phần IT110'),
  (43, 19, 2, 'mot_dap_an', 'thong_hieu', 'Thư viện NumPy trong Python tối ưu đặc biệt cho cấu trúc dữ liệu nào?', 'Giải thích tham khảo cho câu hỏi học phần IT110'),
  (44, 20, 2, 'mot_dap_an', 'thong_hieu', 'Phương thức nào trong Pandas dùng để loại bỏ các dòng chứa giá trị thiếu (NaN)?', 'Giải thích tham khảo cho câu hỏi học phần IT110'),
  (45, 20, 2, 'mot_dap_an', 'van_dung', 'Hàm nào trong Pandas dùng để gom nhóm và tính tổng hợp dữ liệu theo một cột phân loại?', 'Giải thích tham khảo cho câu hỏi học phần IT110');

-- Đáp án của từng câu hỏi (4 lựa chọn / câu)
INSERT INTO lua_chon (cau_hoi_id, noi_dung, la_dap_an, thu_tu) VALUES
  (1, 'ALU (Arithmetic Logic Unit)', 1, 1), (1, 'Control Unit (CU)', 0, 2), (1, 'Thanh ghi MAR', 0, 3), (1, 'Bộ nhớ đệm L3', 0, 4),
  (2, 'Lưu chung trong cùng một bộ nhớ chính', 1, 1), (2, 'Tách riêng hai bộ nhớ vật lý độc lập', 0, 2), (2, 'Chỉ lưu trong thanh ghi CPU', 0, 3), (2, 'Lưu hoàn toàn trên đĩa cứng', 0, 4),
  (3, 'Thanh ghi (Registers)', 1, 1), (3, 'Bộ nhớ đệm (Cache L1/L2)', 1, 2), (3, 'Ổ cứng cơ học (HDD)', 0, 3), (3, 'Băng từ sao lưu', 0, 4),
  (4, '10', 1, 1), (4, '8', 0, 2), (4, '12', 0, 3), (4, '14', 0, 4),
  (5, 'Ready', 0, 1), (5, 'Running', 0, 2), (5, 'Blocked / Waiting', 0, 3), (5, 'Compiled', 1, 4),
  (6, 'SJF (Shortest Job First)', 1, 1), (6, 'Round Robin', 0, 2), (6, 'FCFS (First Come First Served)', 0, 3), (6, 'FIFO hàng đợi công bằng', 0, 4),
  (7, 'Loại trừ tương hỗ (Mutual Exclusion)', 1, 1), (7, 'Giữ và chờ (Hold and Wait)', 1, 2), (7, 'Không trưng dụng (No Preemption)', 1, 3), (7, 'Độ trễ mạng cao', 0, 4),
  (8, 'Phân trang (Paging)', 1, 1), (8, 'Chồng lớp thủ công (Overlay)', 0, 2), (8, 'Nén tệp ZIP', 0, 3), (8, 'Định tuyến gói tin', 0, 4),
  (9, 'git checkout -b <ten-nhanh>', 1, 1), (9, 'git clone <url>', 0, 2), (9, 'git tag -l', 0, 3), (9, 'git merge --abort', 0, 4),
  (10, 'GNU GPL', 1, 1), (10, 'MIT License', 0, 2), (10, 'BSD 2-Clause', 0, 3), (10, 'Apache 2.0', 0, 4),
  (11, 'ls -la', 1, 1), (11, 'cd ..', 0, 2), (11, 'pwd', 0, 3), (11, 'touch', 0, 4),
  (12, 'Tạo nhánh mới từ main', 1, 1), (12, 'Commit thay đổi trên nhánh tính năng', 1, 2), (12, 'Hợp nhất (merge) vào main sau khi kiểm thử', 1, 3), (12, 'Xóa kho lưu trữ cũ mỗi tuần', 0, 4),
  (13, 'HttpOnly', 1, 1), (13, 'Domain', 0, 2), (13, 'Path', 0, 3), (13, 'Max-Age', 0, 4),
  (14, 'password_hash()', 1, 1), (14, 'md5()', 0, 2), (14, 'sha1()', 0, 3), (14, 'base64_encode()', 0, 4),
  (15, 'Sử dụng Prepared Statement với tham số ràng buộc', 1, 1), (15, 'Chỉ lọc dấu nháy đơn bằng str_replace', 0, 2), (15, 'Ẩn thông báo lỗi bằng @', 0, 3), (15, 'Tắt JavaScript trên trình duyệt', 0, 4),
  (16, 'Ngăn kẻ xấu dùng trực tiếp token nếu lộ dữ liệu đọc bảng', 1, 1), (16, 'Giúp tăng tốc độ gửi email SMTP', 0, 2), (16, 'Để rút ngắn chuỗi URL gửi người dùng', 0, 3), (16, 'Thay thế hoàn toàn kiểm tra hết hạn', 0, 4),
  (17, 'Content-Security-Policy', 1, 1), (17, 'X-Content-Type-Options: nosniff', 1, 2), (17, 'X-Powered-By: PHP', 0, 3), (17, 'Access-Control-Allow-Origin: *', 0, 4),
  (18, 'Trả về thông báo chung không tiết lộ email có tồn tại hay không', 1, 1), (18, 'Token có thời hạn sử dụng ngắn và tự xóa sau khi dùng', 1, 2), (18, 'Hiển thị trực tiếp mật khẩu cũ cho người dùng xem lại', 0, 3), (18, 'Gửi token dạng số 4 chữ số không giới hạn số lần thử', 0, 4),
  (19, 'Từ chối truy cập do thiếu quyền hoặc sai mã CSRF', 1, 1), (19, 'Không tìm thấy trang', 0, 2), (19, 'Lỗi cú pháp SQL', 0, 3), (19, 'Chuyển hướng tạm thời', 0, 4),
  (20, 'O(log n)', 1, 1), (20, 'O(n)', 0, 2), (20, 'O(n^2)', 0, 3), (20, 'O(1)', 0, 4),
  (21, 'Ngăn xếp (Stack)', 1, 1), (21, 'Hàng đợi (Queue)', 0, 2), (21, 'Danh sách liên kết đơn', 0, 3), (21, 'Bảng băm (Hash Table)', 0, 4),
  (22, 'Cùng một lời gọi phương thức nhưng hành vi thay đổi tùy đối tượng thực tế', 1, 1), (22, 'Lưu toàn bộ hàm vào biến toàn cục', 0, 2), (22, 'Ép mọi thuộc tính thành public', 0, 3), (22, 'Không cần kế thừa vẫn truy cập được private', 0, 4),
  (23, 'Model: Tương tác CSDL và nghiệp vụ dữ liệu', 1, 1), (23, 'View (Blade): Hiển thị giao diện HTML', 1, 2), (23, 'Controller: Tiếp nhận request và điều phối', 1, 3), (23, 'CSS: Truy vấn trực tiếp bảng MySQL', 0, 4),
  (24, 'Xóa hoặc cập nhật bản ghi cha đang bị khóa ngoại tham chiếu', 1, 1), (24, 'Chèn trùng giá trị cột UNIQUE', 0, 2), (24, 'Sai tên bảng CSDL', 0, 3), (24, 'Vượt quá giới hạn ký tự VARCHAR', 0, 4),
  (25, 'Đạt 2NF và không có phụ thuộc bắc cầu vào khóa chính', 1, 1), (25, 'Không cần khóa chính', 0, 2), (25, 'Mọi cột đều cho phép giá trị NULL', 0, 3), (25, 'Gộp nhiều bảng thành một bảng duy nhất', 0, 4),
  (26, 'Tính nguyên tử (Atomicity) của giao dịch', 1, 1), (26, 'Tăng kích thước ổ cứng', 0, 2), (26, 'Tự động sao lưu sang GitHub', 0, 3), (26, 'Mã hóa mật khẩu người dùng', 0, 4),
  (27, 'UPDATE san_pham SET ton_kho = ton_kho - 1 WHERE id = ? AND ton_kho >= 1', 1, 1), (27, 'SELECT ton_kho rồi sau đó mới UPDATE không có điều kiện WHERE', 0, 2), (27, 'DELETE FROM san_pham rồi INSERT lại', 0, 3), (27, 'Dùng biến session kiểm tra trước', 0, 4),
  (28, 'PRIMARY KEY', 1, 1), (28, 'FOREIGN KEY', 1, 2), (28, 'UNIQUE và CHECK', 1, 3), (28, 'BORDER-RADIUS', 0, 4),
  (29, 'Kiểm tra điều kiện hợp lệ miền giá trị của dữ liệu trước khi lưu', 1, 1), (29, 'Tăng kích thước bộ nhớ đệm query cache', 0, 2), (29, 'Tự động tạo giao diện biểu mẫu HTML', 0, 3), (29, 'Thay thế hoàn toàn khóa ngoại', 0, 4),
  (30, 'tuple', 1, 1), (30, 'list', 0, 2), (30, 'dict', 0, 3), (30, 'set', 0, 4),
  (31, '[0, 2, 4]', 1, 1), (31, '[2, 4, 6]', 0, 2), (31, '[0, 1, 2]', 0, 3), (31, '(0, 2, 4)', 0, 4),
  (32, 'try ... except', 1, 1), (32, 'try ... catch', 0, 2), (32, 'begin ... rescue', 0, 3), (32, 'if ... error', 0, 4),
  (33, 'for', 1, 1), (33, 'while', 1, 2), (33, 'switch', 0, 3), (33, 'repeat-until', 0, 4),
  (34, 'MQTT', 1, 1), (34, 'FTP', 0, 2), (34, 'SMTP', 0, 3), (34, 'POP3', 0, 4),
  (35, 'Nhiệt độ và độ ẩm không khí', 1, 1), (35, 'Tốc độ gió trên 100 km/h', 0, 2), (35, 'Áp suất lốp xe ô tô', 0, 3), (35, 'Cường độ phóng xạ', 0, 4),
  (36, 'MQTT Broker', 1, 1), (36, 'DNS Server', 0, 2), (36, 'DHCP Client', 0, 3), (36, 'ARP Cache', 0, 4),
  (37, 'Wi-Fi và Bluetooth', 1, 1), (37, 'Chỉ có cổng RS232', 0, 2), (37, 'Mạng vệ tinh 5G', 0, 3), (37, 'Cáp quang đơn mode', 0, 4),
  (38, 'Software as a Service', 1, 1), (38, 'Storage as a Server', 0, 2), (38, 'Security as a System', 0, 3), (38, 'Script as a Service', 0, 4),
  (39, 'Yêu cầu thêm lớp xác minh ngoài mật khẩu (OTP, ứng dụng, khóa vật lý)', 1, 1), (39, 'Lưu mật khẩu dạng văn bản thuần', 0, 2), (39, 'Đặt mật khẩu 4 ký tự dễ nhớ', 0, 3), (39, 'Tắt kết nối HTTPS', 0, 4),
  (40, 'Kiểm tra kỹ tên miền URL chính xác trước khi nhập mật khẩu', 1, 1), (40, 'Nhấp vào mọi liên kết rút gọn nhận qua tin nhắn lạ', 0, 2), (40, 'Dùng chung một mật khẩu cho mọi tài khoản', 0, 3), (40, 'Gửi mã OTP qua chat cho người lạ tự xưng quản trị viên', 0, 4),
  (41, 'Google Drive', 1, 1), (41, 'Microsoft OneDrive', 1, 2), (41, 'Notepad cục bộ không đồng bộ', 0, 3), (41, 'Máy in nhiệt', 0, 4),
  (42, 'Pandas', 1, 1), (42, 'Requests', 0, 2), (42, 'Pygame', 0, 3), (42, 'Tkinter', 0, 4),
  (43, 'Mảng nhiều chiều đồng nhất (ndarray)', 1, 1), (43, 'Cây DOM HTML', 0, 2), (43, 'Tệp cấu hình Apache .htaccess', 0, 3), (43, 'Bảng phân giải tên miền DNS', 0, 4),
  (44, 'df.dropna()', 1, 1), (44, 'df.describe()', 0, 2), (44, 'df.head()', 0, 3), (44, 'df.to_csv()', 0, 4),
  (45, 'df.groupby()', 1, 1), (45, 'df.rename()', 0, 2), (45, 'df.sample()', 0, 3), (45, 'df.drop_duplicates()', 0, 4);

-- ============================================================================
-- 4. NẠP LỚP HỌC PHẦN, GHI DANH SINH VIÊN, BÀI KIỂM TRA & MA TRẬN ĐỀ THI
-- ============================================================================
INSERT INTO lop (id, hoc_phan_id, giang_vien_id, ma_lop, ten_lop, hoc_ky, nam_hoc) VALUES
  (1, 4, 2, '261IT10401', 'An toàn thông tin - Nhóm 02', 'HK1', '2026-2027'),
  (2, 6, 2, '261IT10601', 'Hệ quản trị CSDL - Nhóm 02', 'HK1', '2026-2027');

INSERT INTO lop_sinh_vien (lop_id, sinh_vien_id) VALUES
  (1, 3), (1, 4), (1, 5), (1, 6), (1, 7), (1, 8),
  (2, 4), (2, 5), (2, 7);

INSERT INTO bai_kiem_tra (id, lop_id, giang_vien_id, tieu_de, mo_ta, thoi_gian_phut, mo_luc, dong_luc, so_lan_toi_da, mat_khau_phong, cho_xem_dap_an, xao_cau, xao_dap_an) VALUES
  (1, 1, 2, 'Kiểm tra giữa kỳ - An toàn ứng dụng Web', 'Đề sinh theo ma trận chương 1 & 2, tự lưu câu trả lời theo thời gian thực.', 30, DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_ADD(NOW(), INTERVAL 14 DAY), 2, 'ATTT2026', 1, 1, 1),
  (2, 2, 2, 'Luyện tập SQL, Chuẩn hóa 3NF & Giao dịch', 'Bài kiểm tra ôn tập học phần Hệ quản trị CSDL theo ma trận chương.', 20, DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_ADD(NOW(), INTERVAL 14 DAY), 3, 'CSDL2026', 1, 1, 1);

INSERT INTO ma_tran (bai_kiem_tra_id, chuong_id, muc_do, so_cau) VALUES
  (1, 7, 'nhan_biet', 1),
  (1, 7, 'thong_hieu', 1),
  (1, 8, 'van_dung', 1),
  (2, 11, 'nhan_biet', 1),
  (2, 12, 'thong_hieu', 1),
  (2, 12, 'van_dung', 1);
