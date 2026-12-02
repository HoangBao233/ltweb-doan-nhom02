@extends('layouts.app')

@section('title', $hocPhan->ten)

@section('content')
@php
    $dsBaiKT = $hocPhan->lops->flatMap->baiKiemTras;
    $tenMucHienTai = match ($muc) {
        'tai-lieu' => 'Tài liệu',
        'bai-kiem-tra' => 'Bài kiểm tra',
        'diem-so' => 'Điểm số',
        default => null,
    };
@endphp

<div class="khoi-hoc-phan">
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

                <div class="dau-hoc-phan">
                    <div>
                        <h1>{{ $hocPhan->ten }}</h1>
                        @if ($hocPhan->giangVien)
                            <p class="giang-vien-hp">Giảng viên phụ trách: <strong>{{ $hocPhan->giangVien->ho_ten }}</strong></p>
                        @endif
                    </div>
                </div>

                <div class="noi-dung-tab">
                    @if ($muc === 'tat-ca' || $muc === 'tai-lieu')
                        <section id="muc-tai-lieu" class="phan-noi-dung-mon">
                            <h2>Tài liệu môn học</h2>
                            @if ($hocPhan->chuongs->isEmpty())
                                <div class="hop-trong">Hiện chưa có chương tài liệu nào cho học phần này.</div>
                            @else
                                <ul class="danh-sach-chuong">
                                    @foreach ($hocPhan->chuongs as $chuong)
                                        <li id="chuong-{{ $chuong->id }}" class="item-chuong-boc">
                                            <a
                                                href="{{ route('hoc-phan.chuong', ['slug' => $hocPhan->slug, 'thuTu' => $chuong->thu_tu]) }}"
                                                class="item-chuong item-chuong--link"
                                            >
                                                <strong>{{ $chuong->ten }}</strong>
                                                <span class="item-chuong__mui-ten" aria-hidden="true">&rarr;</span>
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
                                    @foreach ($dsBaiKT as $bkt)
                                        <div id="bkt-{{ $bkt->id }}" class="the-bai-kt">
                                            <h3>{{ $bkt->tieu_de }}</h3>
                                            <p>{{ $bkt->mo_ta }}</p>
                                            <div class="thong-so-kt">
                                                <span>Thời lượng: <strong>{{ $bkt->thoi_gian_phut }} phút</strong></span>
                                                <span>Số lần tối đa: <strong>{{ $bkt->so_lan_toi_da }}</strong></span>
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
                            <div class="hop-trong">
                                @auth
                                    Chức năng xem bảng điểm và thống kê chi tiết đang được các thành viên trong nhóm hoàn thiện.
                                @else
                                    Vui lòng <a href="{{ route('dang-nhap') }}">đăng nhập</a> bằng tài khoản do Giảng viên/Quản trị viên cấp để xem kết quả học tập.
                                @endauth
                            </div>
                        </section>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
