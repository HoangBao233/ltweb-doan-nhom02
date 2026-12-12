@extends('layouts.app')

@section('title', $baiKiemTra->tieu_de)

@section('content')
@php
    $dsBaiKT = $dsBaiKT ?? $hocPhan->dsLopHienThiCho(auth()->user())->flatMap->baiKiemTras->values();
    $dinhDangThuNgayGio = static function (\Carbon\CarbonInterface $thoiGian): string {
        $dsThu = [
            0 => 'Chủ nhật',
            1 => 'Thứ hai',
            2 => 'Thứ ba',
            3 => 'Thứ tư',
            4 => 'Thứ năm',
            5 => 'Thứ sáu',
            6 => 'Thứ bảy',
        ];

        return $dsThu[$thoiGian->dayOfWeek] . ', ' . $thoiGian->format('d/m/Y, h:i A');
    };
@endphp

<div class="khoi-hoc-phan">
    <div id="khung-hoc-phan-2-cot" class="khung-hoc-phan-2-cot">
        @include('partials.sidebar-mon-hoc', [
            'hocPhan' => $hocPhan,
            'dsBaiKT' => $dsBaiKT,
            'muc' => 'bai-kiem-tra',
        ])

        <div class="noi-dung-mon-phai">
            <div class="khung-noi-dung-mon">
                <div class="thanh-tren-mon">
                    <nav class="duong-dan-nhanh" aria-label="Đường dẫn">
                        <a href="{{ route('trang-chu') }}">Trang chủ</a>
                        <span>/</span>
                        <a href="{{ route('hoc-phan.chi-tiet', $hocPhan->slug) }}">{{ $hocPhan->ten }}</a>
                        <span>/</span>
                        <a href="{{ route('hoc-phan.chi-tiet', ['slug' => $hocPhan->slug, 'muc' => 'bai-kiem-tra']) }}">Bài kiểm tra</a>
                        <span>/</span>
                        <span class="duong-dan-nhanh__hien-tai" aria-current="page">{{ $baiKiemTra->tieu_de }}</span>
                    </nav>
                </div>

                <div class="dau-hoc-phan">
                    <div>
                        <h1>{{ $baiKiemTra->tieu_de }}</h1>
                        <p class="giang-vien-hp">
                            Lớp: <strong>{{ $baiKiemTra->lop->ten_lop }}</strong> ({{ $baiKiemTra->lop->ma_lop }})
                            @if ($baiKiemTra->giangVien)
                                · Giảng viên: <strong>{{ $baiKiemTra->giangVien->ho_ten }}</strong>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="thong-tin-thoi-gian-thi">
                    <div class="thong-tin-thoi-gian-thi__hang">
                        <p><strong>Thời gian mở:</strong> {{ $dinhDangThuNgayGio($baiKiemTra->mo_luc) }}</p>
                        <p><strong>Thời gian đóng:</strong> {{ $dinhDangThuNgayGio($baiKiemTra->dong_luc) }}</p>
                    </div>
                    <p><strong>Thời gian làm bài:</strong> {{ $baiKiemTra->thoi_gian_phut }} phút</p>
                </div>

                <section class="hop-vao-phong-thi" aria-label="Bắt đầu làm bài">
                    @if ($errors->any())
                        <div role="alert" class="thong-bao-loi">
                            @foreach ($errors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                        </div>
                    @endif

                    @if ($baiDangLam !== null)
                        <div class="thong-bao-dang-lam">
                            <div>
                                <strong>Bạn đang có lần làm bài thứ {{ $baiDangLam->lan_thu }} chưa nộp.</strong>
                                <p>Hạn nộp máy chủ: {{ $baiDangLam->han_nop->format('d/m/Y H:i:s') }}.</p>
                            </div>
                            <a href="{{ route('bai-kiem-tra.lam-bai', $baiDangLam->id) }}" class="nut-chinh-cam">
                                Tiếp tục làm bài
                            </a>
                        </div>
                    @elseif (! $dangMo)
                        <div class="hop-trong">
                            Phòng thi hiện không nằm trong khung giờ mở ({{ $dinhDangThuNgayGio($baiKiemTra->mo_luc) }} – {{ $dinhDangThuNgayGio($baiKiemTra->dong_luc) }}).
                        </div>
                    @elseif (! $conLuotLam)
                        <div class="hop-trong">
                            Bạn đã sử dụng hết số lượt làm bài cho phép ({{ $baiKiemTra->so_lan_toi_da }}/{{ $baiKiemTra->so_lan_toi_da }} lần).
                        </div>
                    @else
                        <form method="post" action="{{ route('bai-kiem-tra.bat-dau', $baiKiemTra->id) }}" class="form-mat-khau-phong">
                            @csrf
                            @if ($baiKiemTra->yeuCauMatKhau())
                                <div class="nhom-truong">
                                    <label for="mat_khau_phong">Mật khẩu <span class="dau-sao">*</span></label>
                                    <div class="o-nhap-mat-khau-phong">
                                        <input
                                            id="mat_khau_phong"
                                            name="mat_khau_phong"
                                            type="password"
                                            required
                                            autocomplete="off"
                                            placeholder="Nhập mật khẩu"
                                        >
                                        <button
                                            type="button"
                                            class="nut-hien-mat-khau"
                                            data-toggle-password="mat_khau_phong"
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
                            @endif

                            <button type="submit" class="nut-chinh-cam">
                                Bắt đầu làm bài
                            </button>
                        </form>
                    @endif
                </section>

                <section class="phan-noi-dung-mon" aria-labelledby="tieu-de-lich-su-attempt">
                    <h2 id="tieu-de-lich-su-attempt">Lịch sử làm bài</h2>

                    @if ($dsBaiLam->isEmpty())
                        <div class="hop-trong">Bạn chưa thực hiện lần làm bài nào cho bài kiểm tra này.</div>
                    @else
                        <div class="khung-bang-responsive">
                            <table class="bang-du-lieu">
                                <thead>
                                    <tr>
                                        <th>Lần</th>
                                        <th>Trạng thái</th>
                                        <th>Bắt đầu</th>
                                        <th>Nộp lúc</th>
                                        <th>Số câu đúng</th>
                                        <th>Điểm</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dsBaiLam as $bl)
                                        @php
                                            $tenTrangThai = match ($bl->trang_thai) {
                                                'dang_lam' => 'Đang làm',
                                                'het_gio' => 'Hết giờ',
                                                default => 'Đã nộp',
                                            };
                                        @endphp
                                        <tr>
                                            <td><strong>Lần {{ $bl->lan_thu }}</strong></td>
                                            <td>
                                                <span class="nhan-attempt nhan-attempt--{{ $bl->trang_thai }}">
                                                    {{ $tenTrangThai }}
                                                </span>
                                            </td>
                                            <td>{{ $bl->bat_dau->format('d/m/Y, h:i:s A') }}</td>
                                            <td>{{ $bl->nop_luc ? $bl->nop_luc->format('d/m/Y, h:i:s A') : '-' }}</td>
                                            <td>
                                                {{ $bl->trang_thai === 'dang_lam' ? '-' : $bl->so_cau_dung . ' / ' . $bl->tong_so_cau }}
                                            </td>
                                            <td>
                                                <strong>{{ $bl->diem !== null ? number_format((float) $bl->diem, 2) : '-' }}</strong>
                                            </td>
                                            <td>
                                                @if ($bl->trang_thai === 'dang_lam')
                                                    <a href="{{ route('bai-kiem-tra.lam-bai', $bl->id) }}" class="nut-phu-nho">Tiếp tục</a>
                                                @else
                                                    <a href="{{ route('bai-kiem-tra.ket-qua', $bl->id) }}" class="nut-phu-nho">Xem kết quả</a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
