@extends('layouts.app')

@section('title', $hocPhan->ten)

@section('content')
<div class="khung-chinh khoi-hoc-phan">
    <nav class="duong-dan-nhanh" aria-label="Đường dẫn">
        <a href="{{ route('trang-chu') }}">Trang chủ</a>
        <span>/</span>
        <span>{{ $hocPhan->ten }}</span>
    </nav>

    <div class="dau-hoc-phan">
        <div>
            <span class="ma-hoc-phan">{{ $hocPhan->ma_hp }} • {{ $hocPhan->so_tin_chi }} tín chỉ</span>
            <h1>{{ $hocPhan->ten }}</h1>
            <p class="mo-ta-hp">{{ $hocPhan->mo_ta }}</p>
            @if ($hocPhan->giangVien)
                <p class="giang-vien-hp">Giảng viên phụ trách: <strong>{{ $hocPhan->giangVien->ho_ten }}</strong></p>
            @endif
        </div>
    </div>

    <div class="tab-hoc-phan" role="tablist" aria-label="Mục nội dung học phần">
        <a href="{{ route('hoc-phan.chi-tiet', ['slug' => $hocPhan->slug, 'muc' => 'bai-giang']) }}" class="tab-item {{ $muc === 'bai-giang' ? 'tab-item--active' : '' }}">Bài giảng</a>
        <a href="{{ route('hoc-phan.chi-tiet', ['slug' => $hocPhan->slug, 'muc' => 'tai-lieu']) }}" class="tab-item {{ $muc === 'tai-lieu' ? 'tab-item--active' : '' }}">Tài liệu</a>
        <a href="{{ route('hoc-phan.chi-tiet', ['slug' => $hocPhan->slug, 'muc' => 'bai-kiem-tra']) }}" class="tab-item {{ $muc === 'bai-kiem-tra' ? 'tab-item--active' : '' }}">Bài kiểm tra</a>
        <a href="{{ route('hoc-phan.chi-tiet', ['slug' => $hocPhan->slug, 'muc' => 'ket-qua']) }}" class="tab-item {{ $muc === 'ket-qua' ? 'tab-item--active' : '' }}">Kết quả & Điểm số</a>
    </div>

    <section class="noi-dung-tab">
        @if ($muc === 'bai-kiem-tra')
            <h2>Danh sách bài kiểm tra trắc nghiệm</h2>
            @php
                $dsBaiKT = $hocPhan->lops->flatMap->baiKiemTras;
            @endphp
            @if ($dsBaiKT->isEmpty())
                <div class="hop-trong">Hiện chưa có bài kiểm tra nào được mở cho học phần này.</div>
            @else
                <div class="danh-sach-bai-kt">
                    @foreach ($dsBaiKT as $bkt)
                        <div class="the-bai-kt">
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
        @elseif ($muc === 'ket-qua')
            <h2>Kết quả & Bảng điểm</h2>
            <div class="hop-trong">
                @auth
                    Chức năng xem bảng điểm và thống kê chi tiết đang được các thành viên trong nhóm hoàn thiện.
                @else
                    Vui lòng <a href="{{ route('dang-nhap') }}">đăng nhập</a> bằng tài khoản do Giảng viên/Quản trị viên cấp để xem kết quả học tập.
                @endauth
            </div>
        @else
            <h2>Nội dung {{ $muc === 'tai-lieu' ? 'tài liệu tham khảo' : 'các chương bài giảng' }}</h2>
            <ul class="danh-sach-chuong">
                @foreach ($hocPhan->chuongs as $chuong)
                    <li class="item-chuong">
                        <div>
                            <strong>{{ $chuong->ten }}</strong>
                            <p>{{ $chuong->mo_ta }}</p>
                        </div>
                        <span class="nhan-so-cau">{{ $chuong->cau_hois_count }} câu hỏi</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection
