@extends('layouts.app')

@section('title', 'Phân tích đề & Bảng điểm: ' . $baiKiemTra->tieu_de)

@section('content')
@php
    $nhanMucDo = [
        'nhan_biet' => 'Nhận biết',
        'thong_hieu' => 'Thông hiểu',
        'van_dung' => 'Vận dụng',
    ];
@endphp

<div class="khung-chinh khoi-tai-khoan trang-tinh--hieu-ung">
    <div class="dau-muc-thong-ke" data-xuat-hien="len">
        <div>
            <span class="nhan-chuyen-muc-nho">{{ $hocPhan->ten }} · Lớp {{ $baiKiemTra->lop->ma_lop }}</span>
            <h1>{{ $baiKiemTra->tieu_de }}</h1>
            <p class="mo-ta-dau-muc">
                Thống kê bảng điểm lớp, tỷ lệ trả lời đúng từng câu hỏi (<code>GROUP BY</code>), phát hiện phương án nhiễu và chỉ số phân biệt khảo thí.
            </p>
        </div>
        <div class="cum-nut-dau-muc">
            <a href="{{ route('tai-khoan.thong-ke') }}" class="nut-phu-nho">&larr; Tổng quan thống kê</a>
            <a href="{{ route('tai-khoan.thong-ke.xuat-csv', $baiKiemTra->id) }}" class="nut-chinh-cam">
                Tải bảng điểm CSV (Excel)
            </a>
        </div>
    </div>

    {{-- Chỉ số của bài kiểm tra --}}
    <div class="luoi-chi-so-thong-ke" data-xuat-hien="len">
        <div class="the-chi-so-tk the-chi-so-tk--xanh">
            <span class="the-chi-so-tk__nhan">Sinh viên dự thi / Sĩ số</span>
            <strong class="the-chi-so-tk__so">{{ $chiSoBai['so_sv_da_thi'] }} / {{ $chiSoBai['si_so_lop'] }}</strong>
            <small class="the-chi-so-tk__phu">Tổng {{ $chiSoBai['tong_luot_cham'] }} lượt bài đã chấm</small>
        </div>

        <div class="the-chi-so-tk the-chi-so-tk--cam">
            <span class="the-chi-so-tk__nhan">Điểm trung bình</span>
            <strong class="the-chi-so-tk__so">{{ $chiSoBai['diem_trung_binh'] !== null ? number_format($chiSoBai['diem_trung_binh'], 2) : '-' }}</strong>
            <small class="the-chi-so-tk__phu">Điểm cao nhất: {{ $chiSoBai['diem_cao_nhat'] !== null ? number_format($chiSoBai['diem_cao_nhat'], 2) : '-' }}</small>
        </div>

        <div class="the-chi-so-tk the-chi-so-tk--la">
            <span class="the-chi-so-tk__nhan">Tỷ lệ đạt (&ge; 5.0)</span>
            <strong class="the-chi-so-tk__so">{{ $chiSoBai['ty_le_dat'] }}%</strong>
            <small class="the-chi-so-tk__phu">Tính trên tổng lượt đã nộp</small>
        </div>

        <div class="the-chi-so-tk the-chi-so-tk--tim">
            <span class="the-chi-so-tk__nhan">Cấu trúc đề ma trận</span>
            <strong class="the-chi-so-tk__so">{{ $baiKiemTra->tongSoCauTheoMaTran() }} câu</strong>
            <small class="the-chi-so-tk__phu">Thời lượng {{ $baiKiemTra->thoi_gian_phut }} phút</small>
        </div>
    </div>

    {{-- Biểu đồ phổ điểm riêng của bài kiểm tra --}}
    <section class="hop-bieu-do-tk khoi-bieu-do-don" aria-labelledby="tieu-de-pho-diem-bai" data-xuat-hien="len">
        <div class="hop-bieu-do-tk__dau">
            <div>
                <h2 id="tieu-de-pho-diem-bai">Phổ điểm của bài kiểm tra</h2>
                <p>Di chuột lên từng cột để xem số lượng bài làm tương ứng</p>
            </div>
        </div>
        <div class="khung-canvas-bieu-do khung-canvas-bieu-do--thap">
            <canvas
                id="canvas-pho-diem-bai"
                data-bieu-do="cot"
                data-labels='@json($phoDiemBai['labels'])'
                data-values='@json($phoDiemBai['values'])'
                data-unit="bài"
                aria-label="Biểu đồ phổ điểm của bài kiểm tra"
                role="img"
            ></canvas>
        </div>
    </section>

    {{-- PHẦN ĐIỂM KHÓ #3 LTW11: Thống kê từng câu hỏi (tỷ lệ đúng, phương án sai chọn nhiều, độ phân biệt) --}}
    <section class="phan-noi-dung-mon khoi-bang-thong-ke" aria-labelledby="tieu-de-phan-tich-cau" data-xuat-hien="len">
        <div class="dau-bang-thong-ke">
            <div>
                <h2 id="tieu-de-phan-tich-cau">Phân tích chất lượng từng câu hỏi ({{ count($phanTichCauHoi) }} câu đã xuất hiện)</h2>
                <p class="mo-ta-nho">
                    Sắp xếp ưu tiên các câu có tỷ lệ làm đúng thấp nhất lên đầu để giảng viên nhanh chóng phát hiện phần kiến thức sinh viên hay nhầm lẫn.
                </p>
            </div>
        </div>

        @if ($phanTichCauHoi === [])
            <div class="hop-trong">Chưa có bài làm nào được nộp để thống kê câu hỏi.</div>
        @else
            <div class="danh-sach-phan-tich-cau">
                @foreach ($phanTichCauHoi as $idx => $muc)
                    @php
                        $ch = $muc['cau_hoi'];
                        $tyLe = (float) $muc['ty_le_dung'];
                        $saiPhoBien = $muc['phuong_an_sai_pho_bien'];
                        $danhGia = $muc['danh_gia'];
                        $lopThanh = $tyLe >= 70 ? 'tot' : ($tyLe >= 40 ? 'trung-binh' : 'thap');
                    @endphp
                    <article class="the-phan-tich-cau">
                        <div class="the-phan-tich-cau__dau">
                            <div class="the-phan-tich-cau__nhan-trai">
                                <span class="so-thu-tu-cau">Hạng khó #{{ $idx + 1 }}</span>
                                <span class="nhan-muc-do nhan-muc-do--{{ $ch->muc_do }}">
                                    {{ $nhanMucDo[$ch->muc_do] ?? $ch->muc_do }}
                                </span>
                                @if ($ch->chuong)
                                    <span class="nhan-chuong-nho">{{ $ch->chuong->tenHienThi() }}</span>
                                @endif
                            </div>

                            <div class="the-phan-tich-cau__nhan-phai">
                                <span class="nhan-chat-luong nhan-chat-luong--{{ $danhGia['kieu'] }}">
                                    {{ $danhGia['nhan'] }}
                                </span>
                                @if ($muc['do_phan_biet'] !== null)
                                    <span class="chi-so-d" title="Độ phân biệt khảo thí giữa nhóm điểm cao và nhóm điểm thấp (-1 đến +1)">
                                        Độ phân biệt D = {{ number_format($muc['do_phan_biet'], 2) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <p class="the-phan-tich-cau__noi-dung">{{ $ch->noi_dung }}</p>

                        <div class="khung-ty-le-dung">
                            <div class="khung-ty-le-dung__chu">
                                <span>Tỷ lệ trả lời đúng: <strong>{{ $tyLe }}%</strong> ({{ $muc['so_luot_dung'] }}/{{ $muc['tong_luot'] }} lượt)</span>
                                <span>{{ $ch->loai === 'nhieu_dap_an' ? 'Câu nhiều đáp án' : 'Câu 1 đáp án' }}</span>
                            </div>
                            {{-- Thanh tiến độ SVG thuần (0 inline style, tuân thủ tuyệt đối CSP) --}}
                            <svg class="thanh-ty-le-svg" viewBox="0 0 100 6" preserveAspectRatio="none" aria-hidden="true">
                                <rect x="0" y="0" width="100" height="6" rx="3" class="thanh-ty-le-svg__nen"></rect>
                                @if ($tyLe > 0)
                                    <rect x="0" y="0" width="{{ max(2, min(100, $tyLe)) }}" height="6" rx="3" class="thanh-ty-le-svg__gia-tri--{{ $lopThanh }}"></rect>
                                @endif
                            </svg>
                        </div>

                        @if ($saiPhoBien)
                            <div class="hop-phuong-an-nhieu">
                                <strong>Phương án sai bị chọn nhiều nhất ({{ $saiPhoBien['so_luot'] }} lượt · {{ $saiPhoBien['ty_le'] }}%):</strong>
                                <span>“{{ $saiPhoBien['noi_dung'] }}”</span>
                            </div>
                        @else
                            <div class="hop-phuong-an-nhieu hop-phuong-an-nhieu--sach">
                                Chưa ghi nhận sinh viên nào chọn phương án sai ở câu hỏi này.
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Bảng điểm lớp & Xuất CSV --}}
    <section class="phan-noi-dung-mon khoi-bang-thong-ke" aria-labelledby="tieu-de-bang-diem-lop" data-xuat-hien="len">
        <div class="dau-bang-thong-ke">
            <div>
                <h2 id="tieu-de-bang-diem-lop">Bảng điểm tổng hợp của lớp ({{ count($bangDiemSinhVien) }} sinh viên)</h2>
                <p class="mo-ta-nho">Bao gồm cả sinh viên đã nộp bài và sinh viên trong danh sách lớp chưa dự thi.</p>
            </div>
            <a href="{{ route('tai-khoan.thong-ke.xuat-csv', $baiKiemTra->id) }}" class="nut-phu-nho">
                Xuất tệp CSV
            </a>
        </div>

        <div class="khung-bang-responsive">
            <table class="bang-du-lieu">
                <thead>
                    <tr>
                        <th>Hạng</th>
                        <th>Mã SV</th>
                        <th>Họ và tên</th>
                        <th>Số lượt</th>
                        <th>Điểm cao nhất</th>
                        <th>Điểm lần cuối</th>
                        <th>Rời tab</th>
                        <th>Xếp loại</th>
                        <th>Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bangDiemSinhVien as $idx => $dong)
                        @php
                            $sv = $dong['sinh_vien'];
                            $totNhat = $dong['bai_tot_nhat'];
                        @endphp
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td><code>{{ $sv->ma_so ?: '-' }}</code></td>
                            <td>
                                <strong>{{ $sv->ho_ten }}</strong>
                                <div class="chu-phu-bang">{{ $sv->email }}</div>
                            </td>
                            <td>{{ $dong['so_luot'] }} / {{ $baiKiemTra->so_lan_toi_da }}</td>
                            <td>
                                @if ($dong['diem_cao_nhat'] !== null)
                                    <span class="diem-noi-bat">{{ number_format($dong['diem_cao_nhat'], 2) }}</span>
                                    @if ($totNhat)
                                        <span class="chu-phu-bang">({{ $totNhat->so_cau_dung }}/{{ $totNhat->tong_so_cau }} câu)</span>
                                    @endif
                                @else
                                    <span class="chu-phu-bang">Chưa thi</span>
                                @endif
                            </td>
                            <td>
                                {{ $dong['diem_lan_cuoi'] !== null ? number_format($dong['diem_lan_cuoi'], 2) : '-' }}
                            </td>
                            <td>
                                @if ($dong['tong_roi_tab'] >= 2)
                                    <span class="nhan-canh-bao-tab">{{ $dong['tong_roi_tab'] }} lần</span>
                                @else
                                    {{ $dong['tong_roi_tab'] }}
                                @endif
                            </td>
                            <td>
                                <span class="nhan-xep-loai nhan-xep-loai--{{ $dong['diem_cao_nhat'] === null ? 'chua-thi' : ($dong['diem_cao_nhat'] >= 5 ? 'dat' : 'chua-dat') }}">
                                    {{ $dong['xep_loai'] }}
                                </span>
                            </td>
                            <td>
                                @if ($totNhat)
                                    <a href="{{ route('bai-kiem-tra.ket-qua', $totNhat->id) }}" class="nut-phu-nho">Xem bài</a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@include('partials.katex-assets')
@push('scripts')
    <script src="{{ asset('js/thong-ke.js') }}?v={{ filemtime(public_path('js/thong-ke.js')) }}" defer></script>
@endpush
