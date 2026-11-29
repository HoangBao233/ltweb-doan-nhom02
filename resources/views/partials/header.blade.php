<header class="header-eduquiz">
    <div class="khung-chinh header-mot-hang">
        {{-- Logo thương hiệu riêng: Biểu tượng trắc nghiệm + EduQuiz (Khoa Toán - Tin) --}}
        <a href="{{ route('trang-chu') }}" class="logo-rieng" aria-label="EduQuiz UED Trang chủ">
            <span class="logo-rieng__bieu-tuong" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4" />
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                </svg>
            </span>
            <span class="logo-rieng__chu">
                <span class="logo-rieng__ten">
                    <span class="logo-rieng__xanh">Edu</span><span class="logo-rieng__cam">Quiz</span>
                </span>
                <span class="logo-rieng__phu">Khoa Toán – Tin • UED</span>
            </span>
        </a>

        {{-- Nút mở menu trên điện thoại --}}
        <button
            type="button"
            id="nut-mo-menu"
            class="nut-hamburger-moi"
            aria-label="Mở hoặc đóng menu điều hướng"
            aria-expanded="false"
            aria-controls="dieu-huong-chinh"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6" />
                <line x1="3" y1="12" x2="21" y2="12" />
                <line x1="3" y1="18" x2="21" y2="18" />
            </svg>
        </button>

        {{-- Thanh điều hướng gọn 1 hàng --}}
        <nav id="dieu-huong-chinh" class="dieu-huong-moi" aria-label="Menu chính">
            @php
                $nhomHeThong = $dsHocPhanHeader->whereIn('ma_hp', ['IT101', 'IT102', 'IT103', 'IT104']);
                $nhomLapTrinh = $dsHocPhanHeader->whereIn('ma_hp', ['IT105', 'IT106', 'IT107', 'IT110']);
                $nhomCongNghe = $dsHocPhanHeader->whereIn('ma_hp', ['IT108', 'IT109']);
            @endphp

            <ul class="menu-mot-hang">
                <li class="muc-ngang">
                    <a
                        href="{{ route('trang-chu') }}"
                        class="lien-ket-ngang {{ request()->routeIs('trang-chu') ? 'lien-ket-ngang--active' : '' }}"
                        @if (request()->routeIs('trang-chu')) aria-current="page" @endif
                    >
                        Trang chủ
                    </a>
                </li>

                <li class="muc-ngang muc-ngang--co-con" data-dropdown>
                    <button type="button" class="nut-ngang" aria-expanded="false" data-dropdown-toggle>
                        <span>Hệ thống &amp; An toàn</span>
                        <svg class="chevron-nho" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="bang-tha-menu" role="menu">
                        <div class="bang-tha-menu__tieu-de">Học phần nền tảng &amp; bảo mật</div>
                        <ul class="bang-tha-menu__ds">
                            @foreach ($nhomHeThong as $hp)
                                <li role="none">
                                    <a href="{{ route('hoc-phan.chi-tiet', $hp->slug) }}" class="bang-tha-menu__link" role="menuitem">
                                        <span>{{ $hp->ten }}</span>
                                        <span class="bang-tha-menu__tag">{{ $hp->chuongs_count ?? 2 }} chương</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </li>

                <li class="muc-ngang muc-ngang--co-con" data-dropdown>
                    <button type="button" class="nut-ngang" aria-expanded="false" data-dropdown-toggle>
                        <span>Lập trình &amp; Dữ liệu</span>
                        <svg class="chevron-nho" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="bang-tha-menu" role="menu">
                        <div class="bang-tha-menu__tieu-de">Lập trình &amp; Cơ sở dữ liệu</div>
                        <ul class="bang-tha-menu__ds">
                            @foreach ($nhomLapTrinh as $hp)
                                <li role="none">
                                    <a href="{{ route('hoc-phan.chi-tiet', $hp->slug) }}" class="bang-tha-menu__link" role="menuitem">
                                        <span>{{ $hp->ten }}</span>
                                        <span class="bang-tha-menu__tag">{{ $hp->chuongs_count ?? 2 }} chương</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </li>

                <li class="muc-ngang muc-ngang--co-con" data-dropdown>
                    <button type="button" class="nut-ngang" aria-expanded="false" data-dropdown-toggle>
                        <span>Công nghệ số &amp; IoT</span>
                        <svg class="chevron-nho" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="bang-tha-menu" role="menu">
                        <div class="bang-tha-menu__tieu-de">Công nghệ ứng dụng</div>
                        <ul class="bang-tha-menu__ds">
                            @foreach ($nhomCongNghe as $hp)
                                <li role="none">
                                    <a href="{{ route('hoc-phan.chi-tiet', $hp->slug) }}" class="bang-tha-menu__link" role="menuitem">
                                        <span>{{ $hp->ten }}</span>
                                        <span class="bang-tha-menu__tag">{{ $hp->chuongs_count ?? 2 }} chương</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </li>

                <li class="muc-ngang muc-ngang--co-con" data-dropdown>
                    <button type="button" class="nut-ngang" aria-expanded="false" data-dropdown-toggle>
                        <span>Bài kiểm tra</span>
                        <svg class="chevron-nho" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="bang-tha-menu" role="menu">
                        <div class="bang-tha-menu__tieu-de">Phòng thi theo học phần</div>
                        <ul class="bang-tha-menu__ds">
                            @foreach ($dsHocPhanHeader->take(5) as $hp)
                                <li role="none">
                                    <a href="{{ route('hoc-phan.chi-tiet', ['slug' => $hp->slug, 'muc' => 'bai-kiem-tra']) }}" class="bang-tha-menu__link" role="menuitem">
                                        <span>Thi {{ $hp->ten }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </li>
            </ul>

            {{-- Khu vực tài khoản bên phải (chỉ có Đăng nhập, không có Đăng ký) --}}
            <div class="header-tai-khoan">
                @auth
                    <div class="menu-tha-tien-ich" data-dropdown>
                        <button type="button" class="nut-user-moi" aria-expanded="false" data-dropdown-toggle>
                            <span class="avatar-tron-moi" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <span class="ten-user-moi">{{ auth()->user()->ho_ten }}</span>
                            <svg class="chevron-nho" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </button>

                        <div class="hop-tha-user" role="menu">
                            <div class="hop-tha-user__thong-tin">
                                <strong>{{ auth()->user()->ho_ten }}</strong>
                                <span>{{ auth()->user()->email }}</span>
                                <span class="nhan-vai-tro">{{ auth()->user()->tenVaiTro() }}</span>
                            </div>
                            <a href="{{ route('trang-chu') }}" class="hop-tha-user__muc" role="menuitem">Trang chủ</a>
                            <form method="post" action="{{ route('dang-xuat') }}" class="form-dang-xuat-header">
                                @csrf
                                <button type="submit" class="hop-tha-user__muc hop-tha-user__muc--xuat" role="menuitem">
                                    Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('dang-nhap') }}" class="nut-dang-nhap-rieng">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                            <polyline points="10 17 15 12 10 7"/>
                            <line x1="15" y1="12" x2="3" y2="12"/>
                        </svg>
                        <span>Đăng nhập</span>
                    </a>
                @endauth
            </div>
        </nav>
    </div>
</header>
