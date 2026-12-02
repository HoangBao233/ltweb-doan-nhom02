@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
<div class="khung-chinh khoi-trang-chu">
    <section class="danh-sach-hoc-phan" aria-labelledby="tieu-de-hoc-phan">
        <div class="dau-muc">
            <h1 id="tieu-de-hoc-phan" class="tieu-de-danh-muc">Danh mục Học phần</h1>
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
                            <span class="so-chuong">{{ $hp->chuongs_count }} chương</span>
                        </div>
                        <h2 class="the-hoc-phan__ten">
                            <a href="{{ route('hoc-phan.chi-tiet', $hp->slug) }}">{{ $hp->ten }}</a>
                        </h2>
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
