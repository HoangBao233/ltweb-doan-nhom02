@extends('layouts.app')

@section('title', 'Quản lý bài kiểm tra')

@section('content')
<div class="khung-chinh khoi-tai-khoan">
    <div class="dau-muc-thong-ke">
        <h1>Quản lý bài kiểm tra</h1>
        <div class="cum-nut-hanh-dong">
            <a href="{{ route('giang-vien.bai-kiem-tra.create') }}" class="nut-chinh-cam">+ Tạo bài kiểm tra</a>
            <a href="{{ route('giang-vien.cau-hoi.index') }}" class="nut-phu-ql">Ngân hàng câu hỏi</a>
            <a href="{{ route('giang-vien.tai-lieu.index') }}" class="nut-phu-ql">Tài liệu môn học</a>
            <a href="{{ route('tai-khoan.thong-ke') }}" class="nut-phu-ql">Thống kê &amp; Phổ điểm</a>
        </div>
    </div>

    @if (session('thong_bao'))
        <div role="status" class="thong-bao-thanh-cong">{{ session('thong_bao') }}</div>
    @endif

    @if ($dsBaiKiemTra->isEmpty())
        <div class="hop-trong">Hiện chưa có bài kiểm tra nào thuộc quyền phụ trách của bạn.</div>
    @else
        <div class="khung-bang-responsive">
            <table class="bang-du-lieu">
                <thead>
                    <tr>
                        <th>Tiêu đề bài kiểm tra</th>
                        <th>Học phần / Lớp</th>
                        <th class="cot-giua">Số câu</th>
                        <th class="cot-giua">Thời lượng</th>
                        <th>Thời gian mở – đóng</th>
                        <th class="cot-giua">Lượt làm</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dsBaiKiemTra as $bkt)
                        <tr>
                            <td><strong>{{ $bkt->tieu_de }}</strong></td>
                            <td>
                                {{ $bkt->lop?->hocPhan?->ten ?? '-' }}
                                @if ($bkt->lop)
                                    ({{ $bkt->lop->ma_lop }})
                                @endif
                            </td>
                            <td class="cot-giua">{{ $bkt->tongSoCauTheoMaTran() }} câu</td>
                            <td class="cot-giua">{{ $bkt->thoi_gian_phut }} phút</td>
                            <td>{{ $bkt->mo_luc->format('d/m/Y, h:i A') }} – {{ $bkt->dong_luc->format('d/m/Y, h:i A') }}</td>
                            <td class="cot-giua">{{ $bkt->bai_lams_count }}</td>
                            <td>
                                <div class="cum-nut-bang">
                                    <a href="{{ route('giang-vien.bai-kiem-tra.edit', $bkt->id) }}" class="nut-phu-nho">Sửa / Ma trận</a>
                                    <a href="{{ route('tai-khoan.thong-ke.bai-kiem-tra', $bkt->id) }}" class="nut-chinh-cam nut-nho">Phân tích &amp; CSV</a>
                                    @if ($bkt->dangMo())
                                        <a href="{{ route('bai-kiem-tra.hien-thi', $bkt->id) }}" class="nut-phu-nho">Vào phòng thi</a>
                                    @else
                                        <span class="nhan-phan-loai">{{ $bkt->chuaMo() ? 'Chưa mở' : 'Đã đóng' }}</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
