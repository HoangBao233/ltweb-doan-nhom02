@extends('layouts.app')

@section('title', $chuong->ten . ' - ' . $hocPhan->ten)

@section('content')
@php
    $dsBaiKT = $dsBaiKT ?? $hocPhan->dsLopHienThiCho(auth()->user())->flatMap->baiKiemTras->values();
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
                            @if ($coQuyenQuanLy)
                                <a
                                    href="{{ route('giang-vien.tai-lieu.index', ['hoc_phan_id' => $hocPhan->id, 'chuong_id' => $chuong->id]) }}"
                                    class="nut-chinh-cam nut-nho"
                                >+ Thêm tài liệu</a>
                            @endif
                        </div>

                        @if (session('thong_bao'))
                            <div role="status" class="thong-bao-thanh-cong">{{ session('thong_bao') }}</div>
                        @endif

                        @if ($chuong->taiLieus->isEmpty())
                            <div class="hop-trong">
                                Chưa có tài liệu nào được đăng cho Chương {{ $chuong->thu_tu }}.
                                @if ($coQuyenQuanLy)
                                    Giảng viên có thể bấm <strong>+ Thêm tài liệu</strong> để tải tệp hoặc gắn liên kết học tập.
                                @endif
                            </div>
                        @else
                            <div class="ds-tep-mau">
                                @foreach ($chuong->taiLieus as $tl)
                                    <article class="the-tep-mau the-tai-lieu-chuong" data-xuat-hien="the">
                                        <div class="the-tai-lieu-chuong__thong-tin">
                                            <div class="the-tai-lieu-chuong__nhan">
                                                <span class="nhan-phan-loai">{{ $tl->tenLoai() }}</span>
                                                @if ($tl->loai === 'tep' && $tl->dungLuongHienThi() !== '')
                                                    <span class="chu-thich-nho">{{ $tl->ten_tep_goc }} ({{ $tl->dungLuongHienThi() }})</span>
                                                @endif
                                            </div>
                                            <strong>{{ $tl->tieu_de }}</strong>
                                            @if ($tl->mo_ta)
                                                <span>{{ $tl->mo_ta }}</span>
                                            @endif
                                            @if ($tl->loai === 'bai_giang' && $tl->noi_dung)
                                                <div class="noi-dung-bai-giang">{!! nl2br(e($tl->noi_dung)) !!}</div>
                                            @endif
                                        </div>

                                        <div class="the-tai-lieu-chuong__hanh-dong">
                                            @if ($tl->loai === 'tep')
                                                <a href="{{ route('tai-lieu.tai-ve', $tl->id) }}" class="nut-chinh-xanh nut-nho">Tải xuống</a>
                                            @elseif ($tl->loai === 'lien_ket')
                                                <a href="{{ route('tai-lieu.tai-ve', $tl->id) }}" target="_blank" rel="noopener noreferrer" class="nut-chinh-xanh nut-nho">Mở liên kết</a>
                                            @endif

                                            @if ($coQuyenQuanLy)
                                                <form
                                                    method="post"
                                                    action="{{ route('giang-vien.tai-lieu.destroy', $tl->id) }}"
                                                    data-xac-nhan="Bạn chắc chắn muốn xoá tài liệu '{{ $tl->tieu_de }}'?"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="nut-nguy-hiem nut-nho">Xoá</button>
                                                </form>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@include('partials.katex-assets')
@push('scripts')
<script src="{{ asset('js/giang-vien.js') }}?v={{ filemtime(public_path('js/giang-vien.js')) }}" defer></script>
@endpush
