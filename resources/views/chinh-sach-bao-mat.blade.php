@extends('layouts.app')

@section('title', 'Chính sách bảo mật')

@section('content')
<section class="trang-tinh">
    <div class="khung-chinh">
        <div class="trang-tinh__hop">
            <h1 class="trang-tinh__tieu-de">Chính sách bảo mật</h1>
            <p class="trang-tinh__phu-de">
                <strong>ClassQuiz</strong> áp dụng các tiêu chuẩn bảo mật ứng dụng web nhằm bảo vệ tài khoản người dùng và tính toàn vẹn của dữ liệu bài thi.
            </p>

            <div class="trang-tinh__muc">
                <h2>1. Bảo mật mật khẩu và phiên đăng nhập</h2>
                <ul>
                    <li>Mật khẩu người dùng được băm an toàn bằng thuật toán Bcrypt, không lưu dạng văn bản thuần.</li>
                    <li>Cookie phiên làm việc được gắn cờ <code>HttpOnly</code>, <code>SameSite=Lax</code> và tự động hết hạn khi không hoạt động.</li>
                </ul>
            </div>

            <div class="trang-tinh__muc">
                <h2>2. Phòng chống tấn công phổ biến</h2>
                <ul>
                    <li>Mọi biểu mẫu thay đổi dữ liệu đều sử dụng mã xác thực chống giả mạo <code>CSRF</code>.</li>
                    <li>Giới hạn số lần đăng nhập sai liên tiếp (HTTP 429) và ghi nhật ký truy cập trái phép.</li>
                    <li>Dữ liệu hiển thị được lọc chống XSS và áp dụng chính sách Content Security Policy (CSP).</li>
                </ul>
            </div>

            <div class="trang-tinh__muc">
                <h2>3. Liên hệ hỗ trợ</h2>
                <p>
                    Nếu phát hiện sự cố bảo mật hoặc cần hỗ trợ tài khoản, vui lòng liên hệ qua email <strong>support@classquiz.vn</strong> hoặc số điện thoại <strong>0825020006</strong>.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection

