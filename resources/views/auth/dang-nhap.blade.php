@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="khung-chinh khung-dang-nhap">
    <div class="hop-dang-nhap">
        <h1>Đăng nhập hệ thống ClassQuiz</h1>
        <p class="ghi-chu-tai-khoan">
            Hệ thống không mở tự đăng ký. Tài khoản sinh viên và giảng viên do Quản trị viên (Thầy/Cô) khởi tạo và cấp phát.
        </p>

        @if (!empty($loiKhoa))
            <div role="alert" class="thong-bao-loi">{{ $loiKhoa }}</div>
        @elseif ($errors->any())
            <div role="alert" class="thong-bao-loi">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="post" action="{{ route('dang-nhap.xu-ly') }}" class="form-dang-nhap">
            @csrf
            <div class="nhom-truong">
                <label for="email">Email đăng nhập</label>
                <input
                    id="email"
                    name="email"
                    type="text"
                    value="{{ old('email', $emailCu ?? '') }}"
                    required
                    autocomplete="username"
                    placeholder="Ví dụ: tan@ued.vn hoặc gv@ued.vn"
                >
            </div>

            <div class="nhom-truong">
                <label for="mat_khau">Mật khẩu</label>
                <input
                    id="mat_khau"
                    name="mat_khau"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Nhập mật khẩu được cấp"
                >
            </div>

            <label class="o-ghi-nho">
                <input type="checkbox" name="ghi_nho" value="1">
                <span>Ghi nhớ đăng nhập</span>
            </label>

            <button type="submit" class="nut-cam nut-rong">Đăng nhập</button>
        </form>

        <div class="tai-khoan-mau-box">
            <strong>Tài khoản mẫu kiểm thử (mật khẩu: <code>matkhau123</code>):</strong>
            <ul>
                <li>Quản trị viên: <code>admin@ued.vn</code></li>
                <li>Giảng viên: <code>gv@ued.vn</code></li>
                <li>Sinh viên: <code>tan@ued.vn</code></li>
            </ul>
        </div>
    </div>
</div>
@endsection
