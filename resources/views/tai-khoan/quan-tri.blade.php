@extends('layouts.app')

@section('title', 'Quản trị hệ thống')

@section('content')
<div class="khung-chinh khoi-tai-khoan">
    <div class="dau-muc-tai-khoan">
        <h1>Quản trị hệ thống</h1>
    </div>

    <div class="luoi-thong-ke-nho">
        <div class="the-chi-so-diem">
            <span>Tài khoản</span>
            <strong>{{ $thongKe['nguoi_dung'] }}</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Học phần</span>
            <strong>{{ $thongKe['hoc_phan'] }}</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Câu hỏi</span>
            <strong>{{ $thongKe['cau_hoi'] }}</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Bài kiểm tra</span>
            <strong>{{ $thongKe['bai_kiem_tra'] }}</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Lượt làm bài</span>
            <strong>{{ $thongKe['bai_lam'] }}</strong>
        </div>
    </div>

    <section class="phan-noi-dung-mon" aria-labelledby="tieu-de-ds-tai-khoan">
        <h2 id="tieu-de-ds-tai-khoan">Danh sách tài khoản</h2>
        <div class="khung-bang-responsive">
            <table class="bang-du-lieu">
                <thead>
                    <tr>
                        <th>Họ và tên</th>
                        <th>Mã số</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dsNguoiDung as $tk)
                        <tr>
                            <td><strong>{{ $tk->ho_ten }}</strong></td>
                            <td>{{ $tk->ma_so ?: '-' }}</td>
                            <td>{{ $tk->email }}</td>
                            <td><span class="nhan-vai-tro">{{ $tk->tenVaiTro() }}</span></td>
                            <td>
                                <span class="nhan-attempt {{ $tk->hoat_dong ? 'nhan-attempt--da_nop' : 'nhan-attempt--het_gio' }}">
                                    {{ $tk->hoat_dong ? 'Hoạt động' : 'Tạm khóa' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
