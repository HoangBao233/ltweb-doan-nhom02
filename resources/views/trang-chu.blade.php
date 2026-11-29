@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
<div class="khung-chinh khoi-trang-chu">
    <section class="banner-chao-mung">
        <span class="nhan-de-tai">Đề tài LTW11 • Laravel 12</span>
        <h1>Hệ thống Thi Trắc Nghiệm Trực Tuyến Cho Lớp Học</h1>
        <p class="mo-ta-banner">
            Tìm kiếm học phần, ôn tập bài giảng và tham gia kiểm tra trắc nghiệm trực tuyến theo lớp học phần.
        </p>

        <form method="get" action="{{ route('trang-chu') }}" class="form-tim-hoc-phan" role="search">
            <label for="o-tim-kiem" class="an-man-hinh">Tìm kiếm học phần</label>
            <input
                id="o-tim-kiem"
                type="search"
                name="q"
                value="{{ $tuKhoa }}"
                placeholder="Tìm tên học phần hoặc mã học phần (ví dụ: Python, IT104)..."
                class="o-tim-kiem"
            >
            <button type="submit" class="nut-cam">Tìm kiếm</button>
        </form>

        <div class="chi-so-nhanh">
            <div class="the-chi-so">
                <strong>{{ $dsHocPhan->count() }}</strong>
                <span>Học phần đang mở</span>
            </div>
            <div class="the-chi-so">
                <strong>{{ $tongCauHoi }}</strong>
                <span>Câu hỏi ngân hàng</span>
            </div>
            <div class="the-chi-so">
                <strong>{{ $tongBaiKiemTra }}</strong>
                <span>Bài kiểm tra trực tuyến</span>
            </div>
        </div>
    </section>

    <section class="danh-sach-hoc-phan" aria-labelledby="tieu-de-hoc-phan">
        <div class="dau-muc">
            <h2 id="tieu-de-hoc-phan">Danh mục Học phần</h2>
            @if ($tuKhoa !== '')
                <a href="{{ route('trang-chu') }}" class="lien-ket-xoa-loc">Xem tất cả học phần</a>
            @endif
        </div>

        @if ($dsHocPhan->isEmpty())
            <div class="hop-trong">
                Không tìm thấy học phần nào khớp với từ khóa "{{ $tuKhoa }}".
            </div>
        @else
            <div class="luoi-hoc-phan">
                @foreach ($dsHocPhan as $hp)
                    <article class="the-hoc-phan">
                        <div class="the-hoc-phan__dau">
                            <span class="ma-hoc-phan">{{ $hp->ma_hp }}</span>
                            <span class="so-chuong">{{ $hp->chuongs_count }} chương</span>
                        </div>
                        <h3 class="the-hoc-phan__ten">
                            <a href="{{ route('hoc-phan.chi-tiet', $hp->slug) }}">{{ $hp->ten }}</a>
                        </h3>
                        <p class="the-hoc-phan__mo-ta">{{ $hp->mo_ta }}</p>
                        <div class="the-hoc-phan__chan">
                            <a href="{{ route('hoc-phan.chi-tiet', ['slug' => $hp->slug, 'muc' => 'bai-giang']) }}" class="link-nhanh">Bài giảng</a>
                            <a href="{{ route('hoc-phan.chi-tiet', ['slug' => $hp->slug, 'muc' => 'bai-kiem-tra']) }}" class="link-nhanh link-nhanh--cam">Bài kiểm tra</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
