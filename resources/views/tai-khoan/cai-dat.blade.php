@extends('layouts.app')

@section('title', 'Cài đặt')

@section('content')
<div class="khung-chinh khoi-tai-khoan">
    <div class="dau-muc-tai-khoan">
        <h1>Cài đặt</h1>
    </div>

    <div class="khung-cai-dat-2-cot">
        <aside class="thanh-menu-cai-dat" aria-label="Danh mục cài đặt">
            <nav class="menu-cai-dat">
                <a
                    href="{{ route('tai-khoan.cai-dat', ['muc' => 'ho-so']) }}"
                    class="menu-cai-dat__muc {{ $muc === 'ho-so' ? 'dang-chon' : '' }}"
                    @if ($muc === 'ho-so') aria-current="page" @endif
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span>Sửa hồ sơ cá nhân</span>
                </a>

                <a
                    href="{{ route('tai-khoan.cai-dat', ['muc' => 'mat-khau']) }}"
                    class="menu-cai-dat__muc {{ $muc === 'mat-khau' ? 'dang-chon' : '' }}"
                    @if ($muc === 'mat-khau') aria-current="page" @endif
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>Đổi mật khẩu</span>
                </a>

                <a
                    href="{{ route('tai-khoan.cai-dat', ['muc' => 'thong-bao']) }}"
                    class="menu-cai-dat__muc {{ $muc === 'thong-bao' ? 'dang-chon' : '' }}"
                    @if ($muc === 'thong-bao') aria-current="page" @endif
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                    <span>Thông báo &amp; Phòng thi</span>
                </a>
            </nav>
        </aside>

        <div class="noi-dung-cai-dat">
            @if ($muc === 'ho-so')
                <section class="hop-cai-dat" aria-labelledby="tieu-de-sua-ho-so">
                    <h2 id="tieu-de-sua-ho-so">Sửa hồ sơ cá nhân</h2>

                    @if (session('thong_bao_thong_tin'))
                        <div role="status" class="thong-bao-thanh-cong">{{ session('thong_bao_thong_tin') }}</div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="thong-bao-loi">
                            @foreach ($errors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form
                        method="post"
                        action="{{ route('tai-khoan.cap-nhat-thong-tin') }}"
                        enctype="multipart/form-data"
                        class="form-cai-dat"
                    >
                        @csrf

                        <div class="khung-tai-anh-dai-dien">
                            <div class="avatar-ho-so avatar-ho-so--xem-truoc" id="khung-anh-xem-truoc">
                                @if ($user->urlAnhDaiDien())
                                    <img src="{{ $user->urlAnhDaiDien() }}" alt="{{ $user->ho_ten }}" class="avatar-ho-so__anh">
                                @else
                                    <span>{{ mb_strtoupper(mb_substr($user->ho_ten, 0, 1, 'UTF-8'), 'UTF-8') }}</span>
                                @endif
                            </div>

                            <div class="khung-tai-anh-dai-dien__tuy-chon">
                                <label for="anh_dai_dien" class="nhan-anh-dai-dien">Thay đổi ảnh người dùng</label>
                                <div class="cum-nut-tai-anh">
                                    <label for="anh_dai_dien" class="nut-phu-xam nut-chon-anh">Chọn ảnh mới</label>
                                    <input
                                        id="anh_dai_dien"
                                        name="anh_dai_dien"
                                        type="file"
                                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                        class="input-anh-an"
                                        data-preview-avatar="khung-anh-xem-truoc"
                                    >
                                    <span id="ten-tep-anh-chon" class="ten-tep-anh-chon">JPG, PNG hoặc WEBP (tối đa 2MB)</span>
                                </div>

                                @if ($user->anh_dai_dien)
                                    <label class="o-xoa-anh">
                                        <input type="checkbox" name="xoa_anh_dai_dien" value="1">
                                        <span>Xoá ảnh đại diện hiện tại</span>
                                    </label>
                                @endif
                            </div>
                        </div>

                        <div class="luoi-2-cot-form">
                            <div class="nhom-truong">
                                <label for="ho">Họ <span class="dau-sao">*</span></label>
                                <input
                                    id="ho"
                                    name="ho"
                                    type="text"
                                    value="{{ old('ho', $user->hoMacDinh()) }}"
                                    required
                                    maxlength="60"
                                    placeholder="Ví dụ: Nguyễn"
                                >
                            </div>

                            <div class="nhom-truong">
                                <label for="ten_dem_va_ten">Tên đệm và tên <span class="dau-sao">*</span></label>
                                <input
                                    id="ten_dem_va_ten"
                                    name="ten_dem_va_ten"
                                    type="text"
                                    value="{{ old('ten_dem_va_ten', $user->tenDemVaTenMacDinh()) }}"
                                    required
                                    maxlength="100"
                                    placeholder="Ví dụ: Cảnh Tấn"
                                >
                            </div>

                            <div class="nhom-truong">
                                <label for="tai_khoan_ma_so">Tài khoản / Mã số</label>
                                <input
                                    id="tai_khoan_ma_so"
                                    type="text"
                                    value="{{ $user->ma_so ?: $user->email }}"
                                    readonly
                                >
                            </div>

                            <div class="nhom-truong">
                                <label for="email_khoi_phuc">Địa chỉ thư điện tử</label>
                                <input
                                    id="email_khoi_phuc"
                                    name="email_khoi_phuc"
                                    type="email"
                                    value="{{ old('email_khoi_phuc', $user->email_khoi_phuc) }}"
                                    maxlength="191"
                                    placeholder="Ví dụ: tenban@gmail.com"
                                >
                                <small class="chu-dan-nhap">Dùng để nhận mã xác nhận khi quên mật khẩu hoặc thông báo học tập.</small>
                            </div>

                            <div class="nhom-truong">
                                <label for="tinh_thanh">Tỉnh / Thành phố</label>
                                <input
                                    id="tinh_thanh"
                                    name="tinh_thanh"
                                    type="text"
                                    value="{{ old('tinh_thanh', $user->tinh_thanh) }}"
                                    maxlength="120"
                                    placeholder="Ví dụ: TP. Đà Nẵng"
                                >
                            </div>

                            <div class="nhom-truong">
                                <label for="quoc_gia">Quốc gia</label>
                                @php
                                    $quocGiaChon = old('quoc_gia', $user->quoc_gia ?: 'VN');
                                @endphp
                                <select id="quoc_gia" name="quoc_gia">
                                    @foreach ($dsQuocGia as $maQG => $tenQG)
                                        <option value="{{ $maQG }}" @selected($quocGiaChon === $maQG)>{{ $tenQG }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="nhom-truong">
                                <label for="so_dien_thoai">Số điện thoại</label>
                                <input
                                    id="so_dien_thoai"
                                    name="so_dien_thoai"
                                    type="text"
                                    value="{{ old('so_dien_thoai', $user->so_dien_thoai) }}"
                                    maxlength="20"
                                    placeholder="Ví dụ: 0905xxxxxx"
                                >
                            </div>

                            <div class="nhom-truong">
                                <label for="mui_gio">Múi giờ</label>
                                @php
                                    $muiGioChon = old('mui_gio', $user->mui_gio ?: 'Asia/Ho_Chi_Minh');
                                @endphp
                                <select id="mui_gio" name="mui_gio">
                                    @foreach ($dsMuiGio as $maMG => $tenMG)
                                        <option value="{{ $maMG }}" @selected($muiGioChon === $maMG)>{{ $tenMG }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="nhom-truong">
                                <label for="don_vi">Đơn vị / Khoa – Trường</label>
                                <input
                                    id="don_vi"
                                    name="don_vi"
                                    type="text"
                                    value="{{ old('don_vi', $user->don_vi) }}"
                                    maxlength="150"
                                    placeholder="Ví dụ: Khoa Toán – Tin, ĐH Sư phạm Đà Nẵng"
                                >
                            </div>

                            <div class="nhom-truong">
                                <label for="lien_ket_ca_nhan">Liên kết cá nhân</label>
                                <input
                                    id="lien_ket_ca_nhan"
                                    name="lien_ket_ca_nhan"
                                    type="url"
                                    value="{{ old('lien_ket_ca_nhan', $user->lien_ket_ca_nhan) }}"
                                    maxlength="255"
                                    placeholder="https://github.com/..."
                                >
                            </div>
                        </div>

                        <div class="nhom-truong">
                            <label for="mo_ta">Mô tả</label>
                            <textarea
                                id="mo_ta"
                                name="mo_ta"
                                rows="4"
                                maxlength="1000"
                                placeholder="Giới thiệu ngắn về bản thân, sở thích học tập hoặc ghi chú liên hệ..."
                            >{{ old('mo_ta', $user->mo_ta) }}</textarea>
                        </div>

                        <div class="hang-nut-luu-cai-dat">
                            <button type="submit" class="nut-chinh-cam">Lưu hồ sơ</button>
                        </div>
                    </form>
                </section>
            @elseif ($muc === 'mat-khau')
                <section class="hop-cai-dat" aria-labelledby="tieu-de-doi-mat-khau">
                    <h2 id="tieu-de-doi-mat-khau">Đổi mật khẩu</h2>

                    @if (session('thong_bao_mat_khau'))
                        <div role="status" class="thong-bao-thanh-cong">{{ session('thong_bao_mat_khau') }}</div>
                    @endif

                    @if ($errors->has('mat_khau_hien_tai') || $errors->has('mat_khau_moi'))
                        <div role="alert" class="thong-bao-loi">
                            @foreach (['mat_khau_hien_tai', 'mat_khau_moi'] as $truong)
                                @foreach ($errors->get($truong) as $err)
                                    <div>{{ $err }}</div>
                                @endforeach
                            @endforeach
                        </div>
                    @endif

                    <form method="post" action="{{ route('tai-khoan.doi-mat-khau') }}" class="form-cai-dat form-cai-dat--hep">
                        @csrf
                        <div class="nhom-truong">
                            <label for="mat_khau_hien_tai">Mật khẩu hiện tại <span class="dau-sao">*</span></label>
                            <div class="o-nhap-mat-khau-phong">
                                <input
                                    id="mat_khau_hien_tai"
                                    name="mat_khau_hien_tai"
                                    type="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Nhập mật khẩu hiện tại"
                                >
                                <button
                                    type="button"
                                    class="nut-hien-mat-khau"
                                    data-toggle-password="mat_khau_hien_tai"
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
                        </div>

                        <div class="nhom-truong">
                            <label for="mat_khau_moi">Mật khẩu mới <span class="dau-sao">*</span></label>
                            <div class="o-nhap-mat-khau-phong">
                                <input
                                    id="mat_khau_moi"
                                    name="mat_khau_moi"
                                    type="password"
                                    required
                                    minlength="8"
                                    autocomplete="new-password"
                                    placeholder="Tối thiểu 8 ký tự"
                                >
                                <button
                                    type="button"
                                    class="nut-hien-mat-khau"
                                    data-toggle-password="mat_khau_moi"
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
                        </div>

                        <div class="nhom-truong">
                            <label for="mat_khau_moi_confirmation">Nhập lại mật khẩu mới <span class="dau-sao">*</span></label>
                            <div class="o-nhap-mat-khau-phong">
                                <input
                                    id="mat_khau_moi_confirmation"
                                    name="mat_khau_moi_confirmation"
                                    type="password"
                                    required
                                    minlength="8"
                                    autocomplete="new-password"
                                    placeholder="Nhập lại mật khẩu mới"
                                >
                                <button
                                    type="button"
                                    class="nut-hien-mat-khau"
                                    data-toggle-password="mat_khau_moi_confirmation"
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
                        </div>

                        <div class="hang-nut-luu-cai-dat">
                            <button type="submit" class="nut-chinh-cam">Cập nhật mật khẩu</button>
                        </div>
                    </form>
                </section>
            @else
                <section class="hop-cai-dat" aria-labelledby="tieu-de-tuy-chon">
                    <h2 id="tieu-de-tuy-chon">Thông báo &amp; Phòng thi</h2>

                    @if (session('thong_bao_tuy_chon'))
                        <div role="status" class="thong-bao-thanh-cong">{{ session('thong_bao_tuy_chon') }}</div>
                    @endif

                    <form method="post" action="{{ route('tai-khoan.cap-nhat-tuy-chon') }}" class="form-cai-dat">
                        @csrf
                        <label class="the-tuy-chon-cong-tac">
                            <input
                                type="checkbox"
                                name="nhan_thong_bao_email"
                                value="1"
                                @checked($user->nhan_thong_bao_email)
                            >
                            <div>
                                <strong>Nhận thông báo qua thư điện tử</strong>
                                <span>Gửi thông báo khi có bài kiểm tra mới hoặc kết quả chấm điểm tới địa chỉ thư điện tử khôi phục.</span>
                            </div>
                        </label>

                        <label class="the-tuy-chon-cong-tac">
                            <input
                                type="checkbox"
                                name="canh_bao_het_gio"
                                value="1"
                                @checked($user->canh_bao_het_gio)
                            >
                            <div>
                                <strong>Cảnh báo khi sắp hết thời gian làm bài</strong>
                                <span>Đổi màu đồng hồ đếm ngược khi bài làm còn dưới 5 phút và dưới 1 phút.</span>
                            </div>
                        </label>

                        <div class="hang-nut-luu-cai-dat">
                            <button type="submit" class="nut-chinh-cam">Lưu tuỳ chọn</button>
                        </div>
                    </form>
                </section>
            @endif
        </div>
    </div>
</div>
@endsection
