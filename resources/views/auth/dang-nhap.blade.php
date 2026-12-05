@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="khung-chinh khung-dang-nhap">
    <div class="hop-dang-nhap">
        <h1>Đăng nhập hệ thống ClassQuiz</h1>
        <p class="ghi-chu-tai-khoan">
            Hệ thống không mở tự đăng ký. Tài khoản sinh viên và giảng viên do Quản trị viên (Thầy/Cô) khởi tạo và cấp phát.
        </p>

        @if (session('thong_bao'))
            <div role="status" class="thong-bao-thanh-cong">{{ session('thong_bao') }}</div>
        @endif

        @if (!empty($loiKhoa))
            <div role="alert" class="thong-bao-loi">{{ $loiKhoa }}</div>
        @elseif ($errors->any())
            <div role="alert" class="thong-bao-loi">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="post" action="{{ route('dang-nhap.xu-ly') }}" class="form-dang-nhap" data-form-xac-thuc>
            @csrf
            <div class="nhom-truong">
                <label for="email">Email đăng nhập <span class="dau-sao-bat-buoc" aria-hidden="true">*</span></label>
                <input
                    id="email"
                    name="email"
                    type="text"
                    value="{{ old('email', $emailCu ?? '') }}"
                    required
                    autocomplete="username"
                    data-ten-truong="Email đăng nhập"
                    aria-describedby="loi-email"
                    placeholder="Ví dụ: tan@ued.vn hoặc gv@ued.vn"
                >
                <div id="loi-email" class="loi-truong-js" data-loi-cho="email" role="alert" hidden></div>
            </div>

            <div class="nhom-truong">
                <label for="mat_khau">Mật khẩu <span class="dau-sao-bat-buoc" aria-hidden="true">*</span></label>
                <div class="o-nhap-mat-khau-phong">
                    <input
                        id="mat_khau"
                        name="mat_khau"
                        type="password"
                        required
                        autocomplete="current-password"
                        data-ten-truong="Mật khẩu"
                        aria-describedby="loi-mat-khau"
                        placeholder="Nhập mật khẩu được cấp"
                    >
                    <button
                        type="button"
                        class="nut-hien-mat-khau"
                        data-toggle-password="mat_khau"
                        aria-label="Hiện mật khẩu"
                        aria-pressed="false"
                    >
                        <svg class="icon-mat-mo" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg class="icon-mat-dong" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                            <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                            <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                            <path d="m2 2 20 20" />
                        </svg>
                    </button>
                </div>
                <div id="loi-mat-khau" class="loi-truong-js" data-loi-cho="mat_khau" role="alert" hidden></div>
            </div>

            <div class="hang-tuy-chon-dang-nhap">
                <label class="o-ghi-nho">
                    <input type="checkbox" name="ghi_nho" value="1" @checked(old('ghi_nho'))>
                    <span>Ghi nhớ đăng nhập</span>
                </label>
                <a href="{{ route('quen-mat-khau') }}" class="lien-ket-xac-thuc">Quên mật khẩu?</a>
            </div>

            <button type="submit" class="nut-cam nut-rong">Đăng nhập</button>
        </form>

        <div class="tai-khoan-mau-box">
            <strong>Tài khoản mẫu kiểm thử (mật khẩu: <code>matkhau123</code>):</strong>
            <ul>
                <li>Quản trị viên: <code>admin@ued.vn</code></li>
                <li>Giảng viên: <code>gv@ued.vn</code></li>
                <li>Sinh viên: <code>tan@ued.vn</code>, <code>chau@ued.vn</code></li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/xac-thuc.js') }}" defer></script>
@endpush
