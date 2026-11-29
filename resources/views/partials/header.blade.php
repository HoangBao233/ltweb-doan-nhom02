<header class="header-it-edu">
    <div class="khung-chinh header-mot-hang">
        {{-- Logo bên trái theo phong cách TracNghiemhay (xanh đậm + cam) --}}
        <a href="{{ route('trang-chu') }}" class="logo-moi" aria-label="IT-EDU Trang chủ">
            <span class="logo-moi__xanh">IT</span><span class="logo-moi__cam">-EDU</span><span class="logo-moi__duoi">.ued</span>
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

        {{-- Thanh điều hướng 1 hàng giữa header --}}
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
                    <ul class="menu-tha-card" role="menu">
                        @foreach ($nhomHeThong as $hp)
                            <li role="none">
                                <a href="{{ route('hoc-phan.chi-tiet', $hp->slug) }}" class="menu-tha-card__link" role="menuitem">
                                    {{ $hp->ten }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="muc-ngang muc-ngang--co-con" data-dropdown>
                    <button type="button" class="nut-ngang" aria-expanded="false" data-dropdown-toggle>
                        <span>Lập trình &amp; CSDL</span>
                        <svg class="chevron-nho" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <ul class="menu-tha-card" role="menu">
                        @foreach ($nhomLapTrinh as $hp)
                            <li role="none">
                                <a href="{{ route('hoc-phan.chi-tiet', $hp->slug) }}" class="menu-tha-card__link" role="menuitem">
                                    {{ $hp->ten }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="muc-ngang muc-ngang--co-con" data-dropdown>
                    <button type="button" class="nut-ngang" aria-expanded="false" data-dropdown-toggle>
                        <span>Công nghệ &amp; IoT</span>
                        <svg class="chevron-nho" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <ul class="menu-tha-card" role="menu">
                        @foreach ($nhomCongNghe as $hp)
                            <li role="none">
                                <a href="{{ route('hoc-phan.chi-tiet', $hp->slug) }}" class="menu-tha-card__link" role="menuitem">
                                    {{ $hp->ten }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="muc-ngang muc-ngang--co-con" data-dropdown>
                    <button type="button" class="nut-ngang" aria-expanded="false" data-dropdown-toggle>
                        <span>Bài kiểm tra</span>
                        <svg class="chevron-nho" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <ul class="menu-tha-card" role="menu">
                        @foreach ($dsHocPhanHeader->take(5) as $hp)
                            <li role="none">
                                <a href="{{ route('hoc-phan.chi-tiet', ['slug' => $hp->slug, 'muc' => 'bai-kiem-tra']) }}" class="menu-tha-card__link" role="menuitem">
                                    Đề thi {{ $hp->ten }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="muc-ngang muc-ngang--co-con" data-dropdown>
                    <button type="button" class="nut-ngang" aria-expanded="false" data-dropdown-toggle>
                        <span>Tất cả học phần</span>
                        <svg class="chevron-nho" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <ul class="menu-tha-card" role="menu">
                        @foreach ($dsHocPhanHeader as $hp)
                            <li role="none">
                                <a href="{{ route('hoc-phan.chi-tiet', $hp->slug) }}" class="menu-tha-card__link" role="menuitem">
                                    {{ $hp->ten }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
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
                    <a href="{{ route('dang-nhap') }}" class="nut-dang-nhap-moi">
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
