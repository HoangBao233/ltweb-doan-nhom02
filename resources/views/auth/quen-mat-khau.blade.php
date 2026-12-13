@extends('layouts.app')

@section('title', 'Quên mật khẩu')

@section('content')
<div class="khung-chinh khung-dang-nhap">
    <div class="hop-dang-nhap">
        <h1>Quên mật khẩu</h1>
        <p class="ghi-chu-tai-khoan">
            Nhập địa chỉ email đã lưu trong hồ sơ để nhận liên kết đặt lại mật khẩu mới.
        </p>

        @if (session('thong_bao'))
            <div role="status" class="thong-bao-thanh-cong">{{ session('thong_bao') }}</div>
        @endif

        @if ($errors->any())
            <div role="alert" class="thong-bao-loi">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        @if (app()->environment('local') && config('mail.default') === 'log' && ! \App\Support\CauHinhMailSmtp::doc()['da_kich_hoat'])
            <div class="ghi-chu-hop-thoai-nho">
                Môi trường phát triển đang dùng <code>MAIL_MAILER=log</code>: sau khi gửi yêu cầu cho tài khoản hợp lệ, mở <code>storage/logs/laravel.log</code> để lấy liên kết đặt lại mật khẩu (hoặc bật Gmail SMTP trong Quản trị hệ thống).
            </div>
        @endif

        <form method="post" action="{{ route('quen-mat-khau.gui') }}" class="form-dang-nhap" data-form-xac-thuc>
            @csrf
            <div class="nhom-truong">
                <label for="email">Địa chỉ email <span class="dau-sao-bat-buoc" aria-hidden="true">*</span></label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    data-ten-truong="Địa chỉ email"
                    aria-describedby="loi-email"
                    placeholder="Nhập địa chỉ email"
                >
                <div id="loi-email" class="loi-truong-js" data-loi-cho="email" role="alert" hidden></div>
            </div>

            <button type="submit" class="nut-cam nut-rong">Gửi liên kết đặt lại mật khẩu</button>
        </form>

        <div class="chan-hop-dang-nhap">
            <a href="{{ route('dang-nhap') }}" class="lien-ket-xac-thuc">&larr; Quay lại đăng nhập</a>
            <span>Hiệu lực liên kết: {{ (int) config('auth.passwords.users.expire', 60) }} phút</span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/xac-thuc.js') }}" defer></script>
@endpush
