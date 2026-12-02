@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
{{-- Phần giới thiệu trang web (Hero nền tối hiện đại) --}}
<section class="gioi-thieu-hero" aria-labelledby="tieu-de-gioi-thieu">
    <div class="khung-chinh gioi-thieu-hero__luoi">
        <div class="gioi-thieu-hero__noi-dung">
            <span class="gioi-thieu-hero__nhan">Hệ thống thi trắc nghiệm lớp học • ClassQuiz</span>

            <h1 id="tieu-de-gioi-thieu" class="gioi-thieu-hero__tieu-de">
                Trắc nghiệm online có đáp án cho mọi lớp, mọi kỳ thi
            </h1>

            <p class="gioi-thieu-hero__mo-ta">
                Nền tảng hỗ trợ giảng viên xây dựng ngân hàng câu hỏi theo chương, sinh đề thi theo ma trận ngẫu nhiên và giúp sinh viên làm bài kiểm tra trực tuyến với đồng hồ máy chủ, tự lưu từng đáp án và chấm điểm tức thì.
            </p>

            <div class="gioi-thieu-hero__hanh-dong">
                <a href="#danh-muc-hoc-phan" class="nut-ngoc-bich">Khám phá học phần</a>
                @guest
                    <a href="{{ route('dang-nhap') }}" class="nut-vien-sang">Đăng nhập vào lớp</a>
                @endguest
            </div>

            <div class="gioi-thieu-hero__tu-khoa">
                <span>Môn tiêu biểu:</span>
                @foreach ($dsHocPhan->take(5) as $hpNhanh)
                    <a href="{{ route('hoc-phan.chi-tiet', $hpNhanh->slug) }}" class="the-tu-khoa">
                        {{ $hpNhanh->ten }}
                    </a>
                @endforeach
            </div>

            <div class="gioi-thieu-hero__diem-manh">
                <div class="diem-manh-item">
                    <strong>Ma trận chuẩn</strong>
                    <span>Sinh đề ngẫu nhiên theo chương &amp; mức độ</span>
                </div>
                <div class="diem-manh-item">
                    <strong>Tự lưu bài làm</strong>
                    <span>Đồng bộ đáp án liên tục không lo mất bài</span>
                </div>
                <div class="diem-manh-item">
                    <strong>Chấm điểm ngay</strong>
                    <span>Xem kết quả và thống kê từng câu hỏi</span>
                </div>
            </div>
        </div>

        <div class="gioi-thieu-hero__minh-hoa" aria-hidden="true">
            <svg viewBox="0 0 420 320" fill="none" xmlns="http://www.w3.org/2000/svg" class="svg-hero-quiz">
                {{-- Giá sách tài liệu học phần --}}
                <rect x="132" y="28" width="215" height="175" rx="14" fill="#0d4f49" stroke="#1b7a70" stroke-width="2" />
                <rect x="148" y="42" width="183" height="82" rx="6" fill="#083834" />
                <rect x="158" y="52" width="28" height="66" rx="4" fill="#34d399" />
                <rect x="192" y="48" width="28" height="70" rx="4" fill="#5eead4" />
                <rect x="226" y="55" width="28" height="63" rx="4" fill="#2dd4bf" />
                <rect x="260" y="50" width="28" height="68" rx="4" fill="#6ee7b7" />
                <rect x="294" y="56" width="28" height="62" rx="4" fill="#14b8a6" />
                <circle cx="172" cy="100" r="5" fill="#064e3b" />
                <circle cx="206" cy="100" r="5" fill="#064e3b" />
                <circle cx="240" cy="100" r="5" fill="#064e3b" />
                <circle cx="274" cy="100" r="5" fill="#064e3b" />
                <circle cx="308" cy="100" r="5" fill="#064e3b" />

                {{-- Tập phiếu trắc nghiệm bên trái --}}
                <rect x="44" y="128" width="110" height="126" rx="10" fill="#cbd5e1" transform="rotate(-12 44 128)" />
                <rect x="52" y="114" width="112" height="130" rx="10" fill="#f8fafc" stroke="#94a3b8" stroke-width="1.5" transform="rotate(-8 52 114)" />
                <circle cx="76" cy="144" r="6" fill="#fb923c" />
                <rect x="90" y="140" width="52" height="7" rx="3.5" fill="#cbd5e1" />
                <circle cx="80" cy="168" r="6" fill="#14b8a6" />
                <rect x="94" y="164" width="52" height="7" rx="3.5" fill="#cbd5e1" />
                <circle cx="84" cy="192" r="6" fill="#fb923c" />
                <rect x="98" y="188" width="52" height="7" rx="3.5" fill="#cbd5e1" />

                {{-- Laptop làm bài thi trắc nghiệm --}}
                <rect x="136" y="132" width="166" height="106" rx="10" fill="#1e293b" stroke="#94a3b8" stroke-width="2" />
                <rect x="145" y="140" width="148" height="90" rx="6" fill="#ffffff" />
                <rect x="162" y="154" width="90" height="9" rx="4.5" fill="#cbd5e1" />
                <rect x="162" y="169" width="66" height="7" rx="3.5" fill="#e2e8f0" />
                <rect x="160" y="187" width="24" height="24" rx="5" fill="#f1f5f9" stroke="#94a3b8" stroke-width="1.5" />
                <rect x="192" y="187" width="24" height="24" rx="5" fill="#ecfdf5" stroke="#10b981" stroke-width="2" />
                <path d="M198 199l4 4 8-8" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                <rect x="224" y="187" width="24" height="24" rx="5" fill="#f1f5f9" stroke="#94a3b8" stroke-width="1.5" />
                <rect x="256" y="187" width="24" height="24" rx="5" fill="#f1f5f9" stroke="#94a3b8" stroke-width="1.5" />
                {{-- Bàn phím laptop --}}
                <path d="M126 240h186l18 42a8 8 0 0 1-7.4 11H115.4a8 8 0 0 1-7.4-11l18-42z" fill="#e2e8f0" stroke="#94a3b8" stroke-width="1.5" />
                <rect x="148" y="250" width="142" height="18" rx="4" fill="#475569" />
                <rect x="194" y="274" width="50" height="12" rx="3" fill="#cbd5e1" />

                {{-- Đồng hồ đếm ngược thời gian thi --}}
                <circle cx="348" cy="202" r="40" fill="#fde68a" stroke="#f59e0b" stroke-width="4" />
                <circle cx="348" cy="202" r="31" fill="#ffffff" />
                <rect x="342" y="150" width="12" height="10" rx="2" fill="#f59e0b" />
                <line x1="348" y1="202" x2="348" y2="180" stroke="#1e293b" stroke-width="3" stroke-linecap="round" />
                <line x1="348" y1="202" x2="365" y2="210" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" />
                <circle cx="348" cy="202" r="3.5" fill="#1e293b" />

                {{-- Kính lúp tra cứu --}}
                <circle cx="308" cy="252" r="22" fill="#ccfbf1" fill-opacity="0.7" stroke="#0d9488" stroke-width="4" />
                <line x1="292" y1="268" x2="274" y2="286" stroke="#0f766e" stroke-width="6" stroke-linecap="round" />
            </svg>
        </div>
    </div>
</section>

{{-- Danh mục học phần được đẩy xuống dưới phần giới thiệu --}}
<div id="danh-muc-hoc-phan" class="khung-chinh khoi-trang-chu khoi-danh-muc">
    <section class="danh-sach-hoc-phan" aria-labelledby="tieu-de-hoc-phan">
        <div class="dau-muc">
            <h2 id="tieu-de-hoc-phan" class="tieu-de-danh-muc">Danh mục Học phần</h2>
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
