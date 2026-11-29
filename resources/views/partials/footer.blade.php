<footer class="chan-trang">
    <div class="khung-chinh chan-trang__noi-dung">
        <div>
            <strong>IT-EDU — Nền tảng Thi trắc nghiệm trực tuyến cho lớp học (LTW11)</strong>
            <p class="chan-trang__phu">Khoa Toán – Tin, Trường Đại học Sư phạm – Đại học Đà Nẵng • Nhóm 02</p>
        </div>
        <div class="chan-trang__lien-ket">
            <a href="{{ route('trang-chu') }}">Trang chủ</a>
            @auth
                <span>Xin chào, {{ auth()->user()->ho_ten }} ({{ auth()->user()->tenVaiTro() }})</span>
            @else
                <a href="{{ route('dang-nhap') }}">Đăng nhập hệ thống</a>
            @endauth
        </div>
    </div>
</footer>
