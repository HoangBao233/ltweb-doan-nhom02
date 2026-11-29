<header class="header-it-edu">
    <div class="thanh-tren">
        <div class="khung-chinh thanh-tren__noi-dung">
            <div class="thanh-tren__trai">
                <span>IT-EDU — Thi trắc nghiệm trực tuyến (LTW11)</span>
            </div>
            <div class="thanh-tren__phai">
                @auth
                    <span>{{ auth()->user()->ho_ten }}</span>
                    <form method="post" action="{{ route('dang-xuat') }}" class="form-dang-xuat-inline">
                        @csrf
                        <button type="submit" class="nut-dang-xuat-text">Đăng xuất</button>
                    </form>
                @else
                    <span>Bạn chưa đăng nhập. (<a href="{{ route('dang-nhap') }}">Đăng nhập</a>)</span>
                @endauth
            </div>
        </div>
    </div>
</header>
