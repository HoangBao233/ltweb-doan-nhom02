<?php

namespace Database\Seeders;

use App\Models\BaiKiemTra;
use App\Models\CauHoi;
use App\Models\Chuong;
use App\Models\HocPhan;
use App\Models\Lop;
use App\Models\LuaChon;
use App\Models\MaTran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $matKhau = Hash::make('matkhau123');

        // 1. Tài khoản mẫu đủ 3 vai trò (Admin tạo tài khoản, không mở tự đăng ký)
        $admin = User::create([
            'ma_so' => 'QT001',
            'ten_tai_khoan' => 'admin',
            'ho' => 'Quản trị viên',
            'ten_dem_va_ten' => 'Hệ thống',
            'ho_ten' => 'Quản trị viên Hệ thống',
            'email' => 'admin@ued.vn',
            'email_khoi_phuc' => 'admin.classquiz@ued.vn',
            'quoc_gia' => 'VN',
            'mui_gio' => 'Asia/Ho_Chi_Minh',
            'don_vi' => 'Khoa Toán – Tin, Trường ĐH Sư phạm – ĐH Đà Nẵng',
            'mat_khau' => $matKhau,
            'vai_tro' => 'quan_tri',
            'hoat_dong' => true,
        ]);

        $giangVien = User::create([
            'ma_so' => 'GV001',
            'ten_tai_khoan' => 'gv',
            'ho' => 'Nguyễn',
            'ten_dem_va_ten' => 'Minh Đức',
            'ho_ten' => 'Giảng viên Khoa Toán - Tin',
            'email' => 'gv@ued.vn',
            'email_khoi_phuc' => 'gv.toantin@ued.vn',
            'quoc_gia' => 'VN',
            'mui_gio' => 'Asia/Ho_Chi_Minh',
            'don_vi' => 'Khoa Toán – Tin, Trường ĐH Sư phạm – ĐH Đà Nẵng',
            'mat_khau' => $matKhau,
            'vai_tro' => 'giang_vien',
            'hoat_dong' => true,
        ]);

        $bao = User::create([
            'ma_so' => '3120124003',
            'ten_tai_khoan' => 'bao',
            'ho' => 'Lê',
            'ten_dem_va_ten' => 'Hoàng Bảo',
            'ho_ten' => 'Lê Hoàng Bảo',
            'email' => 'bao@ued.vn',
            'email_khoi_phuc' => 'bao.le@ued.vn',
            'quoc_gia' => 'VN',
            'mui_gio' => 'Asia/Ho_Chi_Minh',
            'don_vi' => 'Lớp 24CNTT, Khoa Toán – Tin',
            'mat_khau' => $matKhau,
            'vai_tro' => 'sinh_vien',
            'hoat_dong' => true,
        ]);

        $chau = User::create([
            'ma_so' => '3120124006',
            'ten_tai_khoan' => 'chau',
            'ho' => 'Lê Thị',
            'ten_dem_va_ten' => 'Xuân Châu',
            'ho_ten' => 'Lê Thị Xuân Châu',
            'email' => 'chau@ued.vn',
            'email_khoi_phuc' => 'chau.xuanchau@ued.vn',
            'quoc_gia' => 'VN',
            'mui_gio' => 'Asia/Ho_Chi_Minh',
            'don_vi' => 'Lớp 24CNTT, Khoa Toán – Tin',
            'mat_khau' => $matKhau,
            'vai_tro' => 'sinh_vien',
            'hoat_dong' => true,
        ]);

        $tan = User::create([
            'ma_so' => '3120124027',
            'ten_tai_khoan' => 'tan',
            'ho' => 'Nguyễn',
            'ten_dem_va_ten' => 'Cảnh Tấn',
            'ho_ten' => 'Nguyễn Cảnh Tấn',
            'email' => 'tan@ued.vn',
            'email_khoi_phuc' => 'tan.recovery@ued.vn',
            'quoc_gia' => 'VN',
            'mui_gio' => 'Asia/Ho_Chi_Minh',
            'don_vi' => 'Lớp 24CNTT, Khoa Toán – Tin',
            'mat_khau' => $matKhau,
            'vai_tro' => 'sinh_vien',
            'hoat_dong' => true,
        ]);

        $thinh = User::create([
            'ma_so' => '3120222126',
            'ten_tai_khoan' => 'thinh',
            'ho' => 'Nguyễn',
            'ten_dem_va_ten' => 'Tiến Thịnh',
            'ho_ten' => 'Nguyễn Tiến Thịnh',
            'email' => 'thinh@ued.vn',
            'email_khoi_phuc' => 'thinh.nguyen@ued.vn',
            'quoc_gia' => 'VN',
            'mui_gio' => 'Asia/Ho_Chi_Minh',
            'don_vi' => 'Lớp 22CNTT, Khoa Toán – Tin',
            'mat_khau' => $matKhau,
            'vai_tro' => 'sinh_vien',
            'hoat_dong' => true,
        ]);

        $lan = User::create([
            'ma_so' => '3120124011',
            'ten_tai_khoan' => 'lan',
            'ho' => 'Nguyễn Thị',
            'ten_dem_va_ten' => 'Lan',
            'ho_ten' => 'Nguyễn Thị Lan',
            'email' => 'lan@ued.vn',
            'email_khoi_phuc' => 'lan.nguyen@ued.vn',
            'quoc_gia' => 'VN',
            'mui_gio' => 'Asia/Ho_Chi_Minh',
            'mat_khau' => $matKhau,
            'vai_tro' => 'sinh_vien',
            'hoat_dong' => true,
        ]);

        $an = User::create([
            'ma_so' => '3120124012',
            'ten_tai_khoan' => 'an',
            'ho' => 'Trần Văn',
            'ten_dem_va_ten' => 'An',
            'ho_ten' => 'Trần Văn An',
            'email' => 'an@ued.vn',
            'email_khoi_phuc' => 'an.tran@ued.vn',
            'quoc_gia' => 'VN',
            'mui_gio' => 'Asia/Ho_Chi_Minh',
            'mat_khau' => $matKhau,
            'vai_tro' => 'sinh_vien',
            'hoat_dong' => true,
        ]);

        // Tài khoản bị tạm khóa để kiểm thử từ chối đăng nhập / khôi phục
        User::create([
            'ma_so' => 'SV_KHOA',
            'ten_tai_khoan' => 'khoa',
            'ho' => 'Tài khoản',
            'ten_dem_va_ten' => 'Tạm khóa',
            'ho_ten' => 'Tài khoản Tạm khóa',
            'email' => 'khoa@ued.vn',
            'email_khoi_phuc' => 'khoa.tam@ued.vn',
            'quoc_gia' => 'VN',
            'mui_gio' => 'Asia/Ho_Chi_Minh',
            'mat_khau' => $matKhau,
            'vai_tro' => 'sinh_vien',
            'hoat_dong' => false,
        ]);

        // 2. 10 Học phần bằng Tiếng Việt (khớp cấu trúc menu Header ClassQuiz)
        $dsHocPhan = [
            ['IT101', 'Kiến trúc máy tính', 'kien-truc-may-tinh', 'Tổng quan về cấu trúc CPU, bộ nhớ, tập lệnh và tổ chức máy tính.', 3, 1],
            ['IT102', 'Hệ điều hành', 'he-dieu-hanh', 'Tiến trình, luồng, định thời CPU, quản lý bộ nhớ và hệ thống tệp.', 3, 2],
            ['IT103', 'Mã nguồn mở', 'ma-nguon-mo', 'Linux, giấy phép phần mềm tự do, Git và công cụ mã nguồn mở.', 2, 3],
            ['IT104', 'An toàn thông tin', 'an-toan-thong-tin', 'Mật mã học cơ bản, an toàn ứng dụng web, OWASP và bảo vệ hệ thống.', 3, 4],
            ['IT105', 'Lập trình nâng cao', 'lap-trinh-nang-cao', 'Lập trình hướng đối tượng, cấu trúc dữ liệu và giải thuật nâng cao.', 3, 5],
            ['IT106', 'Hệ quản trị CSDL', 'he-quan-tri-csdl', 'Mô hình quan hệ, SQL, chuẩn hóa dữ liệu, giao dịch và chỉ mục.', 3, 6],
            ['IT107', 'Lập trình Python cơ bản', 'lap-trinh-python-co-ban', 'Cú pháp Python, kiểu dữ liệu, hàm, tệp và lập trình căn bản.', 3, 7],
            ['IT108', 'Internet vạn vật (IoT)', 'internet-van-vat', 'Cảm biến, vi điều khiển, giao thức MQTT/HTTP và hệ thống nhúng.', 3, 8],
            ['IT109', 'Công nghệ số cơ bản', 'cong-nghe-so-co-ban', 'Chuyển đổi số, điện toán đám mây và kỹ năng công dân số.', 2, 9],
            ['IT110', 'Python phân tích dữ liệu', 'python-phan-tich-du-lieu', 'NumPy, Pandas, trực quan hóa dữ liệu và thống kê ứng dụng.', 3, 10],
        ];

        $mapHocPhan = [];
        $mapChuong = [];

        foreach ($dsHocPhan as [$ma, $ten, $slug, $moTa, $tinChi, $thuTu]) {
            $hp = HocPhan::create([
                'ma_hp' => $ma,
                'ten' => $ten,
                'slug' => $slug,
                'mo_ta' => $moTa,
                'so_tin_chi' => $tinChi,
                'thu_tu' => $thuTu,
                'hien_tren_header' => true,
                'giang_vien_id' => $giangVien->id,
            ]);
            $mapHocPhan[$ma] = $hp;

            // Tạo 2 chương mặc định cho mỗi học phần
            $c1 = Chuong::create([
                'hoc_phan_id' => $hp->id,
                'thu_tu' => 1,
                'ten' => 'Chương 1: Khái niệm nền tảng - ' . $ten,
                'mo_ta' => 'Kiến thức cốt lõi nhập môn học phần ' . $ten,
            ]);
            $c2 = Chuong::create([
                'hoc_phan_id' => $hp->id,
                'thu_tu' => 2,
                'ten' => 'Chương 2: Ứng dụng và thực hành - ' . $ten,
                'mo_ta' => 'Bài tập vận dụng và tình huống thực tế của ' . $ten,
            ]);
            $mapChuong[$ma] = [$c1, $c2];
        }

        // 3. Tạo 45 câu hỏi trắc nghiệm thật (>= 30 dòng thực thể chính theo yêu cầu đồ án)
        $nganHangMau = [
            // Kiến trúc máy tính (IT101)
            ['IT101', 0, 'mot_dap_an', 'nhan_biet', 'Bộ phận nào trong CPU thực hiện các phép toán số học và logic?', ['ALU (Arithmetic Logic Unit)', 'Control Unit (CU)', 'Thanh ghi MAR', 'Bộ nhớ đệm L3'], [0]],
            ['IT101', 0, 'mot_dap_an', 'thong_hieu', 'Trong kiến trúc Von Neumann, lệnh và dữ liệu được lưu trữ như thế nào?', ['Lưu chung trong cùng một bộ nhớ chính', 'Tách riêng hai bộ nhớ vật lý độc lập', 'Chỉ lưu trong thanh ghi CPU', 'Lưu hoàn toàn trên đĩa cứng'], [0]],
            ['IT101', 1, 'nhieu_dap_an', 'van_dung', 'Những thành phần nào sau đây thuộc hệ thống nhớ phân cấp tốc độ cao gần CPU?', ['Thanh ghi (Registers)', 'Bộ nhớ đệm (Cache L1/L2)', 'Ổ cứng cơ học (HDD)', 'Băng từ sao lưu'], [0, 1]],
            ['IT101', 1, 'mot_dap_an', 'nhan_biet', 'Số nhị phân 1010 tương ứng với giá trị thập phân nào?', ['10', '8', '12', '14'], [0]],

            // Hệ điều hành (IT102)
            ['IT102', 0, 'mot_dap_an', 'nhan_biet', 'Trạng thái nào KHÔNG phải là trạng thái cơ bản của tiến trình (Process)?', ['Ready', 'Running', 'Blocked / Waiting', 'Compiled'], [3]],
            ['IT102', 0, 'mot_dap_an', 'thong_hieu', 'Thuật toán định thời CPU nào dễ gây ra hiện tượng đói tài nguyên (Starvation) cho tiến trình dài?', ['SJF (Shortest Job First)', 'Round Robin', 'FCFS (First Come First Served)', 'FIFO hàng đợi công bằng'], [0]],
            ['IT102', 1, 'nhieu_dap_an', 'van_dung', 'Bốn điều kiện Coffman dẫn đến bế tắc (Deadlock) bao gồm những điều kiện nào sau đây?', ['Loại trừ tương hỗ (Mutual Exclusion)', 'Giữ và chờ (Hold and Wait)', 'Không trưng dụng (No Preemption)', 'Độ trễ mạng cao'], [0, 1, 2]],
            ['IT102', 1, 'mot_dap_an', 'thong_hieu', 'Bộ nhớ ảo (Virtual Memory) thường sử dụng kỹ thuật nào để ánh xạ địa chỉ?', ['Phân trang (Paging)', 'Chồng lớp thủ công (Overlay)', 'Nén tệp ZIP', 'Định tuyến gói tin'], [0]],

            // Mã nguồn mở (IT103)
            ['IT103', 0, 'mot_dap_an', 'nhan_biet', 'Lệnh Git nào dùng để tạo một nhánh mới và chuyển ngay sang nhánh đó?', ['git checkout -b <ten-nhanh>', 'git clone <url>', 'git tag -l', 'git merge --abort'], [0]],
            ['IT103', 0, 'mot_dap_an', 'thong_hieu', 'Giấy phép nào yêu cầu mọi phần mềm phái sinh cũng phải giữ nguyên giấy phép mở tương tự (Copyleft)?', ['GNU GPL', 'MIT License', 'BSD 2-Clause', 'Apache 2.0'], [0]],
            ['IT103', 1, 'mot_dap_an', 'nhan_biet', 'Trong Linux, lệnh nào liệt kê chi tiết quyền truy cập tệp và thư mục ẩn?', ['ls -la', 'cd ..', 'pwd', 'touch'], [0]],
            ['IT103', 1, 'nhieu_dap_an', 'van_dung', 'Quy trình chuẩn Git theo nhánh tính năng gồm các bước nào?', ['Tạo nhánh mới từ main', 'Commit thay đổi trên nhánh tính năng', 'Hợp nhất (merge) vào main sau khi kiểm thử', 'Xóa kho lưu trữ cũ mỗi tuần'], [0, 1, 2]],

            // An toàn thông tin (IT104) — đủ câu cho xáo đề ngẫu nhiên nhiều lần làm
            ['IT104', 0, 'mot_dap_an', 'nhan_biet', 'Cờ Cookie nào ngăn không cho mã JavaScript đọc được `document.cookie`?', ['HttpOnly', 'Domain', 'Path', 'Max-Age'], [0]],
            ['IT104', 0, 'mot_dap_an', 'nhan_biet', 'Hàm nào trong PHP dùng để băm mật khẩu an toàn kèm muối ngẫu nhiên (Salt)?', ['password_hash()', 'md5()', 'sha1()', 'base64_encode()'], [0]],
            ['IT104', 0, 'mot_dap_an', 'thong_hieu', 'Biện pháp hiệu quả nhất để chống lỗ hổng SQL Injection trong PHP PDO là gì?', ['Sử dụng Prepared Statement với tham số ràng buộc', 'Chỉ lọc dấu nháy đơn bằng str_replace', 'Ẩn thông báo lỗi bằng @', 'Tắt JavaScript trên trình duyệt'], [0]],
            ['IT104', 0, 'mot_dap_an', 'thong_hieu', 'Vì sao mã đặt lại mật khẩu lưu trong bảng `password_reset_tokens` phải được băm trước khi lưu?', ['Ngăn kẻ xấu dùng trực tiếp token nếu lộ dữ liệu đọc bảng', 'Giúp tăng tốc độ gửi email SMTP', 'Để rút ngắn chuỗi URL gửi người dùng', 'Thay thế hoàn toàn kiểm tra hết hạn'], [0]],
            ['IT104', 1, 'nhieu_dap_an', 'van_dung', 'Các header bảo mật HTTP nào giúp chống XSS và giả mạo kiểu nội dung?', ['Content-Security-Policy', 'X-Content-Type-Options: nosniff', 'X-Powered-By: PHP', 'Access-Control-Allow-Origin: *'], [0, 1]],
            ['IT104', 1, 'nhieu_dap_an', 'van_dung', 'Những biện pháp nào giúp bảo vệ luồng Quên mật khẩu an toàn?', ['Trả về thông báo chung không tiết lộ email có tồn tại hay không', 'Token có thời hạn sử dụng ngắn và tự xóa sau khi dùng', 'Hiển thị trực tiếp mật khẩu cũ cho người dùng xem lại', 'Gửi token dạng số 4 chữ số không giới hạn số lần thử'], [0, 1]],
            ['IT104', 1, 'mot_dap_an', 'thong_hieu', 'Mã trạng thái HTTP 403 dùng để biểu thị điều gì?', ['Từ chối truy cập do thiếu quyền hoặc sai mã CSRF', 'Không tìm thấy trang', 'Lỗi cú pháp SQL', 'Chuyển hướng tạm thời'], [0]],

            // Lập trình nâng cao (IT105)
            ['IT105', 0, 'mot_dap_an', 'nhan_biet', 'Độ phức tạp thời gian trung bình của thuật toán tìm kiếm nhị phân (Binary Search) là bao nhiêu?', ['O(log n)', 'O(n)', 'O(n^2)', 'O(1)'], [0]],
            ['IT105', 0, 'mot_dap_an', 'thong_hieu', 'Cấu trúc dữ liệu nào hoạt động theo nguyên tắc LIFO (Vào sau ra trước)?', ['Ngăn xếp (Stack)', 'Hàng đợi (Queue)', 'Danh sách liên kết đơn', 'Bảng băm (Hash Table)'], [0]],
            ['IT105', 1, 'mot_dap_an', 'van_dung', 'Trong lập trình hướng đối tượng, tính đa hình (Polymorphism) cho phép điều gì?', ['Cùng một lời gọi phương thức nhưng hành vi thay đổi tùy đối tượng thực tế', 'Lưu toàn bộ hàm vào biến toàn cục', 'Ép mọi thuộc tính thành public', 'Không cần kế thừa vẫn truy cập được private'], [0]],
            ['IT105', 1, 'nhieu_dap_an', 'thong_hieu', 'Trong kiến trúc MVC của Laravel, các lớp nào đảm nhận từng vai trò đúng?', ['Model: Tương tác CSDL và nghiệp vụ dữ liệu', 'View (Blade): Hiển thị giao diện HTML', 'Controller: Tiếp nhận request và điều phối', 'CSS: Truy vấn trực tiếp bảng MySQL'], [0, 1, 2]],

            // Hệ quản trị CSDL (IT106)
            ['IT106', 0, 'mot_dap_an', 'nhan_biet', 'Mã lỗi MySQL 1451 thường xảy ra khi nào?', ['Xóa hoặc cập nhật bản ghi cha đang bị khóa ngoại tham chiếu', 'Chèn trùng giá trị cột UNIQUE', 'Sai tên bảng CSDL', 'Vượt quá giới hạn ký tự VARCHAR'], [0]],
            ['IT106', 0, 'mot_dap_an', 'nhan_biet', 'Điều kiện tiên quyết để một bảng đạt dạng chuẩn 3 (3NF) là gì?', ['Đạt 2NF và không có phụ thuộc bắc cầu vào khóa chính', 'Không cần khóa chính', 'Mọi cột đều cho phép giá trị NULL', 'Gộp nhiều bảng thành một bảng duy nhất'], [0]],
            ['IT106', 0, 'mot_dap_an', 'thong_hieu', 'Nhóm lệnh `beginTransaction()`, `commit()`, `rollBack()` dùng để đảm bảo tính chất nào?', ['Tính nguyên tử (Atomicity) của giao dịch', 'Tăng kích thước ổ cứng', 'Tự động sao lưu sang GitHub', 'Mã hóa mật khẩu người dùng'], [0]],
            ['IT106', 1, 'mot_dap_an', 'van_dung', 'Câu lệnh nào đảm bảo trừ tồn kho an toàn khi 2 người mua cùng lúc?', ['UPDATE san_pham SET ton_kho = ton_kho - 1 WHERE id = ? AND ton_kho >= 1', 'SELECT ton_kho rồi sau đó mới UPDATE không có điều kiện WHERE', 'DELETE FROM san_pham rồi INSERT lại', 'Dùng biến session kiểm tra trước'], [0]],
            ['IT106', 1, 'nhieu_dap_an', 'nhan_biet', 'Các ràng buộc toàn vẹn chuẩn trong CSDL quan hệ gồm những gì?', ['PRIMARY KEY', 'FOREIGN KEY', 'UNIQUE và CHECK', 'BORDER-RADIUS'], [0, 1, 2]],
            ['IT106', 1, 'mot_dap_an', 'thong_hieu', 'Mục đích chính của ràng buộc CHECK trong MySQL / MariaDB là gì?', ['Kiểm tra điều kiện hợp lệ miền giá trị của dữ liệu trước khi lưu', 'Tăng kích thước bộ nhớ đệm query cache', 'Tự động tạo giao diện biểu mẫu HTML', 'Thay thế hoàn toàn khóa ngoại'], [0]],

            // Lập trình Python cơ bản (IT107)
            ['IT107', 0, 'mot_dap_an', 'nhan_biet', 'Kiểu dữ liệu nào trong Python là bất biến (immutable)?', ['tuple', 'list', 'dict', 'set'], [0]],
            ['IT107', 0, 'mot_dap_an', 'thong_hieu', 'Kết quả của biểu thức `[x * 2 for x in range(3)]` trong Python là gì?', ['[0, 2, 4]', '[2, 4, 6]', '[0, 1, 2]', '(0, 2, 4)'], [0]],
            ['IT107', 1, 'mot_dap_an', 'van_dung', 'Từ khóa nào dùng để bắt ngoại lệ trong Python?', ['try ... except', 'try ... catch', 'begin ... rescue', 'if ... error'], [0]],
            ['IT107', 1, 'nhieu_dap_an', 'thong_hieu', 'Những cấu trúc nào hỗ trợ vòng lặp trong Python?', ['for', 'while', 'switch', 'repeat-until'], [0, 1]],

            // Internet vạn vật IoT (IT108)
            ['IT108', 0, 'mot_dap_an', 'nhan_biet', 'Giao thức nhắn tin nhẹ dạng Publish/Subscribe phổ biến nhất trong IoT là gì?', ['MQTT', 'FTP', 'SMTP', 'POP3'], [0]],
            ['IT108', 0, 'mot_dap_an', 'thong_hieu', 'Cảm biến DHT11 / DHT22 thường dùng để đo đại lượng nào?', ['Nhiệt độ và độ ẩm không khí', 'Tốc độ gió trên 100 km/h', 'Áp suất lốp xe ô tô', 'Cường độ phóng xạ'], [0]],
            ['IT108', 1, 'mot_dap_an', 'van_dung', 'Thành phần nào đóng vai trò trung gian phân phối bản tin trong mạng MQTT?', ['MQTT Broker', 'DNS Server', 'DHCP Client', 'ARP Cache'], [0]],
            ['IT108', 1, 'mot_dap_an', 'nhan_biet', 'Vi điều khiển ESP32 tích hợp sẵn kết nối không dây nào?', ['Wi-Fi và Bluetooth', 'Chỉ có cổng RS232', 'Mạng vệ tinh 5G', 'Cáp quang đơn mode'], [0]],

            // Công nghệ số cơ bản (IT109)
            ['IT109', 0, 'mot_dap_an', 'nhan_biet', 'Mô hình điện toán đám mây SaaS viết tắt của cụm từ nào?', ['Software as a Service', 'Storage as a Server', 'Security as a System', 'Script as a Service'], [0]],
            ['IT109', 0, 'mot_dap_an', 'thong_hieu', 'Xác thực hai yếu tố (2FA) giúp tăng cường bảo mật tài khoản bằng cách nào?', ['Yêu cầu thêm lớp xác minh ngoài mật khẩu (OTP, ứng dụng, khóa vật lý)', 'Lưu mật khẩu dạng văn bản thuần', 'Đặt mật khẩu 4 ký tự dễ nhớ', 'Tắt kết nối HTTPS'], [0]],
            ['IT109', 1, 'mot_dap_an', 'van_dung', 'Hành động nào giúp phòng tránh rủi ro lừa đảo giả mạo (Phishing) hiệu quả nhất?', ['Kiểm tra kỹ tên miền URL chính xác trước khi nhập mật khẩu', 'Nhấp vào mọi liên kết rút gọn nhận qua tin nhắn lạ', 'Dùng chung một mật khẩu cho mọi tài khoản', 'Gửi mã OTP qua chat cho người lạ tự xưng quản trị viên'], [0]],
            ['IT109', 1, 'nhieu_dap_an', 'nhan_biet', 'Những công cụ nào hỗ trợ lưu trữ và đồng bộ tài liệu đám mây phổ biến?', ['Google Drive', 'Microsoft OneDrive', 'Notepad cục bộ không đồng bộ', 'Máy in nhiệt'], [0, 1]],

            // Python phân tích dữ liệu (IT110)
            ['IT110', 0, 'mot_dap_an', 'nhan_biet', 'Thư viện Python nào cung cấp cấu trúc DataFrame để xử lý bảng dữ liệu?', ['Pandas', 'Requests', 'Pygame', 'Tkinter'], [0]],
            ['IT110', 0, 'mot_dap_an', 'thong_hieu', 'Thư viện NumPy trong Python tối ưu đặc biệt cho cấu trúc dữ liệu nào?', ['Mảng nhiều chiều đồng nhất (ndarray)', 'Cây DOM HTML', 'Tệp cấu hình Apache .htaccess', 'Bảng phân giải tên miền DNS'], [0]],
            ['IT110', 1, 'mot_dap_an', 'thong_hieu', 'Phương thức nào trong Pandas dùng để loại bỏ các dòng chứa giá trị thiếu (NaN)?', ['df.dropna()', 'df.describe()', 'df.head()', 'df.to_csv()'], [0]],
            ['IT110', 1, 'mot_dap_an', 'van_dung', 'Hàm nào trong Pandas dùng để gom nhóm và tính tổng hợp dữ liệu theo một cột phân loại?', ['df.groupby()', 'df.rename()', 'df.sample()', 'df.drop_duplicates()'], [0]],
        ];

        foreach ($nganHangMau as [$maHp, $idxChuong, $loai, $mucDo, $noiDung, $dsLuaChon, $dapAnDung]) {
            $chuong = $mapChuong[$maHp][$idxChuong];
            $ch = CauHoi::create([
                'chuong_id' => $chuong->id,
                'giang_vien_id' => $giangVien->id,
                'loai' => $loai,
                'muc_do' => $mucDo,
                'noi_dung' => $noiDung,
                'giai_thich' => 'Giải thích tham khảo cho câu hỏi học phần ' . $maHp,
            ]);

            foreach ($dsLuaChon as $idx => $textLuaChon) {
                LuaChon::create([
                    'cau_hoi_id' => $ch->id,
                    'noi_dung' => $textLuaChon,
                    'la_dap_an' => in_array($idx, $dapAnDung, true),
                    'thu_tu' => $idx + 1,
                ]);
            }
        }

        // 4. Tạo Lớp học mẫu & Ghi danh sinh viên & Bài kiểm tra kèm Ma trận
        $lopATTT = Lop::create([
            'hoc_phan_id' => $mapHocPhan['IT104']->id,
            'giang_vien_id' => $giangVien->id,
            'ma_lop' => '261IT10401',
            'ten_lop' => 'An toàn thông tin - Nhóm 02',
            'hoc_ky' => 'HK1',
            'nam_hoc' => '2026-2027',
        ]);

        $lopCSDL = Lop::create([
            'hoc_phan_id' => $mapHocPhan['IT106']->id,
            'giang_vien_id' => $giangVien->id,
            'ma_lop' => '261IT10601',
            'ten_lop' => 'Hệ quản trị CSDL - Nhóm 02',
            'hoc_ky' => 'HK1',
            'nam_hoc' => '2026-2027',
        ]);

        $lopATTT->sinhViens()->attach([$bao->id, $chau->id, $tan->id, $thinh->id, $lan->id, $an->id]);
        $lopCSDL->sinhViens()->attach([$chau->id, $tan->id, $lan->id]);

        $baiKT = BaiKiemTra::create([
            'lop_id' => $lopATTT->id,
            'giang_vien_id' => $giangVien->id,
            'tieu_de' => 'Kiểm tra giữa kỳ - An toàn ứng dụng Web',
            'mo_ta' => 'Đề sinh theo ma trận chương 1 & 2, tự lưu câu trả lời theo thời gian thực.',
            'thoi_gian_phut' => 30,
            'mo_luc' => now()->subDay(),
            'dong_luc' => now()->addDays(14),
            'so_lan_toi_da' => 2,
            'mat_khau_phong' => 'ATTT2026',
            'cho_xem_dap_an' => true,
            'xao_cau' => true,
            'xao_dap_an' => true,
        ]);

        MaTran::create([
            'bai_kiem_tra_id' => $baiKT->id,
            'chuong_id' => $mapChuong['IT104'][0]->id,
            'muc_do' => 'nhan_biet',
            'so_cau' => 1,
        ]);
        MaTran::create([
            'bai_kiem_tra_id' => $baiKT->id,
            'chuong_id' => $mapChuong['IT104'][0]->id,
            'muc_do' => 'thong_hieu',
            'so_cau' => 1,
        ]);
        MaTran::create([
            'bai_kiem_tra_id' => $baiKT->id,
            'chuong_id' => $mapChuong['IT104'][1]->id,
            'muc_do' => 'van_dung',
            'so_cau' => 1,
        ]);

        $baiKTCSDL = BaiKiemTra::create([
            'lop_id' => $lopCSDL->id,
            'giang_vien_id' => $giangVien->id,
            'tieu_de' => 'Luyện tập SQL, Chuẩn hóa 3NF & Giao dịch',
            'mo_ta' => 'Bài kiểm tra ôn tập học phần Hệ quản trị CSDL theo ma trận chương.',
            'thoi_gian_phut' => 20,
            'mo_luc' => now()->subDay(),
            'dong_luc' => now()->addDays(14),
            'so_lan_toi_da' => 3,
            'mat_khau_phong' => 'CSDL2026',
            'cho_xem_dap_an' => true,
            'xao_cau' => true,
            'xao_dap_an' => true,
        ]);

        MaTran::create([
            'bai_kiem_tra_id' => $baiKTCSDL->id,
            'chuong_id' => $mapChuong['IT106'][0]->id,
            'muc_do' => 'nhan_biet',
            'so_cau' => 1,
        ]);
        MaTran::create([
            'bai_kiem_tra_id' => $baiKTCSDL->id,
            'chuong_id' => $mapChuong['IT106'][1]->id,
            'muc_do' => 'thong_hieu',
            'so_cau' => 1,
        ]);
        MaTran::create([
            'bai_kiem_tra_id' => $baiKTCSDL->id,
            'chuong_id' => $mapChuong['IT106'][1]->id,
            'muc_do' => 'van_dung',
            'so_cau' => 1,
        ]);

        $this->call(ThongKeMauSeeder::class);
    }
}
