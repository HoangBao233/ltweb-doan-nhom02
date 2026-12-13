@extends('layouts.app')

@section('title', $hocPhan->ten)

@section('content')
@php
    $dsLopHienThi = $dsLopHienThi ?? $hocPhan->dsLopHienThiCho(auth()->user());
    $dsBaiKT = $dsBaiKT ?? $dsLopHienThi->flatMap->baiKiemTras->values();
    $tenMucHienTai = match ($muc) {
        'tai-lieu' => 'Tài liệu',
        'bai-kiem-tra' => 'Bài kiểm tra',
        'diem-so' => 'Điểm số',
        default => null,
    };
@endphp

<div class="khoi-hoc-phan {{ $muc === 'tai-lieu' ? 'khoi-hoc-phan--tai-lieu-muot' : '' }}">
    <div id="khung-hoc-phan-2-cot" class="khung-hoc-phan-2-cot">
        @include('partials.sidebar-mon-hoc', [
            'hocPhan' => $hocPhan,
            'dsBaiKT' => $dsBaiKT,
            'muc' => $muc,
        ])

        {{-- Nội dung chính bên phải --}}
        <div class="noi-dung-mon-phai">
            <div class="khung-noi-dung-mon">
                <div class="thanh-tren-mon">
                    <nav class="duong-dan-nhanh" aria-label="Đường dẫn">
                        <a href="{{ route('trang-chu') }}">Trang chủ</a>
                        <span>/</span>
                        @if ($tenMucHienTai !== null)
                            <a href="{{ route('hoc-phan.chi-tiet', $hocPhan->slug) }}">{{ $hocPhan->ten }}</a>
                            <span>/</span>
                            <span class="duong-dan-nhanh__hien-tai" aria-current="page">{{ $tenMucHienTai }}</span>
                        @else
                            <span class="duong-dan-nhanh__hien-tai" aria-current="page">{{ $hocPhan->ten }}</span>
                        @endif
                    </nav>
                </div>

                <div class="dau-hoc-phan" @if ($muc === 'tai-lieu') data-xuat-hien="len" @endif>
                    <div>
                        <h1>{{ $hocPhan->ten }}</h1>
                        @if ($hocPhan->giangVien)
                            <p class="giang-vien-hp">Giảng viên phụ trách: <strong>{{ $hocPhan->giangVien->ho_ten }}</strong></p>
                        @endif
                        @if (auth()->check() && $dsLopHienThi->isNotEmpty())
                            <p class="giang-vien-hp">Lớp tham gia: <strong>{{ $dsLopHienThi->pluck('ten_lop')->implode(', ') }}</strong></p>
                        @endif
                    </div>
                </div>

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

                <div class="noi-dung-tab">
                    @if ($muc === 'tat-ca' || $muc === 'tai-lieu')
                        <section id="muc-tai-lieu" class="phan-noi-dung-mon">
                            <div class="muc-tai-lieu-mau__dau" @if ($muc === 'tai-lieu') data-xuat-hien="len" @endif>
                                <h2>Tài liệu môn học</h2>
                                @if ($coQuyenQuanLy ?? false)
                                    <a
                                        href="{{ route('giang-vien.tai-lieu.index', ['hoc_phan_id' => $hocPhan->id]) }}"
                                        class="nut-chinh-cam nut-nho"
                                    >+ Quản lý bài học &amp; tài liệu</a>
                                @endif
                            </div>
                            @if ($hocPhan->chuongs->isEmpty())
                                <div class="hop-trong" @if ($muc === 'tai-lieu') data-xuat-hien="the" @endif>
                                    Hiện chưa có bài học hoặc mục tài liệu nào cho học phần này.
                                    @if ($coQuyenQuanLy ?? false)
                                        Giảng viên có thể bấm <strong>+ Quản lý bài học &amp; tài liệu</strong> để thêm Bài 1, Bài 2, Bài 3...
                                    @endif
                                </div>
                            @else
                                <ul class="danh-sach-chuong">
                                    @foreach ($hocPhan->chuongs as $chuong)
                                        <li id="chuong-{{ $chuong->id }}" class="item-chuong-boc" @if ($muc === 'tai-lieu') data-xuat-hien="the" @endif>
                                            <a
                                                href="{{ route('hoc-phan.chuong', ['slug' => $hocPhan->slug, 'thuTu' => $chuong->thu_tu]) }}"
                                                class="item-chuong item-chuong--link"
                                            >
                                                <strong>{{ $chuong->tenHienThi() }}</strong>
                                                @if (($chuong->tai_lieus_count ?? 0) > 0)
                                                    <span class="chu-thich-nho">{{ $chuong->tai_lieus_count }} tài liệu</span>
                                                @endif
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </section>
                    @endif

                    @if ($muc === 'tat-ca' || $muc === 'bai-kiem-tra')
                        <section id="muc-bai-kiem-tra" class="phan-noi-dung-mon">
                            <h2>Danh sách bài kiểm tra trắc nghiệm</h2>
                            @if ($dsBaiKT->isEmpty())
                                <div class="hop-trong">Hiện chưa có bài kiểm tra nào được mở cho học phần này.</div>
                            @else
                                <div class="danh-sach-bai-kt">
                                    @php
                                        $mapBaiLamDaChot = ($dsDiemCaNhan ?? collect())
                                            ->where('trang_thai', '!=', 'dang_lam')
                                            ->groupBy('bai_kiem_tra_id');
                                    @endphp
                                    @foreach ($dsBaiKT as $bkt)
                                        @php
                                            $baiLamGanNhat = $mapBaiLamDaChot->get($bkt->id)?->first();
                                        @endphp
                                        <div id="bkt-{{ $bkt->id }}" class="the-bai-kt">
                                            <div class="the-bai-kt__noi-dung">
                                                <h3>{{ $bkt->tieu_de }}</h3>
                                                <div class="thong-so-kt">
                                                    @if ($bkt->lop)
                                                        <span>Lớp: <strong>{{ $bkt->lop->ten_lop }}</strong></span>
                                                    @endif
                                                    <span>Thời lượng: <strong>{{ $bkt->thoi_gian_phut }} phút</strong></span>
                                                    <span>Số lần tối đa: <strong>{{ $bkt->so_lan_toi_da }}</strong></span>
                                                    <span>Mở: <strong>{{ $bkt->mo_luc->format('d/m/Y H:i') }}</strong></span>
                                                    <span>Đóng: <strong>{{ $bkt->dong_luc->format('d/m/Y H:i') }}</strong></span>
                                                </div>
                                            </div>
                                            <div class="the-bai-kt__hanh-dong">
                                                @if ($bkt->dangMo())
                                                    <a href="{{ route('bai-kiem-tra.hien-thi', $bkt->id) }}" class="nut-chinh-cam">
                                                        Vào phòng thi
                                                    </a>
                                                @elseif ($bkt->chuaMo())
                                                    <span class="nhan-phan-loai" aria-disabled="true">Chưa đến giờ thi</span>
                                                @else
                                                    @if ($baiLamGanNhat)
                                                        <a href="{{ route('bai-kiem-tra.ket-qua', $baiLamGanNhat->id) }}" class="nut-phu-nho">
                                                            Xem kết quả
                                                        </a>
                                                    @else
                                                        <span class="nhan-phan-loai" aria-disabled="true">Đã hết giờ thi</span>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </section>
                    @endif

                    @if ($muc === 'tat-ca' || $muc === 'diem-so')
                        <section id="muc-diem-so" class="phan-noi-dung-mon">
                            <h2>Điểm số</h2>
                            @guest
                                <div class="hop-trong">
                                    Vui lòng <a href="{{ route('dang-nhap') }}">đăng nhập</a> bằng tài khoản do Giảng viên/Quản trị viên cấp để xem kết quả học tập.
                                </div>
                            @else
                                @php
                                    $dsDiemCaNhan = $dsDiemCaNhan ?? collect();
                                    $dsDiemLop = $dsDiemLop ?? collect();
                                    $dsDaChamCaNhan = $dsDiemCaNhan->whereNotNull('diem');
                                    $diemCaoNhat = $dsDaChamCaNhan->max('diem');
                                @endphp

                                @if ($dsDiemCaNhan->isNotEmpty())
                                    <div class="tom-tat-diem-mon">
                                        <div class="the-chi-so-diem">
                                            <span>Số lượt đã làm</span>
                                            <strong>{{ $dsDiemCaNhan->count() }} lần</strong>
                                        </div>
                                        <div class="the-chi-so-diem">
                                            <span>Bài đã chấm điểm</span>
                                            <strong>{{ $dsDaChamCaNhan->count() }} bài</strong>
                                        </div>
                                        <div class="the-chi-so-diem">
                                            <span>Điểm cao nhất</span>
                                            <strong>{{ $diemCaoNhat !== null ? number_format((float) $diemCaoNhat, 2) : '-' }}</strong>
                                        </div>
                                    </div>

                                    <div class="khung-bang-responsive">
                                        <table class="bang-du-lieu">
                                            <thead>
                                                <tr>
                                                    <th>Bài kiểm tra</th>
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
                                                @foreach ($dsDiemCaNhan as $bl)
                                                    @php
                                                        $tenTrangThai = match ($bl->trang_thai) {
                                                            'dang_lam' => 'Đang làm',
                                                            'het_gio' => 'Hết giờ',
                                                            default => 'Đã nộp',
                                                        };
                                                    @endphp
                                                    <tr>
                                                        <td><strong>{{ $bl->baiKiemTra?->tieu_de ?? 'Bài kiểm tra' }}</strong></td>
                                                        <td>Lần {{ $bl->lan_thu }}</td>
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

                                @if ($dsDiemLop->isNotEmpty())
                                    <div class="khoi-bang-diem-lop">
                                        <h3>Kết quả làm bài của sinh viên trong học phần</h3>
                                        <div class="khung-bang-responsive">
                                            <table class="bang-du-lieu">
                                                <thead>
                                                    <tr>
                                                        <th>Sinh viên</th>
                                                        <th>Lớp</th>
                                                        <th>Bài kiểm tra</th>
                                                        <th>Lần</th>
                                                        <th>Trạng thái</th>
                                                        <th>Nộp lúc</th>
                                                        <th>Số câu đúng</th>
                                                        <th>Điểm</th>
                                                        <th>Thao tác</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($dsDiemLop as $bl)
                                                        @php
                                                            $tenTrangThai = match ($bl->trang_thai) {
                                                                'dang_lam' => 'Đang làm',
                                                                'het_gio' => 'Hết giờ',
                                                                default => 'Đã nộp',
                                                            };
                                                        @endphp
                                                        <tr>
                                                            <td>
                                                                <strong>{{ $bl->sinhVien?->ho_ten ?? '-' }}</strong>
                                                                @if ($bl->sinhVien?->ma_so)
                                                                    <span class="ma-sv-phu">({{ $bl->sinhVien->ma_so }})</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ $bl->baiKiemTra?->lop?->ma_lop ?? '-' }}</td>
                                                            <td>{{ $bl->baiKiemTra?->tieu_de ?? 'Bài kiểm tra' }}</td>
                                                            <td>Lần {{ $bl->lan_thu }}</td>
                                                            <td>
                                                                <span class="nhan-attempt nhan-attempt--{{ $bl->trang_thai }}">
                                                                    {{ $tenTrangThai }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $bl->nop_luc ? $bl->nop_luc->format('d/m/Y, h:i:s A') : '-' }}</td>
                                                            <td>
                                                                {{ $bl->trang_thai === 'dang_lam' ? '-' : $bl->so_cau_dung . ' / ' . $bl->tong_so_cau }}
                                                            </td>
                                                            <td>
                                                                <strong>{{ $bl->diem !== null ? number_format((float) $bl->diem, 2) : '-' }}</strong>
                                                            </td>
                                                            <td>
                                                                @if ($bl->trang_thai !== 'dang_lam')
                                                                    <a href="{{ route('bai-kiem-tra.ket-qua', $bl->id) }}" class="nut-phu-nho">Xem bài</a>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                @if ($dsDiemCaNhan->isEmpty() && $dsDiemLop->isEmpty())
                                    <div class="hop-trong">
                                        Bạn chưa có kết quả làm bài nào trong học phần này.
                                    </div>
                                @endif
                            @endguest
                        </section>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
