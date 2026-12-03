@extends('layouts.app')

@section('title', 'Quản lý bài kiểm tra')

@section('content')
<div class="khung-chinh khoi-tai-khoan">
    <div class="dau-muc-tai-khoan">
        <h1>Quản lý bài kiểm tra</h1>
    </div>

    @if ($dsBaiKiemTra->isEmpty())
        <div class="hop-trong">Hiện chưa có bài kiểm tra nào thuộc quyền phụ trách của bạn.</div>
    @else
        <div class="khung-bang-responsive">
            <table class="bang-du-lieu">
                <thead>
                    <tr>
                        <th>Tiêu đề bài kiểm tra</th>
                        <th>Học phần / Lớp</th>
                        <th>Số câu</th>
                        <th>Thời lượng</th>
                        <th>Thời gian mở – đóng</th>
                        <th>Lượt làm</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dsBaiKiemTra as $bkt)
                        <tr>
                            <td><strong>{{ $bkt->tieu_de }}</strong></td>
                            <td>
                                {{ $bkt->lop?->hocPhan?->ten ?? '—' }}
                                @if ($bkt->lop)
                                    ({{ $bkt->lop->ma_lop }})
                                @endif
                            </td>
                            <td>{{ $bkt->tongSoCauTheoMaTran() }} câu</td>
                            <td>{{ $bkt->thoi_gian_phut }} phút</td>
                            <td>{{ $bkt->mo_luc->format('d/m/Y, h:i A') }} – {{ $bkt->dong_luc->format('d/m/Y, h:i A') }}</td>
                            <td>{{ $bkt->bai_lams_count }}</td>
                            <td>
                                <a href="{{ route('bai-kiem-tra.hien-thi', $bkt->id) }}" class="nut-phu-nho">Vào phòng thi</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
