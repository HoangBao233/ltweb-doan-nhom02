@php
    $tuKhoaHeader = is_string(request('q')) ? trim(request('q')) : '';
@endphp
<header class="header-eduquiz">
    <div class="khung-chinh header-mot-hang">
        {{-- Logo bên trái --}}
        <a href="{{ route('trang-chu') }}" class="logo-rieng" aria-label="ClassQuiz Trang chủ">
            <span class="logo-rieng__bieu-tuong" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4" />
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                </svg>
            </span>
            <span class="logo-rieng__chu">
                <span class="logo-rieng__ten">
                    <span class="logo-rieng__xanh">Class</span><span class="logo-rieng__cam">Quiz</span>
                </span>
            </span>
        </a>

        {{-- Cụm bên phải: Nút/Ô tìm kiếm + Đăng nhập --}}
        <div class="header-cum-phai">
            <div class="hop-tim-header {{ $tuKhoaHeader !== '' ? 'mo' : '' }}" id="hop-tim-header">
                <button
                    type="button"
                    id="nut-mo-tim-kiem"
                    class="nut-icon-tim-kiem"
                    aria-label="Mở ô tìm kiếm"
                    aria-expanded="{{ $tuKhoaHeader !== '' ? 'true' : 'false' }}"
                    aria-controls="form-tim-header"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                </button>

                <form method="get" action="{{ route('trang-chu') }}" id="form-tim-header" class="form-tim-header" role="search">
                    <label for="o-tim-kiem-header" class="an-man-hinh">Tìm kiếm học phần</label>
                    <input
                        id="o-tim-kiem-header"
                        type="search"
                        name="q"
                        value="{{ $tuKhoaHeader }}"
                        placeholder="Tìm kiếm học phần..."
                        class="o-tim-kiem-header"
                    >
                    <button type="submit" class="nut-gui-tim-kiem" aria-label="Tìm kiếm" title="Tìm kiếm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </button>
                </form>
            </div>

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
        </div>
    </div>
</header>
