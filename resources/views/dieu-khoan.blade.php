@extends('layouts.app')

@section('title', 'Điều khoản sử dụng')

@section('content')
<section class="trang-tinh">
    <div class="khung-chinh">
        <div class="trang-tinh__hop">
            <h1 class="trang-tinh__tieu-de">Điều khoản sử dụng</h1>
            <p class="trang-tinh__phu-de">
                Quy định chung dành cho giảng viên, sinh viên và quản trị viên khi tham gia hệ thống thi trắc nghiệm trực tuyến <strong>ClassQuiz</strong>.
            </p>

            <div class="trang-tinh__muc">
                <h2>1. Tài khoản và trách nhiệm người dùng</h2>
                <ul>
                    <li>Tài khoản được cấp bởi quản trị viên hoặc giảng viên phụ trách lớp học phần.</li>
                    <li>Người dùng có trách nhiệm bảo mật thông tin đăng nhập, không chia sẻ tài khoản cho người khác làm bài hộ.</li>
                </ul>
            </div>

            <div class="trang-tinh__muc">
                <h2>2. Quy chế làm bài thi trực tuyến</h2>
                <ul>
                    <li>Thời gian làm bài được tính và kiểm soát trực tiếp từ máy chủ kể từ lúc bắt đầu phiên thi.</li>
                    <li>Hệ thống tự động lưu đáp án định kỳ và tự động thu bài khi hết thời gian quy định.</li>
                    <li>Mọi hành vi can thiệp trái phép vào hệ thống hoặc gian lận sẽ được ghi nhận vào nhật ký bảo mật.</li>
                </ul>
            </div>

            <div class="trang-tinh__muc">
                <h2>3. Sở hữu nội dung học liệu</h2>
                <p>
                    Ngân hàng câu hỏi, đề thi và tài liệu ôn tập thuộc bản quyền của giảng viên và Khoa Toán – Tin; không sao chép hoặc phát tán ra ngoài khi chưa được phép.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection

