@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
{{-- Phần giới thiệu ClassQuiz đồng bộ tông Sáng - Xanh lam - Cam của toàn trang --}}
<section class="gioi-thieu-hero" aria-labelledby="tieu-de-gioi-thieu">
    <div class="khung-chinh gioi-thieu-hero__luoi">
        <div class="gioi-thieu-hero__noi-dung">
            <h1 id="tieu-de-gioi-thieu" class="gioi-thieu-hero__tieu-de hero-vao hero-vao--1">
                Tổ chức và làm bài <span class="chu-nhan-xanh">trắc nghiệm trực tuyến</span> hiệu quả cùng <span class="chu-nhan-cam">ClassQuiz</span>
            </h1>

            <p class="gioi-thieu-hero__mo-ta hero-vao hero-vao--2">
                ClassQuiz kết nối giảng viên và sinh viên trong từng lớp học phần: chuẩn hóa ngân hàng câu hỏi theo chương, sinh đề thi theo ma trận ngẫu nhiên, theo dõi thời gian làm bài từ máy chủ và tự động lưu đáp án an toàn.
            </p>

            <div class="gioi-thieu-hero__hanh-dong hero-vao hero-vao--3">
                <a href="#danh-muc-hoc-phan" class="nut-chinh-cam">Xem danh mục học phần</a>
            </div>

            <div class="gioi-thieu-hero__diem-manh">
                <div class="diem-manh-item hero-vao hero-vao--4">
                    <strong>Ngân hàng theo chương</strong>
                    <span>Hỗ trợ câu một đáp án &amp; nhiều đáp án</span>
                </div>
                <div class="diem-manh-item hero-vao hero-vao--5">
                    <strong>Đề thi ma trận riêng</strong>
                    <span>Xáo câu hỏi và đáp án cho từng sinh viên</span>
                </div>
                <div class="diem-manh-item hero-vao hero-vao--6">
                    <strong>Tự lưu &amp; Chấm ngay</strong>
                    <span>Đồng bộ liên tục, thống kê kết quả tức thì</span>
                </div>
            </div>
        </div>

        {{-- Minh họa giao diện phòng thi ClassQuiz thiết kế riêng --}}
        <div class="gioi-thieu-hero__minh-hoa hero-vao hero-vao--minh-hoa" aria-hidden="true">
            <svg viewBox="0 0 440 340" fill="none" xmlns="http://www.w3.org/2000/svg" class="svg-hero-quiz">
                {{-- Vòng tròn nền dịu nhẹ đồng bộ màu web --}}
                <g class="hero-svg-nen">
                    <circle cx="235" cy="170" r="145" fill="#DBEAFE" fill-opacity="0.65" />
                    <circle cx="330" cy="90" r="55" fill="#FFEDD5" fill-opacity="0.85" />
                </g>

                {{-- Thẻ giao diện phòng thi trực tuyến ClassQuiz --}}
                <g class="hero-svg-khung">
                    <rect x="44" y="34" width="332" height="248" rx="16" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="1.5" />
                    {{-- Thanh đầu thẻ bài thi --}}
                    <rect x="44" y="34" width="332" height="48" rx="16" fill="#1E40AF" />
                    <rect x="44" y="64" width="332" height="18" fill="#1E40AF" />
                    <circle cx="68" cy="58" r="5" fill="#93C5FD" />
                    <rect x="82" y="53" width="142" height="10" rx="5" fill="#FFFFFF" />
                    {{-- Huy hiệu đồng hồ máy chủ góc phải --}}
                    <rect x="282" y="45" width="76" height="26" rx="13" fill="#F37021" />
                    <circle cx="297" cy="58" r="6" stroke="#FFFFFF" stroke-width="1.8" />
                    <path d="M297 55v3l2 1.5" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" />
                    <rect x="309" y="54" width="38" height="8" rx="4" fill="#FFFFFF" />
                </g>

                {{-- Nội dung câu hỏi mẫu --}}
                <g class="hero-svg-cau-hoi">
                    <rect x="68" y="100" width="72" height="18" rx="9" fill="#EFF6FF" />
                    <rect x="78" y="106" width="52" height="6" rx="3" fill="#1D4ED8" />
                    <rect x="68" y="128" width="276" height="11" rx="5.5" fill="#1E293B" />
                    <rect x="68" y="146" width="210" height="9" rx="4.5" fill="#64748B" />
                </g>

                {{-- 3 phương án trắc nghiệm (1 phương án được chọn màu xanh) --}}
                <g class="hero-svg-lua-chon hero-svg-lua-chon--1">
                    <rect x="68" y="170" width="284" height="30" rx="8" fill="#F8FAFC" stroke="#E2E8F0" stroke-width="1.2" />
                    <circle cx="86" cy="185" r="7" stroke="#94A3B8" stroke-width="1.6" />
                    <rect x="104" y="181" width="150" height="8" rx="4" fill="#94A3B8" />
                </g>

                <g class="hero-svg-lua-chon hero-svg-lua-chon--2">
                    <rect x="68" y="208" width="284" height="32" rx="8" fill="#EFF6FF" stroke="#1E40AF" stroke-width="1.8" />
                    <circle cx="86" cy="224" r="8" fill="#1E40AF" />
                    <path class="hero-svg-tich" d="M82.5 224l2.5 2.5 5-5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <rect x="104" y="220" width="184" height="8" rx="4" fill="#1E3A8A" />
                </g>

                <g class="hero-svg-lua-chon hero-svg-lua-chon--3">
                    <rect x="68" y="248" width="284" height="24" rx="7" fill="#F8FAFC" stroke="#E2E8F0" stroke-width="1.2" />
                    <circle cx="86" cy="260" r="6.5" stroke="#94A3B8" stroke-width="1.6" />
                    <rect x="104" y="256" width="128" height="7" rx="3.5" fill="#94A3B8" />
                </g>

                {{-- Thẻ nổi chấm điểm & lưu tự động bên góc dưới phải --}}
                <g class="hero-svg-the-noi">
                    <rect x="242" y="252" width="166" height="62" rx="12" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="1.5" />
                    <circle cx="268" cy="283" r="15" fill="#FFF7ED" stroke="#F37021" stroke-width="1.5" />
                    <path class="hero-svg-tich hero-svg-tich--cam" d="M262 283l4 4 8-8" stroke="#F37021" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                    <rect x="292" y="270" width="96" height="9" rx="4.5" fill="#1E293B" />
                    <rect x="292" y="286" width="68" height="7" rx="3.5" fill="#1D4ED8" />
                </g>
            </svg>
        </div>
    </div>
