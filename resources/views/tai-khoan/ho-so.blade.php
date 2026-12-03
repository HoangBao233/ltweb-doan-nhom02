@extends('layouts.app')

@section('title', 'Hồ sơ')

@section('content')
<div class="khung-chinh khoi-tai-khoan">
    <section class="the-ho-so" aria-labelledby="tieu-de-ho-so">
        <div class="the-ho-so__dau">
            <div class="avatar-ho-so" aria-hidden="true">
                @if ($user->urlAnhDaiDien())
                    <img src="{{ $user->urlAnhDaiDien() }}" alt="{{ $user->ho_ten }}" class="avatar-ho-so__anh">
                @else
                    {{ mb_strtoupper(mb_substr($user->ho_ten, 0, 1, 'UTF-8'), 'UTF-8') }}
                @endif
            </div>
            <div class="the-ho-so__tom-tat">
                <h1 id="tieu-de-ho-so">{{ $user->ho_ten }}</h1>
                <p>{{ $user->email_khoi_phuc ?: $user->email }}</p>
                <div class="cum-nhan-ho-so">
                    <span class="nhan-vai-tro">{{ $user->tenVaiTro() }}</span>
                    <span class="nhan-attempt {{ $user->hoat_dong ? 'nhan-attempt--da_nop' : 'nhan-attempt--het_gio' }}">
                        {{ $user->hoat_dong ? 'Đang hoạt động' : 'Tạm khóa' }}
                    </span>
                </div>
            </div>
            <div class="the-ho-so__hanh-dong">
                <a href="{{ route('tai-khoan.cai-dat', ['muc' => 'ho-so']) }}" class="nut-chinh-cam">Sửa hồ sơ</a>
            </div>
        </div>

        <div class="luoi-thong-tin-ho-so">
            <div class="o-thong-tin-ho-so">
                <span>Họ</span>
                <strong>{{ $user->hoMacDinh() ?: '—' }}</strong>
            </div>
            <div class="o-thong-tin-ho-so">
                <span>Tên đệm và tên</span>
                <strong>{{ $user->tenDemVaTenMacDinh() ?: '—' }}</strong>
            </div>
            <div class="o-thong-tin-ho-so">
                <span>Tài khoản / Mã số</span>
                <strong>{{ $user->ma_so ?: $user->email }}</strong>
            </div>
            <div class="o-thong-tin-ho-so">
                <span>Địa chỉ thư điện tử</span>
                <strong>{{ $user->email_khoi_phuc ?: 'Chưa cập nhật' }}</strong>
            </div>
            <div class="o-thong-tin-ho-so">
                <span>Tỉnh / Thành phố</span>
                <strong>{{ $user->tinh_thanh ?: '—' }}</strong>
            </div>
            <div class="o-thong-tin-ho-so">
                <span>Quốc gia</span>
                <strong>{{ $tenQuocGia }}</strong>
            </div>
            <div class="o-thong-tin-ho-so">
                <span>Số điện thoại</span>
                <strong>{{ $user->so_dien_thoai ?: '—' }}</strong>
            </div>
            <div class="o-thong-tin-ho-so">
                <span>Đơn vị / Khoa</span>
                <strong>{{ $user->don_vi ?: '—' }}</strong>
            </div>
        </div>

        @if ($user->mo_ta || $user->lien_ket_ca_nhan)
            <div class="mo-ta-ho-so">
                @if ($user->mo_ta)
                    <div class="mo-ta-ho-so__doan">
                        <span>Mô tả</span>
                        <p>{{ $user->mo_ta }}</p>
                    </div>
                @endif
                @if ($user->lien_ket_ca_nhan)
                    <div class="mo-ta-ho-so__lien-ket">
                        <span>Liên kết cá nhân:</span>
                        <a href="{{ $user->lien_ket_ca_nhan }}" target="_blank" rel="noopener noreferrer">{{ $user->lien_ket_ca_nhan }}</a>
                    </div>
                @endif
            </div>
        @endif
    </section>

    @if ($user->laQuanTri() && isset($thongKeHeThong))
        <section class="phan-noi-dung-mon" aria-labelledby="tieu-de-tong-quan-qt">
            <h2 id="tieu-de-tong-quan-qt">Tổng quan hệ thống</h2>
            <div class="luoi-thong-ke-nho">
                <div class="the-chi-so-diem">
                    <span>Người dùng</span>
                    <strong>{{ $thongKeHeThong['nguoi_dung'] }}</strong>
                </div>
                <div class="the-chi-so-diem">
                    <span>Học phần</span>
                    <strong>{{ $thongKeHeThong['hoc_phan'] }}</strong>
                </div>
                <div class="the-chi-so-diem">
                    <span>Câu hỏi</span>
                    <strong>{{ $thongKeHeThong['cau_hoi'] }}</strong>
                </div>
                <div class="the-chi-so-diem">
                    <span>Bài kiểm tra</span>
                    <strong>{{ $thongKeHeThong['bai_kiem_tra'] }}</strong>
                </div>
                <div class="the-chi-so-diem">
                    <span>Lượt làm bài</span>
                    <strong>{{ $thongKeHeThong['bai_lam'] }}</strong>
                </div>
            </div>
        </section>
    @elseif ($user->laGiangVien() && isset($dsLopGiangDay))
        <section class="phan-noi-dung-mon" aria-labelledby="tieu-de-lop-gd">
            <h2 id="tieu-de-lop-gd">Lớp học phần phụ trách ({{ $dsLopGiangDay->count() }}) · {{ $soCauHoiDaTao ?? 0 }} câu hỏi đã soạn</h2>
            @if ($dsLopGiangDay->isEmpty())
                <div class="hop-trong">Bạn chưa được phân công lớp học phần nào.</div>
            @else
                <div class="khung-bang-responsive">
                    <table class="bang-du-lieu">
                        <thead>
                            <tr>
                                <th>Tên lớp</th>
                                <th>Mã lớp</th>
                                <th>Học phần</th>
                                <th>Học kỳ</th>
                                <th>Sinh viên</th>
                                <th>Bài kiểm tra</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dsLopGiangDay as $lop)
                                <tr>
                                    <td><strong>{{ $lop->ten_lop }}</strong></td>
                                    <td>{{ $lop->ma_lop }}</td>
                                    <td>{{ $lop->hocPhan?->ten ?? '—' }}</td>
                                    <td>{{ $lop->hoc_ky }} ({{ $lop->nam_hoc }})</td>
                                    <td>{{ $lop->sinh_viens_count }}</td>
                                    <td>{{ $lop->bai_kiem_tras_count }}</td>
                                    <td>
                                        @if ($lop->hocPhan)
                                            <a href="{{ route('hoc-phan.chi-tiet', ['slug' => $lop->hocPhan->slug, 'muc' => 'diem-so']) }}" class="nut-phu-nho">Xem điểm</a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @elseif (isset($dsLopThamGia))
        <section class="phan-noi-dung-mon" aria-labelledby="tieu-de-lop-sv">
            <h2 id="tieu-de-lop-sv">Lớp học phần đang tham gia</h2>
            <div class="tom-tat-diem-mon">
                <div class="the-chi-so-diem">
                    <span>Lớp đã ghi danh</span>
                    <strong>{{ $dsLopThamGia->count() }} lớp</strong>
                </div>
                <div class="the-chi-so-diem">
                    <span>Tổng số lượt thi</span>
                    <strong>{{ $tongLuotThi ?? 0 }} lần</strong>
                </div>
                <div class="the-chi-so-diem">
                    <span>Điểm cao nhất</span>
                    <strong>{{ isset($diemCaoNhat) && $diemCaoNhat !== null ? number_format((float) $diemCaoNhat, 2) : '—' }}</strong>
                </div>
            </div>

            @if ($dsLopThamGia->isEmpty())
                <div class="hop-trong">Bạn chưa ghi danh vào lớp học phần nào.</div>
            @else
                <div class="khung-bang-responsive">
                    <table class="bang-du-lieu">
                        <thead>
                            <tr>
                                <th>Tên lớp</th>
                                <th>Mã lớp</th>
                                <th>Học phần</th>
                                <th>Giảng viên</th>
                                <th>Bài kiểm tra</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dsLopThamGia as $lop)
                                <tr>
                                    <td><strong>{{ $lop->ten_lop }}</strong></td>
                                    <td>{{ $lop->ma_lop }}</td>
                                    <td>{{ $lop->hocPhan?->ten ?? '—' }}</td>
                                    <td>{{ $lop->giangVien?->ho_ten ?? '—' }}</td>
                                    <td>{{ $lop->bai_kiem_tras_count }}</td>
                                    <td>
                                        @if ($lop->hocPhan)
                                            <a href="{{ route('hoc-phan.chi-tiet', $lop->hocPhan->slug) }}" class="nut-phu-nho">Vào học phần</a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif
</div>
@endsection
