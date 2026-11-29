<header class="header-it-edu">
    {{-- Thanh tiện ích trên cùng màu xanh lá (giống itedu.com.vn, tiếng Việt, không có đăng ký) --}}
    <div class="thanh-tien-ich">
        <div class="khung-chinh thanh-tien-ich__noi-dung">
            <div class="thanh-tien-ich__trai">
                <button
                    type="button"
                    id="nut-mo-menu"
                    class="nut-hamburger"
                    aria-label="Mở hoặc đóng trình đơn điều hướng"
                    aria-expanded="false"
                    aria-controls="dieu-huong-chinh"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <line x1="3" y1="12" x2="21" y2="12" />
                        <line x1="3" y1="18" x2="21" y2="18" />
                    </svg>
                </button>

                <span class="lien-he-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    <span>Liên hệ: (+84) 935 222 304</span>
                </span>

                <span class="lien-he-item lien-he-item--email">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <span>Email: itedu.edu.vn@gmail.com</span>
                </span>
            </div>

            <div class="thanh-tien-ich__phai">
                @auth
                    <div class="nhom-tai-khoan-header">
                        <div class="menu-tha-tien-ich" data-dropdown>
                            <button
                                type="button"
                                class="nut-icon-tien-ich"
                                aria-label="Thông báo"
                                aria-expanded="false"
                                data-dropdown-toggle
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                                </svg>
                                <span class="cham-thong-bao" aria-hidden="true"></span>
                            </button>
                            <div class="hop-tha-tien-ich" role="region" aria-label="Danh sách thông báo">
                                <div class="hop-tha-tien-ich__tieu-de">Thông báo lớp học</div>
                                <p class="hop-tha-tien-ich__dong">
                                    Bài kiểm tra giữa kỳ <strong>An toàn thông tin</strong> đang mở trong hệ thống.
                                </p>
                            </div>
                        </div>

                        <div class="menu-tha-tien-ich" data-dropdown>
                            <button
                                type="button"
                                class="nut-icon-tien-ich"
                                aria-label="Tin nhắn"
                                aria-expanded="false"
                                data-dropdown-toggle
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                </svg>
                            </button>
                            <div class="hop-tha-tien-ich" role="region" aria-label="Hộp tin nhắn">
                                <div class="hop-tha-tien-ich__tieu-de">Tin nhắn</div>
                                <p class="hop-tha-tien-ich__dong">Chưa có tin nhắn mới từ giảng viên.</p>
                            </div>
                        </div>

                        <div class="menu-tha-tien-ich" data-dropdown>
                            <button
                                type="button"
                                class="nut-ho-so-user"
                                aria-expanded="false"
                                data-dropdown-toggle
                            >
                                <span class="ten-user-header">{{ auth()->user()->ho_ten }}</span>
                                <span class="anh-dai-dien-user" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="#6ab864">
                                        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
                                    </svg>
                                </span>
                                <span class="mui-ten-nho" aria-hidden="true">▾</span>
                            </button>

                            <div class="hop-tha-user" role="menu">
                                <div class="hop-tha-user__thong-tin">
                                    <strong>{{ auth()->user()->ho_ten }}</strong>
                                    <span>{{ auth()->user()->email }}</span>
                                    <span class="nhan-vai-tro">{{ auth()->user()->tenVaiTro() }}</span>
                                </div>
                                <a href="{{ route('trang-chu') }}" class="hop-tha-user__muc" role="menuitem">Trang chủ IT-EDU</a>
                                <form method="post" action="{{ route('dang-xuat') }}" class="form-dang-xuat-header">
                                    @csrf
                                    <button type="submit" class="hop-tha-user__muc hop-tha-user__muc--xuat" role="menuitem">
                                        Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="trang-thai-chua-dn">
                        <span>Bạn chưa đăng nhập.</span>
                        (<a href="{{ route('dang-nhap') }}" class="lien-ket-dang-nhap">Đăng nhập</a>)
                    </div>
                @endauth
            </div>
        </div>
    </div>

    {{-- Phần Header chính nền trắng: Logo IE IT-EDU + Menu Học phần Tiếng Việt màu cam --}}
    <div class="dau-trang-chinh">
        <div class="khung-chinh dau-trang-chinh__noi-dung">
            <a href="{{ route('trang-chu') }}" class="logo-it-edu" aria-label="IT-EDU Trang chủ">
                <span class="logo-it-edu__vong-tron" aria-hidden="true">IE</span>
                <span class="logo-it-edu__chu">
                    <span class="logo-it-edu__ten">IT-EDU</span>
                    <span class="logo-it-edu__phu">Thi trắc nghiệm trực tuyến</span>
                </span>
            </a>

            <nav id="dieu-huong-chinh" class="dieu-huong-chinh" aria-label="Danh mục học phần chính">
                <ul class="danh-sach-menu">
                    <li class="muc-menu">
                        <a
                            href="{{ route('trang-chu') }}"
                            class="muc-menu__lien-ket {{ request()->routeIs('trang-chu') ? 'muc-menu__lien-ket--active' : '' }}"
                            @if (request()->routeIs('trang-chu')) aria-current="page" @endif
                        >
                            Trang chủ
                        </a>
                    </li>

                    @foreach ($dsHocPhanHeader as $hp)
                        @php
                            $dangXemHp = request()->is('hoc-phan/' . $hp->slug);
                        @endphp
                        <li class="muc-menu muc-menu--co-con" data-dropdown>
                            <button
                                type="button"
                                class="muc-menu__nut {{ $dangXemHp ? 'muc-menu__lien-ket--active' : '' }}"
                                aria-expanded="false"
                                data-dropdown-toggle
                            >
                                <span>{{ $hp->ten }}</span>
                                <span class="muc-menu__mui-ten" aria-hidden="true">▾</span>
                            </button>

                            <ul class="menu-con" role="menu">
                                <li role="none">
                                    <a
                                        href="{{ route('hoc-phan.chi-tiet', ['slug' => $hp->slug, 'muc' => 'bai-giang']) }}"
                                        class="menu-con__lien-ket"
                                        role="menuitem"
                                    >
                                        Bài giảng
                                    </a>
                                </li>
                                <li role="none">
                                    <a
                                        href="{{ route('hoc-phan.chi-tiet', ['slug' => $hp->slug, 'muc' => 'tai-lieu']) }}"
                                        class="menu-con__lien-ket"
                                        role="menuitem"
                                    >
                                        Tài liệu
                                    </a>
                                </li>
                                <li role="none">
                                    <a
                                        href="{{ route('hoc-phan.chi-tiet', ['slug' => $hp->slug, 'muc' => 'bai-kiem-tra']) }}"
                                        class="menu-con__lien-ket"
                                        role="menuitem"
                                    >
                                        Bài kiểm tra
                                    </a>
                                </li>
                                <li role="none">
                                    <a
                                        href="{{ route('hoc-phan.chi-tiet', ['slug' => $hp->slug, 'muc' => 'ket-qua']) }}"
                                        class="menu-con__lien-ket"
                                        role="menuitem"
                                    >
                                        Kết quả &amp; Điểm số
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endforeach

                    <li class="muc-menu muc-menu--co-con muc-menu--ngon-ngu" data-dropdown>
                        <button
                            type="button"
                            class="muc-menu__nut"
                            aria-expanded="false"
                            data-dropdown-toggle
                        >
                            <span>Tiếng Việt (vi)</span>
                            <span class="muc-menu__mui-ten" aria-hidden="true">▾</span>
                        </button>
                        <ul class="menu-con menu-con--phai" role="menu">
                            <li role="none">
                                <a href="{{ route('trang-chu') }}" class="menu-con__lien-ket menu-con__lien-ket--chon" role="menuitem">
                                    Tiếng Việt (vi)
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</header>
