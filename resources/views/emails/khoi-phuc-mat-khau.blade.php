<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Khôi phục mật khẩu | ClassQuiz</title>
</head>
<body>
    <h2>Khôi phục mật khẩu tài khoản ClassQuiz</h2>

    <p>Xin chào <strong>{{ $user->ho_ten }}</strong>,</p>

    <p>
        Hệ thống vừa nhận được yêu cầu đặt lại mật khẩu cho tài khoản <strong>{{ $user->email }}</strong>
        trên nền tảng thi trắc nghiệm trực tuyến ClassQuiz.
    </p>

    <p>
        Vui lòng truy cập liên kết bên dưới để thiết lập mật khẩu mới:
    </p>

    <p>
        <a href="{{ $urlDatLai }}">{{ $urlDatLai }}</a>
    </p>

    <p>
        Liên kết này có hiệu lực trong vòng <strong>{{ $hanPhut }} phút</strong> và chỉ sử dụng được một lần duy nhất.
    </p>

    <p>
        Nếu bạn không thực hiện yêu cầu này, vui lòng bỏ qua email này; mật khẩu hiện tại của bạn vẫn an toàn.
    </p>

    <hr>
    <p>Trân trọng,<br>Đội ngũ kỹ thuật ClassQuiz — Khoa Toán – Tin, ĐH Sư phạm – ĐH Đà Nẵng</p>
</body>
</html>
