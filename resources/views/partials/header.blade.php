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
                                @if (auth()->user()->urlAnhDaiDien())
                                    <img src="{{ auth()->user()->urlAnhDaiDien() }}" alt="" class="avatar-tron-moi__anh">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                @endif
                            </span>
                            <span class="ten-user-moi">{{ auth()->user()->ho_ten }}</span>
                            <svg class="chevron-nho" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </button>

                        <div class="hop-tha-user" role="menu">
                            <div class="hop-tha-user__thong-tin">
                                <strong>{{ auth()->user()->ho_ten }}</strong>
                                <span>{{ '@' . auth()->user()->ten_tai_khoan }}</span>
                                <span class="nhan-vai-tro">{{ auth()->user()->tenVaiTro() }}</span>
                            </div>

                            <a href="{{ route('tai-khoan.ho-so') }}" class="hop-tha-user__muc" role="menuitem">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <span>Hồ sơ</span>
                            </a>

                            @if (auth()->user()->laQuanTri())
                                <a href="{{ route('tai-khoan.quan-tri') }}" class="hop-tha-user__muc" role="menuitem">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
                                    <span>Quản trị hệ thống</span>
                                </a>
                            @endif

                            @if (auth()->user()->laQuanTri() || auth()->user()->laGiangVien())
                                <a href="{{ route('tai-khoan.quan-ly-bai-kiem-tra') }}" class="hop-tha-user__muc" role="menuitem">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                    <span>Quản lý bài kiểm tra</span>
                                </a>
                                <a href="{{ route('giang-vien.cau-hoi.index') }}" class="hop-tha-user__muc" role="menuitem">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>
                                    <span>Ngân hàng câu hỏi</span>
                                </a>
                                <a href="{{ route('giang-vien.tai-lieu.index') }}" class="hop-tha-user__muc" role="menuitem">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                                    <span>Quản lý tài liệu</span>
                                </a>
                                <a href="{{ route('tai-khoan.thong-ke') }}" class="hop-tha-user__muc" role="menuitem">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                                    <span>Thống kê &amp; Phổ điểm</span>
                                </a>
                            @else
                                <a href="{{ route('tai-khoan.lich-su-lam-bai') }}" class="hop-tha-user__muc" role="menuitem">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/></svg>
                                    <span>Lịch sử làm bài</span>
                                </a>
                            @endif

                            <a href="{{ route('tai-khoan.cai-dat') }}" class="hop-tha-user__muc" role="menuitem">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                                <span>Cài đặt</span>
                            </a>

                            <form method="post" action="{{ route('dang-xuat') }}" class="form-dang-xuat-header">
                                @csrf
                                <button type="submit" class="hop-tha-user__muc hop-tha-user__muc--xuat" role="menuitem">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    <span>Đăng xuất</span>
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
