@extends('layouts.app')

@section('title', 'Quản trị hệ thống')

@section('content')
<div class="khung-chinh khoi-tai-khoan">
    <div class="dau-muc-thong-ke">
        <h1>Quản trị hệ thống</h1>
        <div class="cum-nut-hanh-dong">
            <a href="{{ route('tai-khoan.quan-ly-bai-kiem-tra') }}" class="nut-phu-ql">Quản lý bài kiểm tra</a>
            <a href="{{ route('tai-khoan.thong-ke') }}" class="nut-phu-ql">Thống kê &amp; Phổ điểm</a>
        </div>
    </div>

    <div class="luoi-thong-ke-nho">
        <div class="the-chi-so-diem">
            <span>Tài khoản</span>
            <strong>{{ $thongKe['nguoi_dung'] }}</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Học phần</span>
            <strong>{{ $thongKe['hoc_phan'] }}</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Chương</span>
            <strong>{{ $thongKe['chuong'] }}</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Lớp học</span>
            <strong>{{ $thongKe['lop'] }}</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Câu hỏi</span>
            <strong>{{ $thongKe['cau_hoi'] }}</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Bài kiểm tra</span>
            <strong>{{ $thongKe['bai_kiem_tra'] }}</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Lượt làm bài</span>
            <strong>{{ $thongKe['bai_lam'] }}</strong>
        </div>
    </div>

    <nav class="thanh-tab-quan-tri" aria-label="Phân hệ quản trị">
        <a
            href="{{ route('tai-khoan.quan-tri', ['muc' => 'tai-khoan']) }}"
            class="tab-quan-tri {{ $muc === 'tai-khoan' ? 'dang-chon' : '' }}"
            @if ($muc === 'tai-khoan') aria-current="page" @endif
        >
            Tài khoản ({{ $thongKe['nguoi_dung'] }})
        </a>
        <a
            href="{{ route('tai-khoan.quan-tri', ['muc' => 'hoc-phan']) }}"
            class="tab-quan-tri {{ $muc === 'hoc-phan' ? 'dang-chon' : '' }}"
            @if ($muc === 'hoc-phan') aria-current="page" @endif
        >
            Học phần &amp; Chương ({{ $thongKe['hoc_phan'] }})
        </a>
        <a
            href="{{ route('tai-khoan.quan-tri', ['muc' => 'lop-hoc']) }}"
            class="tab-quan-tri {{ $muc === 'lop-hoc' ? 'dang-chon' : '' }}"
            @if ($muc === 'lop-hoc') aria-current="page" @endif
        >
            Lớp học &amp; Sinh viên ({{ $thongKe['lop'] }})
        </a>
    </nav>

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

    @if ($muc === 'tai-khoan')
        <section class="the-quan-ly" aria-labelledby="tieu-de-form-tai-khoan">
            <div class="the-quan-ly__dau">
                <h2 id="tieu-de-form-tai-khoan">
                    {{ $taiKhoanSua ? 'Chỉnh sửa tài khoản: ' . $taiKhoanSua->ho_ten : 'Cấp phát tài khoản mới' }}
                </h2>
                @if ($taiKhoanSua)
                    <a href="{{ route('tai-khoan.quan-tri', ['muc' => 'tai-khoan']) }}" class="nut-phu-nho">Huỷ chỉnh sửa</a>
                @endif
            </div>

            <form
                method="post"
                action="{{ $taiKhoanSua ? route('quan-tri.tai-khoan.update', $taiKhoanSua->id) : route('quan-tri.tai-khoan.store') }}"
            >
                @csrf
                @if ($taiKhoanSua)
                    @method('PUT')
                @endif

                <div class="luoi-form-2-cot">
                    <div class="nhom-truong">
                        <label for="tk-ho">Họ <span class="bat-buoc">*</span></label>
                        <input
                            id="tk-ho"
                            name="ho"
                            type="text"
                            class="o-nhap"
                            value="{{ old('ho', $taiKhoanSua?->hoMacDinh()) }}"
                            required
                            maxlength="60"
                            placeholder="Nhập họ"
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="tk-ten">Tên đệm và tên <span class="bat-buoc">*</span></label>
                        <input
                            id="tk-ten"
                            name="ten_dem_va_ten"
                            type="text"
                            class="o-nhap"
                            value="{{ old('ten_dem_va_ten', $taiKhoanSua?->tenDemVaTenMacDinh()) }}"
                            required
                            maxlength="100"
                            placeholder="Nhập tên đệm và tên"
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="tk-ten-tai-khoan">Tên tài khoản <span class="bat-buoc">*</span></label>
                        <input
                            id="tk-ten-tai-khoan"
                            name="ten_tai_khoan"
                            type="text"
                            class="o-nhap"
                            value="{{ old('ten_tai_khoan', $taiKhoanSua?->ten_tai_khoan) }}"
                            required
                            minlength="3"
                            maxlength="60"
                            placeholder="Nhập tên tài khoản"
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="tk-ma-so">Mã số (MSSV / Mã CB)</label>
                        <input
                            id="tk-ma-so"
                            name="ma_so"
                            type="text"
                            class="o-nhap"
                            value="{{ old('ma_so', $taiKhoanSua?->ma_so) }}"
                            maxlength="20"
                            placeholder="Nhập mã số"
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="tk-vai-tro">Vai trò <span class="bat-buoc">*</span></label>
                        @php
                            $vaiTroMacDinh = old('vai_tro', $taiKhoanSua?->vai_tro ?? 'sinh_vien');
                        @endphp
                        <select id="tk-vai-tro" name="vai_tro" class="o-nhap" required>
                            <option value="sinh_vien" @selected($vaiTroMacDinh === 'sinh_vien')>Sinh viên</option>
                            <option value="giang_vien" @selected($vaiTroMacDinh === 'giang_vien')>Giảng viên</option>
                            <option value="quan_tri" @selected($vaiTroMacDinh === 'quan_tri')>Quản trị viên</option>
                        </select>
                    </div>

                    <div class="nhom-truong">
                        <label for="tk-email">Email khôi phục (tùy chọn)</label>
                        <input
                            id="tk-email"
                            name="email"
                            type="email"
                            class="o-nhap"
                            value="{{ old('email', $taiKhoanSua?->email_khoi_phuc ?: $taiKhoanSua?->email) }}"
                            maxlength="191"
                            placeholder="Nhập địa chỉ thư điện tử"
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="tk-mat-khau">
                            {{ $taiKhoanSua ? 'Đặt lại mật khẩu mới (để trống nếu giữ nguyên)' : 'Mật khẩu' }}
                            @if (! $taiKhoanSua)
                                <span class="bat-buoc">*</span>
                            @endif
                        </label>
                        <input
                            id="tk-mat-khau"
                            name="mat_khau"
                            type="password"
                            class="o-nhap"
                            minlength="8"
                            maxlength="255"
                            @if (! $taiKhoanSua) required @endif
                            placeholder="Tối thiểu 8 ký tự"
                        >
                    </div>

                    <div class="nhom-truong nhom-truong--nut-cuoi">
                        <label class="o-tich-tuy-chon">
                            <input
                                type="checkbox"
                                name="hoat_dong"
                                value="1"
                                @checked(old('hoat_dong', $taiKhoanSua ? $taiKhoanSua->hoat_dong : true))
                            >
                            <span>Cho phép tài khoản hoạt động (đăng nhập)</span>
                        </label>
                    </div>
                </div>

                <div class="hang-nut-luu">
                    <button type="submit" class="nut-chinh-cam">
                        {{ $taiKhoanSua ? 'Lưu cập nhật tài khoản' : 'Tạo tài khoản' }}
                    </button>
                </div>
            </form>
        </section>

        <section class="the-quan-ly khoi-nhap-csv" aria-labelledby="tieu-de-nhap-tk-csv">
            <div class="the-quan-ly__dau">
                <div>
                    <h2 id="tieu-de-nhap-tk-csv">Nhập hàng loạt tài khoản từ tệp CSV</h2>
                    <p class="chu-thich-nho">
                        Hỗ trợ các cột <code>ten_tai_khoan</code>, <code>ma_so</code>, <code>ho</code>, <code>ten_dem_va_ten</code>,
                        <code>email</code>, <code>vai_tro</code>, <code>mat_khau</code>, <code>don_vi</code>, <code>hoat_dong</code>
                        (hoặc tiêu đề Excel như <code>Mã SV</code>, <code>Họ</code>, <code>Tên</code>, <code>Lớp SH</code>; nếu bỏ trống tên tài khoản sẽ tự lấy theo mã số).
                    </p>
                </div>
                <a href="{{ route('quan-tri.tai-khoan.mau-csv') }}" class="nut-phu-nho">Tải tệp CSV mẫu</a>
            </div>

            <form
                method="post"
                action="{{ route('quan-tri.tai-khoan.nhap-csv') }}"
                enctype="multipart/form-data"
                class="form-nhap-csv"
            >
                @csrf

                <div class="luoi-form-3-cot">
                    <div class="nhom-truong">
                        <label for="csv-vai-tro-mac-dinh">Vai trò mặc định</label>
                        <select id="csv-vai-tro-mac-dinh" name="vai_tro_mac_dinh" class="o-nhap">
                            <option value="sinh_vien" @selected(old('vai_tro_mac_dinh', 'sinh_vien') === 'sinh_vien')>Sinh viên</option>
                            <option value="giang_vien" @selected(old('vai_tro_mac_dinh') === 'giang_vien')>Giảng viên</option>
                            <option value="quan_tri" @selected(old('vai_tro_mac_dinh') === 'quan_tri')>Quản trị viên</option>
                        </select>
                    </div>

                    <div class="nhom-truong">
                        <label for="csv-mat-khau-mac-dinh">Mật khẩu mặc định (khi CSV để trống)</label>
                        <input
                            id="csv-mat-khau-mac-dinh"
                            name="mat_khau_mac_dinh"
                            type="password"
                            class="o-nhap"
                            minlength="8"
                            maxlength="255"
                            placeholder="Tối thiểu 8 ký tự (ví dụ: matkhau123)"
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="csv-tep-tai-khoan">Chọn tệp CSV (.csv, tối đa 2MB)</label>
                        <input id="csv-tep-tai-khoan" name="tep_csv" type="file" accept=".csv,.txt,text/csv" class="o-nhap" required>
                    </div>
                </div>

                <div class="hang-nut-luu">
                    <label class="o-tich-tuy-chon">
                        <input
                            type="checkbox"
                            name="bo_qua_trung"
                            value="1"
                            @checked(old('bo_qua_trung', true))
                        >
                        <span>Bỏ qua dòng bị trùng tên tài khoản, mã số hoặc email đã tồn tại</span>
                    </label>
                    <button type="submit" class="nut-chinh-xanh">Nhập tài khoản từ CSV</button>
                </div>
            </form>
        </section>

        @php
            $cauHinhMail = $cauHinhMail ?? [
                'da_kich_hoat' => false,
                'host' => 'smtp.gmail.com',
                'port' => 587,
                'username' => 'beotan19@gmail.com',
                'co_mat_khau' => false,
                'from_name' => 'ClassQuiz',
            ];
        @endphp
        <section id="khung-cau-hinh-mail" class="the-quan-ly" aria-labelledby="tieu-de-cau-hinh-mail">
            <div class="the-quan-ly__dau">
                <div>
                    <h2 id="tieu-de-cau-hinh-mail">Cấu hình Gmail tự động gửi thư Quên mật khẩu (SMTP)</h2>
                    <p class="chu-thich-nho">
                        Dùng Mật khẩu ứng dụng Google gồm 16 ký tự của hộp thư gửi đi (mật khẩu được mã hóa bằng <code>APP_KEY</code>). Sau khi bật, sinh viên và giảng viên tự lấy lại mật khẩu hoàn toàn tự động mà bạn không cần duyệt.
                    </p>
                </div>
                <span class="nhan-trang-thai {{ $cauHinhMail['da_kich_hoat'] ? 'nhan-mo' : 'nhan-khoa' }}">
                    {{ $cauHinhMail['da_kich_hoat'] ? 'Đang bật gửi Gmail thật' : 'Chưa gắn Mật khẩu ứng dụng' }}
                </span>
            </div>

            <form method="post" action="{{ route('quan-tri.cau-hinh-mail.luu') }}" class="form-nhap-csv">
                @csrf
                <div class="luoi-form-2-cot">
                    <div class="nhom-truong">
                        <label for="smtp-username">Gmail dùng để gửi thư đi <span class="bat-buoc">*</span></label>
                        <input
                            id="smtp-username"
                            name="smtp_username"
                            type="email"
                            class="o-nhap"
                            required
                            value="{{ old('smtp_username', $cauHinhMail['username']) }}"
                            placeholder="beotan19@gmail.com"
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="smtp-password">
                            Mật khẩu ứng dụng Google (16 ký tự)
                            @if (! $cauHinhMail['co_mat_khau'])
                                <span class="bat-buoc">*</span>
                            @endif
                        </label>
                        <input
                            id="smtp-password"
                            name="smtp_password"
                            type="password"
                            class="o-nhap"
                            autocomplete="new-password"
                            @if (! $cauHinhMail['co_mat_khau']) required @endif
                            placeholder="{{ $cauHinhMail['co_mat_khau'] ? 'Đã lưu mã hóa (để trống nếu giữ nguyên)' : 'Ví dụ: abcd efgh ijkl mnop' }}"
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="smtp-host">Máy chủ SMTP <span class="bat-buoc">*</span></label>
                        <input
                            id="smtp-host"
                            name="smtp_host"
                            type="text"
                            class="o-nhap"
                            required
                            value="{{ old('smtp_host', $cauHinhMail['host']) }}"
                            placeholder="smtp.gmail.com"
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="smtp-port">Cổng bảo mật <span class="bat-buoc">*</span></label>
                        @php
                            $portChon = (int) old('smtp_port', $cauHinhMail['port']);
                        @endphp
                        <select id="smtp-port" name="smtp_port" class="o-nhap">
                            <option value="587" @selected($portChon === 587)>587 (STARTTLS - Khuyên dùng cho Gmail)</option>
                            <option value="465" @selected($portChon === 465)>465 (SSL/TLS - Dự phòng nếu mạng chặn 587)</option>
                        </select>
                    </div>
                </div>

                <input type="hidden" name="smtp_from_name" value="{{ $cauHinhMail['from_name'] }}">

                <div class="hang-nut-luu">
                    <label class="o-tich-tuy-chon">
                        <input
                            type="checkbox"
                            name="da_kich_hoat"
                            value="1"
                            @checked(old('da_kich_hoat', $cauHinhMail['da_kich_hoat'] || ! $cauHinhMail['co_mat_khau']))
                        >
                        <span>Kích hoạt gửi email khôi phục mật khẩu thực tế qua SMTP</span>
                    </label>
                    <button type="submit" class="nut-chinh-cam">Lưu cấu hình Gmail SMTP</button>
                </div>
            </form>

            @if ($cauHinhMail['da_kich_hoat'])
                <form method="post" action="{{ route('quan-tri.cau-hinh-mail.gui-thu') }}" class="cum-nut-loc">
                    @csrf
                    <input
                        type="email"
                        name="email_nhan_thu"
                        class="o-nhap o-nhap--gon"
                        required
                        value="{{ old('email_nhan_thu', $cauHinhMail['username']) }}"
                        placeholder="Nhập Gmail để nhận thư thử..."
                        aria-label="Email nhận thư kiểm tra"
                    >
                    <button type="submit" class="nut-chinh-xanh nut-nho">Gửi email kiểm tra</button>
                </form>
            @endif
        </section>

        <section class="the-quan-ly" aria-labelledby="tieu-de-ds-tai-khoan">
            <div class="the-quan-ly__dau">
                <h2 id="tieu-de-ds-tai-khoan">Danh sách tài khoản</h2>
                <form method="get" action="{{ route('tai-khoan.quan-tri') }}" class="cum-nut-loc">
                    <input type="hidden" name="muc" value="tai-khoan">
                    <select name="vai_tro" class="o-nhap o-nhap--gon" aria-label="Lọc theo vai trò">
                        <option value="">Tất cả vai trò</option>
                        <option value="sinh_vien" @selected($boLoc['vai_tro'] === 'sinh_vien')>Sinh viên</option>
                        <option value="giang_vien" @selected($boLoc['vai_tro'] === 'giang_vien')>Giảng viên</option>
                        <option value="quan_tri" @selected($boLoc['vai_tro'] === 'quan_tri')>Quản trị viên</option>
                    </select>
                    <input type="search" name="q" value="{{ $boLoc['q'] }}" class="o-nhap o-nhap--gon" placeholder="Tìm tên, tài khoản, mã số...">
                    <button type="submit" class="nut-phu-ql nut-nho">Lọc</button>
                </form>
            </div>

            <div class="khung-bang-responsive">
                <table class="bang-du-lieu bang-co-ke">
                    <thead>
                        <tr>
                            <th>Họ và tên</th>
                            <th>Tên tài khoản</th>
                            <th>Mã số</th>
                            <th>Email khôi phục</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dsNguoiDung as $tk)
                            <tr>
                                <td><strong>{{ $tk->ho_ten }}</strong></td>
                                <td><code>{{ $tk->ten_tai_khoan }}</code></td>
                                <td>{{ $tk->ma_so ?: '-' }}</td>
                                <td>{{ $tk->email_khoi_phuc ?: ($tk->email ?: '-') }}</td>
                                <td><span class="nhan-vai-tro">{{ $tk->tenVaiTro() }}</span></td>
                                <td>
                                    <span class="nhan-attempt {{ $tk->hoat_dong ? 'nhan-attempt--da_nop' : 'nhan-attempt--het_gio' }}">
                                        {{ $tk->hoat_dong ? 'Hoạt động' : 'Tạm khóa' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="cum-nut-bang">
                                        <a href="{{ route('tai-khoan.quan-tri', ['muc' => 'tai-khoan', 'sua_tk' => $tk->id]) }}" class="nut-phu-nho">Sửa</a>
                                        @if ($tk->id !== $user->id)
                                            <form
                                                method="post"
                                                action="{{ route('quan-tri.tai-khoan.doi-trang-thai', $tk->id) }}"
                                                data-xac-nhan="{{ $tk->hoat_dong ? 'Tạm khóa' : 'Mở khóa' }} tài khoản '{{ $tk->ho_ten }}'?"
                                            >
                                                @csrf
                                                <button type="submit" class="{{ $tk->hoat_dong ? 'nut-nguy-hiem' : 'nut-chinh-xanh' }} nut-nho">
                                                    {{ $tk->hoat_dong ? 'Khóa' : 'Mở khóa' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="cot-giua">Không tìm thấy tài khoản nào phù hợp.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @elseif ($muc === 'hoc-phan')
        <div class="luoi-2-khung-qt">
            <section class="the-quan-ly" aria-labelledby="tieu-de-form-hp">
                <div class="the-quan-ly__dau">
                    <h2 id="tieu-de-form-hp">
                        {{ $hocPhanSua ? 'Sửa học phần: ' . $hocPhanSua->ma_hp : 'Thêm học phần mới' }}
                    </h2>
                    @if ($hocPhanSua)
                        <a href="{{ route('tai-khoan.quan-tri', ['muc' => 'hoc-phan']) }}" class="nut-phu-nho">Huỷ sửa</a>
                    @endif
                </div>

                <form
                    method="post"
                    action="{{ $hocPhanSua ? route('quan-tri.hoc-phan.update', $hocPhanSua->id) : route('quan-tri.hoc-phan.store') }}"
                >
                    @csrf
                    @if ($hocPhanSua)
                        @method('PUT')
                    @endif

                    <div class="luoi-form-2-cot">
                        <div class="nhom-truong">
                            <label for="hp-ma">Mã học phần <span class="bat-buoc">*</span></label>
                            <input id="hp-ma" name="ma_hp" type="text" class="o-nhap" value="{{ old('ma_hp', $hocPhanSua?->ma_hp) }}" required maxlength="20" placeholder="Nhập mã học phần">
                        </div>
                        <div class="nhom-truong">
                            <label for="hp-ten">Tên học phần <span class="bat-buoc">*</span></label>
                            <input id="hp-ten" name="ten" type="text" class="o-nhap" value="{{ old('ten', $hocPhanSua?->ten) }}" required maxlength="150" placeholder="Nhập tên học phần">
                        </div>
                        <div class="nhom-truong">
                            <label for="hp-slug">Slug URL (tùy chọn)</label>
                            <input id="hp-slug" name="slug" type="text" class="o-nhap" value="{{ old('slug', $hocPhanSua?->slug) }}" maxlength="160" placeholder="Tự sinh từ tên nếu bỏ trống">
                        </div>
                        <div class="nhom-truong">
                            <label for="hp-gv">Giảng viên phụ trách</label>
                            @php
                                $gvHpId = old('giang_vien_id', $hocPhanSua?->giang_vien_id);
                            @endphp
                            <select id="hp-gv" name="giang_vien_id" class="o-nhap">
                                <option value="">-- Chưa chỉ định --</option>
                                @foreach ($dsGiangVien as $gv)
                                    <option value="{{ $gv->id }}" @selected((int) $gvHpId === $gv->id)>{{ $gv->ho_ten }} ({{ $gv->ten_tai_khoan }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="nhom-truong">
                            <label for="hp-tc">Số tín chỉ <span class="bat-buoc">*</span></label>
                            <input id="hp-tc" name="so_tin_chi" type="number" min="1" max="10" class="o-nhap" value="{{ old('so_tin_chi', $hocPhanSua?->so_tin_chi ?? 3) }}" required>
                        </div>
                        <div class="nhom-truong">
                            <label for="hp-thu-tu">Thứ tự hiển thị</label>
                            <input id="hp-thu-tu" name="thu_tu" type="number" min="1" max="255" class="o-nhap" value="{{ old('thu_tu', $hocPhanSua?->thu_tu ?? ($dsHocPhan->max('thu_tu') + 1)) }}" @if ($hocPhanSua) required @endif>
                        </div>
                    </div>

                    <div class="nhom-truong">
                        <label for="hp-mo-ta">Mô tả</label>
                        <input id="hp-mo-ta" name="mo_ta" type="text" class="o-nhap" value="{{ old('mo_ta', $hocPhanSua?->mo_ta) }}" maxlength="1000" placeholder="Nhập mô tả">
                    </div>

                    <label class="o-tich-tuy-chon">
                        <input type="checkbox" name="hien_tren_header" value="1" @checked(old('hien_tren_header', $hocPhanSua ? $hocPhanSua->hien_tren_header : true))>
                        <span>Hiển thị trên menu Tài liệu &amp; Sidebar</span>
                    </label>

                    <div class="hang-nut-luu">
                        <button type="submit" class="nut-chinh-cam">{{ $hocPhanSua ? 'Lưu học phần' : 'Thêm học phần' }}</button>
                    </div>
                </form>
            </section>

            <section class="the-quan-ly" aria-labelledby="tieu-de-form-chuong">
                <div class="the-quan-ly__dau">
                    <h2 id="tieu-de-form-chuong">
                        {{ $chuongSua ? 'Sửa ' . $chuongSua->tenHienThi() : 'Thêm chương cho học phần' }}
                    </h2>
                    @if ($chuongSua)
                        <a href="{{ route('tai-khoan.quan-tri', ['muc' => 'hoc-phan']) }}" class="nut-phu-nho">Huỷ sửa</a>
                    @endif
                </div>

                <form
                    method="post"
                    action="{{ $chuongSua ? route('quan-tri.chuong.update', $chuongSua->id) : route('quan-tri.chuong.store') }}"
                >
                    @csrf
                    @if ($chuongSua)
                        @method('PUT')
                    @endif

                    <div class="nhom-truong">
                        <label for="ch-hp">Thuộc học phần <span class="bat-buoc">*</span></label>
                        @php
                            $hpCuaChuong = old('hoc_phan_id', $chuongSua?->hoc_phan_id ?? request()->query('hoc_phan_id'));
                        @endphp
                        <select id="ch-hp" name="hoc_phan_id" class="o-nhap" required>
                            <option value="">-- Chọn học phần --</option>
                            @foreach ($dsHocPhan as $hp)
                                <option value="{{ $hp->id }}" @selected((int) $hpCuaChuong === $hp->id)>{{ $hp->ma_hp }} - {{ $hp->ten }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="luoi-form-2-cot">
                        <div class="nhom-truong">
                            <label for="ch-thu-tu">Số thứ tự (bỏ trống sẽ tự tăng tiếp)</label>
                            <input id="ch-thu-tu" name="thu_tu" type="number" min="1" max="255" class="o-nhap" value="{{ old('thu_tu', $chuongSua?->thu_tu) }}" placeholder="Tự động tiếp theo (3, 4...)" @if ($chuongSua) required @endif>
                        </div>
                        <div class="nhom-truong">
                            <label for="ch-ten">Tên bài / mục / chương <span class="bat-buoc">*</span></label>
                            <input id="ch-ten" name="ten" type="text" class="o-nhap" value="{{ old('ten', $chuongSua?->ten) }}" required maxlength="150" placeholder="Nhập tên chương">
                        </div>
                    </div>

                    <div class="nhom-truong">
                        <label for="ch-mo-ta">Mô tả</label>
                        <input id="ch-mo-ta" name="mo_ta" type="text" class="o-nhap" value="{{ old('mo_ta', $chuongSua?->mo_ta) }}" maxlength="500" placeholder="Nhập mô tả">
                    </div>

                    <div class="hang-nut-luu">
                        <button type="submit" class="nut-chinh-xanh">{{ $chuongSua ? 'Lưu chương' : 'Thêm chương' }}</button>
                    </div>
                </form>
            </section>
        </div>

        <section class="the-quan-ly" aria-labelledby="tieu-de-ds-hp">
            <h2 id="tieu-de-ds-hp">Danh sách học phần &amp; chương</h2>
            <div class="khung-bang-responsive">
                <table class="bang-du-lieu bang-co-ke">
                    <thead>
                        <tr>
                            <th>Học phần</th>
                            <th class="cot-giua">Tín chỉ</th>
                            <th>Giảng viên</th>
                            <th>Các chương hiện có</th>
                            <th>Thao tác HP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dsHocPhan as $hp)
                            <tr>
                                <td>
                                    <strong>{{ $hp->ma_hp }} - {{ $hp->ten }}</strong>
                                    <div class="chu-thich-nho">/{{ $hp->slug }} · Thứ tự: {{ $hp->thu_tu }}</div>
                                </td>
                                <td class="cot-giua">{{ $hp->so_tin_chi }}</td>
                                <td>{{ $hp->giangVien?->ho_ten ?? '-' }}</td>
                                <td>
                                    @if ($hp->chuongs->isEmpty())
                                        <span class="chu-thich-nho">Chưa có chương</span>
                                    @else
                                        <ul class="ds-chuong-ql">
                                            @foreach ($hp->chuongs as $ch)
                                                <li class="muc-chuong-ql">
                                                    <span>{{ $ch->tenHienThi() }} <small class="chu-thich-nho">({{ $ch->cau_hois_count }} câu)</small></span>
                                                    <span class="cum-nut-nho-ql">
                                                        <a href="{{ route('tai-khoan.quan-tri', ['muc' => 'hoc-phan', 'sua_chuong' => $ch->id]) }}" class="nut-phu-nho">Sửa</a>
                                                        <form
                                                            method="post"
                                                            action="{{ route('quan-tri.chuong.destroy', $ch->id) }}"
                                                            data-xac-nhan="Xoá '{{ $ch->tenHienThi() }}'?"
                                                        >
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="nut-nguy-hiem nut-nho">Xoá</button>
                                                        </form>
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                                <td>
                                    <div class="cum-nut-bang">
                                        @if ($hp->lops->isNotEmpty())
                                            <a href="{{ route('tai-khoan.quan-tri', ['muc' => 'lop-hoc', 'lop_id' => $hp->lops->first()->id]) }}#khung-them-sv" class="nut-chinh-xanh nut-nho">Thêm SV</a>
                                        @else
                                            <form method="post" action="{{ route('quan-tri.hoc-phan.mo-lop', $hp->id) }}">
                                                @csrf
                                                <button type="submit" class="nut-chinh-xanh nut-nho">Thêm SV</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('tai-khoan.quan-tri', ['muc' => 'hoc-phan', 'sua_hp' => $hp->id]) }}" class="nut-phu-nho">Sửa</a>
                                        <form
                                            method="post"
                                            action="{{ route('quan-tri.hoc-phan.destroy', $hp->id) }}"
                                            data-xac-nhan="Xoá học phần '{{ $hp->ma_hp }} - {{ $hp->ten }}'?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nut-nguy-hiem nut-nho">Xoá</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @else
        <section class="the-quan-ly" aria-labelledby="tieu-de-form-lop">
            <div class="the-quan-ly__dau">
                <h2 id="tieu-de-form-lop">
                    {{ $lopSua ? 'Chỉnh sửa lớp: ' . $lopSua->ma_lop : 'Tạo lớp học phần mới' }}
                </h2>
                @if ($lopSua)
                    <a href="{{ route('tai-khoan.quan-tri', ['muc' => 'lop-hoc']) }}" class="nut-phu-nho">Huỷ sửa</a>
                @endif
            </div>

            <form
                method="post"
                action="{{ $lopSua ? route('quan-tri.lop.update', $lopSua->id) : route('quan-tri.lop.store') }}"
            >
                @csrf
                @if ($lopSua)
                    @method('PUT')
                @endif

                <div class="luoi-form-2-cot">
                    <div class="nhom-truong">
                        <label for="lop-hp">Học phần <span class="bat-buoc">*</span></label>
                        @php
                            $lopHpChon = old('hoc_phan_id', $lopSua?->hoc_phan_id);
                        @endphp
                        <select id="lop-hp" name="hoc_phan_id" class="o-nhap" required>
                            <option value="">-- Chọn học phần --</option>
                            @foreach ($dsHocPhan as $hp)
                                <option value="{{ $hp->id }}" @selected((int) $lopHpChon === $hp->id)>{{ $hp->ma_hp }} - {{ $hp->ten }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="nhom-truong">
                        <label for="lop-gv">Giảng viên giảng dạy <span class="bat-buoc">*</span></label>
                        @php
                            $lopGvChon = old('giang_vien_id', $lopSua?->giang_vien_id);
                        @endphp
                        <select id="lop-gv" name="giang_vien_id" class="o-nhap" required>
                            <option value="">-- Chọn giảng viên --</option>
                            @foreach ($dsGiangVien as $gv)
                                <option value="{{ $gv->id }}" @selected((int) $lopGvChon === $gv->id)>{{ $gv->ho_ten }} ({{ $gv->ten_tai_khoan }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="nhom-truong">
                        <label for="lop-ma">Mã lớp <span class="bat-buoc">*</span></label>
                        <input id="lop-ma" name="ma_lop" type="text" class="o-nhap" value="{{ old('ma_lop', $lopSua?->ma_lop) }}" required maxlength="30" placeholder="Nhập mã lớp">
                    </div>

                    <div class="nhom-truong">
                        <label for="lop-ten">Tên lớp học phần <span class="bat-buoc">*</span></label>
                        <input id="lop-ten" name="ten_lop" type="text" class="o-nhap" value="{{ old('ten_lop', $lopSua?->ten_lop) }}" required maxlength="150" placeholder="Nhập tên lớp học phần">
                    </div>

                    <div class="nhom-truong">
                        <label for="lop-hk">Học kỳ <span class="bat-buoc">*</span></label>
                        <input id="lop-hk" name="hoc_ky" type="text" class="o-nhap" value="{{ old('hoc_ky', $lopSua?->hoc_ky ?? 'HK1') }}" required maxlength="30">
                    </div>

                    <div class="nhom-truong">
                        <label for="lop-nam">Năm học <span class="bat-buoc">*</span></label>
                        <input id="lop-nam" name="nam_hoc" type="text" class="o-nhap" value="{{ old('nam_hoc', $lopSua?->nam_hoc ?? '2026-2027') }}" required maxlength="20">
                    </div>
                </div>

                <div class="hang-nut-luu">
                    <button type="submit" class="nut-chinh-cam">{{ $lopSua ? 'Lưu cập nhật lớp' : 'Tạo lớp học phần' }}</button>
                </div>
            </form>
        </section>

        <section class="the-quan-ly" aria-labelledby="tieu-de-ds-lop">
            <div class="the-quan-ly__dau">
                <div>
                    <h2 id="tieu-de-ds-lop">Danh sách lớp học phần</h2>
                    @if (($dsHocPhanChuaCoLop ?? collect())->isNotEmpty())
                        <p class="chu-thich-nho">
                            Các học phần chưa mở lớp vẫn hiển thị bên dưới; bấm <strong>Thêm SV</strong> hệ thống sẽ tự mở lớp học phần và cho phép thêm sinh viên ngay.
                        </p>
                    @endif
                </div>
                @if (($dsHocPhanChuaCoLop ?? collect())->isNotEmpty())
                    <form method="post" action="{{ route('quan-tri.lop.khoi-tao-tat-ca') }}">
                        @csrf
                        <button type="submit" class="nut-chinh-xanh nut-nho">
                            Mở lớp cho {{ $dsHocPhanChuaCoLop->count() }} học phần còn lại
                        </button>
                    </form>
                @endif
            </div>
            <div class="khung-bang-responsive">
                <table class="bang-du-lieu bang-co-ke">
                    <thead>
                        <tr>
                            <th>Mã lớp</th>
                            <th>Tên lớp / Học phần</th>
                            <th>Giảng viên</th>
                            <th>Học kỳ</th>
                            <th class="cot-giua">Sĩ số</th>
                            <th class="cot-giua">Bài KT</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dsLop as $lop)
                            <tr>
                                <td><strong>{{ $lop->ma_lop }}</strong></td>
                                <td>
                                    <div>{{ $lop->ten_lop }}</div>
                                    <div class="chu-thich-nho">{{ $lop->hocPhan?->ma_hp }} - {{ $lop->hocPhan?->ten }}</div>
                                </td>
                                <td>{{ $lop->giangVien?->ho_ten ?? '-' }}</td>
                                <td>{{ $lop->hoc_ky }} ({{ $lop->nam_hoc }})</td>
                                <td class="cot-giua">{{ $lop->sinh_viens_count }}</td>
                                <td class="cot-giua">{{ $lop->bai_kiem_tras_count }}</td>
                                <td>
                                    <div class="cum-nut-bang">
                                        <a href="{{ route('tai-khoan.quan-tri', ['muc' => 'lop-hoc', 'lop_id' => $lop->id]) }}#khung-them-sv" class="nut-chinh-xanh nut-nho">Thêm SV</a>
                                        <a href="{{ route('tai-khoan.quan-tri', ['muc' => 'lop-hoc', 'sua_lop' => $lop->id]) }}" class="nut-phu-nho">Sửa</a>
                                        <form
                                            method="post"
                                            action="{{ route('quan-tri.lop.destroy', $lop->id) }}"
                                            data-xac-nhan="Xoá lớp '{{ $lop->ma_lop }} - {{ $lop->ten_lop }}'?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nut-nguy-hiem nut-nho">Xoá</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        @foreach (($dsHocPhanChuaCoLop ?? collect()) as $hpChuaLop)
                            <tr>
                                <td><span class="nhan-phan-loai">Chưa mở lớp</span></td>
                                <td>
                                    <div><strong>{{ $hpChuaLop->ten }}</strong></div>
                                    <div class="chu-thich-nho">{{ $hpChuaLop->ma_hp }} · Sẽ tự mở lớp khi bấm Thêm SV</div>
                                </td>
                                <td>{{ $hpChuaLop->giangVien?->ho_ten ?? '-' }}</td>
                                <td>HK1 (2026-2027)</td>
                                <td class="cot-giua">0</td>
                                <td class="cot-giua">0</td>
                                <td>
                                    <div class="cum-nut-bang">
                                        <form method="post" action="{{ route('quan-tri.hoc-phan.mo-lop', $hpChuaLop->id) }}">
                                            @csrf
                                            <button type="submit" class="nut-chinh-xanh nut-nho">Thêm SV</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        @if ($lopDangXem)
            <section id="khung-them-sv" class="the-quan-ly" aria-labelledby="tieu-de-sv-lop">
                <div class="the-quan-ly__dau">
                    <h2 id="tieu-de-sv-lop">Sinh viên lớp {{ $lopDangXem->ma_lop }} - {{ $lopDangXem->ten_lop }}</h2>
                </div>

                <form method="post" action="{{ route('quan-tri.lop.gan-sinh-vien', $lopDangXem->id) }}" class="khoi-gan-sv" data-khung-them-sv>
                    @csrf

                    @if ($svChuaVaoLop->isNotEmpty())
                        <strong class="nhan-nhom-gan-sv">Chọn từ danh sách sinh viên:</strong>

                        <div class="thanh-cong-cu-chon-sv">
                            <input
                                type="search"
                                class="o-nhap o-tim-sv"
                                placeholder="Tìm nhanh theo họ tên, mã số, tên tài khoản..."
                                aria-label="Tìm nhanh sinh viên"
                                data-loc-sv-input
                            >
                            <div class="cum-nut-chon-sv">
                                <button type="button" class="nut-phu-nho" data-chon-tat-sv>Chọn tất cả</button>
                                <button type="button" class="nut-phu-nho" data-bo-chon-sv>Bỏ chọn</button>
                                <span class="dem-sv-chon">Đã chọn: <strong data-dem-sv-chon>0</strong></span>
                            </div>
                        </div>

                        <div class="luoi-chon-sv">
                            @foreach ($svChuaVaoLop as $sv)
                                <label
                                    class="o-chon-sv"
                                    data-sv-item
                                    data-sv-tim="{{ $sv->ho_ten . ' ' . ($sv->ma_so ?? '') . ' ' . ($sv->ten_tai_khoan ?? '') }}"
                                >
                                    <input type="checkbox" name="sinh_vien_ids[]" value="{{ $sv->id }}" data-sv-checkbox>
                                    <span>
                                        <strong>{{ $sv->ho_ten }}</strong>
                                        <small class="chu-thich-nho">{{ $sv->ma_so ?: '-' }} · {{ '@' . $sv->ten_tai_khoan }}</small>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <p class="chu-thich-nho" data-sv-khong-khop hidden>Không tìm thấy sinh viên nào khớp với từ khóa đang nhập.</p>
                    @else
                        <div class="hop-trong">Tất cả tài khoản sinh viên hiện có đều đã nằm trong lớp này.</div>
                    @endif

                    <div class="khoi-dan-ma-so">
                        <label for="danh_sach_ma_so">Hoặc dán nhanh danh sách mã số / tên tài khoản</label>
                        <textarea
                            id="danh_sach_ma_so"
                            name="danh_sach_ma_so"
                            rows="2"
                            class="o-nhap"
                            placeholder="Nhập hoặc dán nhiều mã số (cách nhau bởi dấu phẩy, khoảng trắng hoặc xuống dòng)..."
                        >{{ old('danh_sach_ma_so') }}</textarea>
                    </div>

                    <div class="hang-nut-luu">
                        <button type="submit" class="nut-chinh-cam">Thêm sinh viên vào lớp</button>
                    </div>
                </form>

                <div class="khung-bang-responsive">
                    <table class="bang-du-lieu bang-co-ke">
                        <thead>
                            <tr>
                                <th>Họ và tên</th>
                                <th>Mã số</th>
                                <th>Tên tài khoản</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lopDangXem->sinhViens as $sv)
                                <tr>
                                    <td><strong>{{ $sv->ho_ten }}</strong></td>
                                    <td>{{ $sv->ma_so ?: '-' }}</td>
                                    <td><code>{{ $sv->ten_tai_khoan }}</code></td>
                                    <td>
                                        <form
                                            method="post"
                                            action="{{ route('quan-tri.lop.go-sinh-vien', [$lopDangXem->id, $sv->id]) }}"
                                            data-xac-nhan="Gỡ '{{ $sv->ho_ten }}' khỏi lớp {{ $lopDangXem->ma_lop }}?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nut-nguy-hiem nut-nho">Gỡ khỏi lớp</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="cot-giua">Chưa có sinh viên nào trong lớp này.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/giang-vien.js') }}?v={{ filemtime(public_path('js/giang-vien.js')) }}" defer></script>
@endpush
