@extends('layouts.app')

@section('title', 'Đặt lại mật khẩu')

@section('content')
<div class="khung-chinh khung-dang-nhap">
    <div class="hop-dang-nhap">
        <h1>Đặt lại mật khẩu mới</h1>
        <p class="ghi-chu-tai-khoan">
            Thiết lập mật khẩu mới có độ dài tối thiểu 8 ký tự cho tài khoản ClassQuiz của bạn.
        </p>

        @if (! ($tokenHopLe ?? false))
            <div role="alert" class="thong-bao-loi">
                {{ $errors->first() ?: ($loiToken ?? 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.') }}
            </div>

            <a href="{{ route('quen-mat-khau') }}" class="nut-cam nut-rong nut-quay-lai-xac-thuc">
                Gửi lại yêu cầu quên mật khẩu
            </a>

            <div class="chan-hop-dang-nhap">
                <a href="{{ route('dang-nhap') }}" class="lien-ket-xac-thuc">&larr; Quay lại đăng nhập</a>
            </div>
        @else
            @if ($errors->any())
                <div role="alert" class="thong-bao-loi">
                    @foreach ($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form method="post" action="{{ route('dat-lai-mat-khau.cap-nhat') }}" class="form-dang-nhap" data-form-xac-thuc>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="nhom-truong">
                    <label for="email">Email tài khoản <span class="dau-sao-bat-buoc" aria-hidden="true">*</span></label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $email) }}"
                        required
                        readonly
                        autocomplete="email"
                        data-ten-truong="Email tài khoản"
                        aria-describedby="loi-email"
                    >
                    <div id="loi-email" class="loi-truong-js" data-loi-cho="email" role="alert" hidden></div>
                </div>

                <div class="nhom-truong">
                    <label for="mat_khau">Mật khẩu mới <span class="dau-sao-bat-buoc" aria-hidden="true">*</span></label>
                    <div class="o-nhap-mat-khau-phong">
                        <input
                            id="mat_khau"
                            name="mat_khau"
                            type="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            data-ten-truong="Mật khẩu mới"
                            aria-describedby="loi-mat-khau"
                            placeholder="Nhập ít nhất 8 ký tự"
                        >
                        <button
                            type="button"
                            class="nut-hien-mat-khau"
                            data-toggle-password="mat_khau"
                            aria-label="Hiện mật khẩu mới"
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

                <div class="nhom-truong">
                    <label for="mat_khau_confirmation">Xác nhận mật khẩu mới <span class="dau-sao-bat-buoc" aria-hidden="true">*</span></label>
                    <div class="o-nhap-mat-khau-phong">
                        <input
                            id="mat_khau_confirmation"
                            name="mat_khau_confirmation"
                            type="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            data-ten-truong="Xác nhận mật khẩu mới"
                            data-khop-voi="mat_khau"
                            aria-describedby="loi-mat-khau-xac-nhan"
                            placeholder="Nhập lại mật khẩu mới"
                        >
                        <button
                            type="button"
                            class="nut-hien-mat-khau"
                            data-toggle-password="mat_khau_confirmation"
                            aria-label="Hiện mật khẩu xác nhận"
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
                    <div id="loi-mat-khau-xac-nhan" class="loi-truong-js" data-loi-cho="mat_khau_confirmation" role="alert" hidden></div>
                </div>

                <button type="submit" class="nut-cam nut-rong">Cập nhật mật khẩu mới</button>
            </form>

            <div class="chan-hop-dang-nhap">
                <a href="{{ route('dang-nhap') }}" class="lien-ket-xac-thuc">&larr; Quay lại đăng nhập</a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/xac-thuc.js') }}" defer></script>
@endpush
