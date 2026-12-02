<footer class="chan-trang-toi">
    <div class="khung-chinh">
        <div class="chan-trang-toi__luoi">
            {{-- Cột 1: Thông tin thương hiệu & liên hệ --}}
            <div class="chan-trang-toi__cot-chinh">
                <a href="{{ route('trang-chu') }}" class="chan-trang-toi__logo">
                    <span class="logo-rieng__bieu-tuong" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4" />
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>
                    </span>
                    <span class="chan-trang-toi__ten">ClassQuiz</span>
                </a>

                <p class="chan-trang-toi__mo-ta">
                    Ôn thi, soạn đề và tổ chức thi trắc nghiệm trực tuyến cho lớp học trên cùng một nền tảng.
                </p>

                <ul class="chan-trang-toi__lien-he">
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>Hỗ trợ 08:00 – 22:00 hằng ngày</span>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <a href="mailto:support@classquiz.vn">support@classquiz.vn</a>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span>0825020006</span>
                    </li>
                </ul>

                <div class="chan-trang-toi__mxh">
                    <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" class="nut-mxh" aria-label="Facebook ClassQuiz" title="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.77l-.44 2.89h-2.33v6.99A10 10 0 0 0 22 12z"/></svg>
                    </a>
                    <a href="https://zalo.me" target="_blank" rel="noopener noreferrer" class="nut-mxh" aria-label="Zalo ClassQuiz" title="Zalo">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" fill="currentColor"/>
                            <text x="12" y="15" text-anchor="middle" font-family="Arial, sans-serif" font-size="7.5" font-weight="700" fill="#0f172a">Zalo</text>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Cột 2: Nền tảng & Về chúng tôi --}}
            <div class="chan-trang-toi__cot">
                <h3 class="chan-trang-toi__tieu-de">Nền tảng</h3>
                <ul class="chan-trang-toi__ds">
                    <li><a href="{{ route('trang-chu') }}">Trang chủ ClassQuiz</a></li>
                    <li><a href="{{ route('ve-chung-toi') }}">Về chúng tôi</a></li>
                    <li><a href="{{ route('dang-nhap') }}">Cổng đăng nhập</a></li>
                </ul>
            </div>

            {{-- Cột 3: Giải pháp & Tài nguyên --}}
            <div class="chan-trang-toi__cot">
                <h3 class="chan-trang-toi__tieu-de">Giải pháp &amp; Tài nguyên</h3>
                <ul class="chan-trang-toi__ds">
                    <li><a href="{{ route('hoc-phan.chi-tiet', ['slug' => 'an-toan-thong-tin', 'muc' => 'bai-kiem-tra']) }}">Thi trắc nghiệm trực tuyến</a></li>
                    <li><a href="{{ route('hoc-phan.chi-tiet', ['slug' => 'lap-trinh-python-co-ban']) }}">Ôn tập kiến thức theo chương</a></li>
                    <li><a href="{{ route('hoc-phan.chi-tiet', ['slug' => 'lap-trinh-nang-cao', 'muc' => 'tai-lieu']) }}">Kho đề thi &amp; tài liệu</a></li>
                    <li><a href="{{ route('hoc-phan.chi-tiet', ['slug' => 'he-dieu-hanh', 'muc' => 'bai-giang']) }}">Bài giảng môn học</a></li>
                </ul>
            </div>
        </div>

        <div class="chan-trang-toi__day">
            <div class="chan-trang-toi__don-vi">
                <strong>ClassQuiz — Nền tảng Thi trắc nghiệm trực tuyến cho lớp học</strong>
                <p>Khoa Toán – Tin, Trường Đại học Sư phạm – Đại học Đà Nẵng | Nhóm 02</p>
                <p class="chan-trang-toi__ban-quyen">&copy; 2026 ClassQuiz | Nhóm 02</p>
            </div>

            <div class="chan-trang-toi__phap-ly">
                <a href="{{ route('dieu-khoan') }}">Điều khoản sử dụng</a>
                <a href="{{ route('chinh-sach-bao-mat') }}">Chính sách bảo mật</a>
            </div>
        </div>
    </div>
</footer>
