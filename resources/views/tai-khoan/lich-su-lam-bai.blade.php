@extends('layouts.app')

@section('title', 'Lịch sử làm bài')

@section('content')
<div class="khung-chinh khoi-tai-khoan">
    <div class="dau-muc-tai-khoan">
        <h1>Lịch sử làm bài</h1>
    </div>

    <div class="tom-tat-diem-mon">
        <div class="the-chi-so-diem">
            <span>Tổng lượt làm bài</span>
            <strong>{{ $dsBaiLam->count() }} lần</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Số bài đã chấm</span>
            <strong>{{ $soBaiDaCham }} bài</strong>
        </div>
        <div class="the-chi-so-diem">
            <span>Điểm cao nhất</span>
            <strong>{{ $diemCaoNhat !== null ? number_format((float) $diemCaoNhat, 2) : '-' }}</strong>
        </div>
    </div>

    @if ($dsBaiLam->isEmpty())
        <div class="hop-trong">
            Bạn chưa thực hiện bài kiểm tra nào. Hãy chọn một học phần tại <a href="{{ route('trang-chu') }}">Danh mục học phần</a> để bắt đầu.
        </div>
    @else
        <div class="khung-bang-responsive">
            <table class="bang-du-lieu">
                <thead>
                    <tr>
                        <th>Bài kiểm tra</th>
                        <th>Học phần</th>
                        <th>Lần</th>
                        <th>Trạng thái</th>
                        <th>Bắt đầu</th>
                        <th>Nộp lúc</th>
                        <th>Số câu đúng</th>
                        <th>Điểm</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dsBaiLam as $bl)
                        @php
                            $tenTrangThai = match ($bl->trang_thai) {
                                'dang_lam' => 'Đang làm',
                                'het_gio' => 'Hết giờ',
                                default => 'Đã nộp',
                            };
                        @endphp
                        <tr>
                            <td><strong>{{ $bl->baiKiemTra?->tieu_de ?? 'Bài kiểm tra' }}</strong></td>
                            <td>{{ $bl->baiKiemTra?->lop?->hocPhan?->ten ?? '-' }}</td>
                            <td>Lần {{ $bl->lan_thu }}</td>
                            <td>
                                <span class="nhan-attempt nhan-attempt--{{ $bl->trang_thai }}">
                                    {{ $tenTrangThai }}
                                </span>
                            </td>
                            <td>{{ $bl->bat_dau->format('d/m/Y, h:i:s A') }}</td>
                            <td>{{ $bl->nop_luc ? $bl->nop_luc->format('d/m/Y, h:i:s A') : '-' }}</td>
                            <td>{{ $bl->trang_thai === 'dang_lam' ? '-' : $bl->so_cau_dung . ' / ' . $bl->tong_so_cau }}</td>
                            <td><strong>{{ $bl->diem !== null ? number_format((float) $bl->diem, 2) : '-' }}</strong></td>
                            <td>
                                @if ($bl->trang_thai === 'dang_lam')
                                    <a href="{{ route('bai-kiem-tra.lam-bai', $bl->id) }}" class="nut-phu-nho">Tiếp tục</a>
                                @else
                                    <a href="{{ route('bai-kiem-tra.ket-qua', $bl->id) }}" class="nut-phu-nho">Xem kết quả</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
