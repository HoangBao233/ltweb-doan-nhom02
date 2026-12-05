@extends('layouts.app')

@section('title', $chuong->ten . ' - ' . $hocPhan->ten)

@section('content')
@php
    $dsBaiKT = $hocPhan->lops->flatMap->baiKiemTras;
@endphp

<div class="khoi-hoc-phan khoi-hoc-phan--tai-lieu-muot">
    <div id="khung-hoc-phan-2-cot" class="khung-hoc-phan-2-cot">
        @include('partials.sidebar-mon-hoc', [
            'hocPhan' => $hocPhan,
            'dsBaiKT' => $dsBaiKT,
            'muc' => 'tai-lieu',
            'chuongHienTaiId' => $chuong->id,
        ])

        {{-- Nội dung trang mẫu cho từng chương tài liệu --}}
        <div class="noi-dung-mon-phai">
            <div class="khung-noi-dung-mon">
                <div class="thanh-tren-mon">
                    <nav class="duong-dan-nhanh" aria-label="Đường dẫn">
                        <a href="{{ route('trang-chu') }}">Trang chủ</a>
                        <span>/</span>
                        <a href="{{ route('hoc-phan.chi-tiet', $hocPhan->slug) }}">{{ $hocPhan->ten }}</a>
                        <span>/</span>
                        <a href="{{ route('hoc-phan.chi-tiet', ['slug' => $hocPhan->slug, 'muc' => 'tai-lieu']) }}">Tài liệu</a>
                        <span>/</span>
                        <span class="duong-dan-nhanh__hien-tai" aria-current="page">{{ $chuong->ten }}</span>
                    </nav>
                </div>

                <div class="dau-hoc-phan" data-xuat-hien="len">
                    <div>
                        <h1>{{ $chuong->ten }}</h1>
                        @if ($hocPhan->giangVien)
                            <p class="giang-vien-hp">Giảng viên phụ trách: <strong>{{ $hocPhan->giangVien->ho_ten }}</strong></p>
                        @endif
                    </div>
                </div>

                <div class="khung-tai-lieu-chuong">
                    <section class="muc-tai-lieu-mau" aria-labelledby="tieu-de-noi-dung-chuong">
                        <div class="muc-tai-lieu-mau__dau" data-xuat-hien="len">
                            <h2 id="tieu-de-noi-dung-chuong">Nội dung trọng tâm của chương</h2>
                        </div>

                        @if ($chuong->mo_ta)
                            <p class="muc-tai-lieu-mau__tom-tat" data-xuat-hien="len">{{ $chuong->mo_ta }}</p>
                        @endif

                        <div class="luoi-muc-bai-hoc">
                            <article class="the-muc-bai-hoc" data-xuat-hien="the">
                                <h3>1. Mục tiêu học tập</h3>
                                <p>Khung mô tả mục tiêu kiến thức và kỹ năng sinh viên cần đạt sau khi hoàn thành Chương {{ $chuong->thu_tu }} của học phần {{ $hocPhan->ten }}.</p>
                            </article>

                            <article class="the-muc-bai-hoc" data-xuat-hien="the">
                                <h3>2. Tóm tắt lý thuyết</h3>
                                <p>Khu vực trình bày nội dung bài giảng, khái niệm cốt lõi, sơ đồ minh họa và ví dụ mẫu của chương.</p>
                            </article>

                            <article class="the-muc-bai-hoc" data-xuat-hien="the">
                                <h3>3. Ghi chú &amp; Ôn tập nhanh</h3>
                                <p>Tổng hợp các điểm cần lưu ý trước khi làm bài kiểm tra trắc nghiệm liên quan tới Chương {{ $chuong->thu_tu }}.</p>
                            </article>
                        </div>
                    </section>

                    <section class="muc-tai-lieu-mau" aria-labelledby="tieu-de-tep-dinh-kem">
                        <div class="muc-tai-lieu-mau__dau" data-xuat-hien="len">
                            <h2 id="tieu-de-tep-dinh-kem">Tài liệu học tập &amp; Bài tập đính kèm</h2>
                        </div>

                        <div class="ds-tep-mau">
                            <div class="the-tep-mau" data-xuat-hien="the">
                                <div>
                                    <strong>Slide bài giảng — Chương {{ $chuong->thu_tu }}</strong>
                                    <span>Định dạng PDF / PPTX</span>
                                </div>
                                <span class="trang-thai-tep">Chờ cập nhật tệp</span>
                            </div>

                            <div class="the-tep-mau" data-xuat-hien="the">
                                <div>
                                    <strong>Tài liệu đọc thêm &amp; Bài tập thực hành</strong>
                                    <span>Định dạng PDF / DOCX</span>
                                </div>
                                <span class="trang-thai-tep">Chờ cập nhật tệp</span>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