</section>

{{-- Danh mục học phần nằm bên dưới phần giới thiệu --}}
@php
    $coBoLoc = $tuKhoa !== '' || $tinChi !== null || $giangVienId !== null || $sapXep !== 'mac_dinh';
@endphp
<div id="danh-muc-hoc-phan" class="khung-chinh khoi-trang-chu khoi-danh-muc">
    <section class="danh-sach-hoc-phan" aria-labelledby="tieu-de-hoc-phan">
        <div class="dau-muc dau-muc--trang-chu" data-xuat-hien="len">
            <div class="dau-muc__tieu-de-nhom">
                <h2 id="tieu-de-hoc-phan" class="tieu-de-danh-muc">Danh mục Học phần</h2>
                <span class="so-luong-danh-muc">{{ $dsHocPhan->total() }} học phần</span>
            </div>

            <form method="get" action="{{ route('trang-chu') }}#danh-muc-hoc-phan" class="bo-loc-trang-chu">
                @if ($tuKhoa !== '')
                    <input type="hidden" name="q" value="{{ $tuKhoa }}">
                @endif

                <label for="loc-tin-chi" class="an-man-hinh">Lọc theo tín chỉ</label>
                <select id="loc-tin-chi" name="tin_chi" class="o-chon-trang-chu">
                    <option value="">Tất cả tín chỉ</option>
                    @foreach ($dsTinChi as $tc)
                        <option value="{{ $tc }}" @selected($tinChi === (int) $tc)>{{ $tc }} tín chỉ</option>
                    @endforeach
                </select>

                @if ($dsGiangVienLoc->isNotEmpty())
                    <label for="loc-giang-vien" class="an-man-hinh">Lọc theo giảng viên</label>
                    <select id="loc-giang-vien" name="giang_vien" class="o-chon-trang-chu">
                        <option value="">Tất cả giảng viên</option>
                        @foreach ($dsGiangVienLoc as $gv)
                            <option value="{{ $gv->id }}" @selected($giangVienId === (int) $gv->id)>{{ $gv->ho_ten }}</option>
                        @endforeach
                    </select>
                @endif

                <label for="sap-xep-hp" class="an-man-hinh">Sắp xếp học phần</label>
                <select id="sap-xep-hp" name="sap_xep" class="o-chon-trang-chu">
                    <option value="mac_dinh" @selected($sapXep === 'mac_dinh')>Sắp xếp: Mặc định</option>
                    <option value="ten_asc" @selected($sapXep === 'ten_asc')>Tên học phần (A - Z)</option>
                    <option value="ten_desc" @selected($sapXep === 'ten_desc')>Tên học phần (Z - A)</option>
                    <option value="tin_chi_desc" @selected($sapXep === 'tin_chi_desc')>Tín chỉ (Cao - Thấp)</option>
                    <option value="chuong_desc" @selected($sapXep === 'chuong_desc')>Số chương (Nhiều - Ít)</option>
                </select>

                <button type="submit" class="nut-loc-trang-chu">Áp dụng</button>

                @if ($coBoLoc)
                    <a href="{{ route('trang-chu') }}#danh-muc-hoc-phan" class="lien-ket-xoa-loc">Xem tất cả học phần</a>
                @endif
            </form>
        </div>

        @if ($dsHocPhan->isEmpty())
            <div class="hop-trong" data-xuat-hien="len">
                @if ($tuKhoa !== '')
                    Không tìm thấy học phần nào khớp với từ khóa "{{ $tuKhoa }}".
                @elseif ($coBoLoc)
                    Không có học phần nào phù hợp với bộ lọc đã chọn.
                @elseif (auth()->check() && auth()->user()->laSinhVien())
                    Bạn chưa được phân vào lớp học phần nào. Vui lòng liên hệ Quản trị viên để được cấp lớp.
                @elseif (auth()->check() && auth()->user()->laGiangVien())
                    Bạn chưa được phân công giảng dạy học phần hoặc lớp học phần nào.
                @else
                    Chưa có học phần nào được mở.
                @endif
            </div>
        @else
            <div class="luoi-hoc-phan">
                @php
                    $dsMauThe = ['xanh', 'cam', 'cham', 'la'];
                @endphp
                @foreach ($dsHocPhan as $hp)
                    @php
                        $lopMau = $dsMauThe[$loop->index % count($dsMauThe)];
                    @endphp
                    <a
                        href="{{ route('hoc-phan.chi-tiet', $hp->slug) }}"
                        class="the-hoc-phan the-hoc-phan--{{ $lopMau }}"
                        data-xuat-hien="the"
                    >
                        <div class="the-hoc-phan__bia" aria-hidden="true"></div>
                        <div class="the-hoc-phan__than">
                            <h3 class="the-hoc-phan__ten">{{ $hp->ten }}</h3>
                            <p class="the-hoc-phan__phu">
                                {{ $hp->ma_hp }} - {{ $hp->so_tin_chi }} tín chỉ - {{ $hp->chuongs_count }} chương
                            </p>
                            @if (auth()->check() && ! auth()->user()->laQuanTri() && $hp->lops->isNotEmpty())
                                <p class="the-hoc-phan__lop">
                                    Lớp: {{ $hp->lops->pluck('ten_lop')->implode(', ') }}
                                </p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="phan-trang-trang-chu">
                {{ $dsHocPhan->links('partials.phan-trang') }}
            </div>
        @endif
    </section>
</div>
@endsection
