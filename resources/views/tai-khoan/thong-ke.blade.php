@extends('layouts.app')

@section('title', 'Thống kê & Phổ điểm')

@section('content')
<div class="khung-chinh khoi-tai-khoan trang-tinh--hieu-ung">
    <div class="dau-muc-thong-ke" data-xuat-hien="len">
        <div>
            <span class="nhan-chuyen-muc-nho">Phân tích khảo thí · LTW11</span>
            <h1>Thống kê &amp; Phổ điểm lớp học</h1>
            <p class="mo-ta-dau-muc">
                Tổng hợp kết quả làm bài, phân bố điểm số và xu hướng dự thi theo khoảng ngày (truy vấn trực tiếp bằng <code>GROUP BY</code>).
            </p>
        </div>
        <div class="cum-nut-dau-muc">
            <a href="{{ route('tai-khoan.quan-ly-bai-kiem-tra') }}" class="nut-phu-nho">Danh sách bài kiểm tra</a>
        </div>
    </div>

    {{-- Bộ lọc khoảng ngày (Mục 3 dòng 9) --}}
    <form method="get" action="{{ route('tai-khoan.thong-ke') }}" class="bo-loc-thong-ke" data-xuat-hien="len">
        <div class="bo-loc-thong-ke__truong">
            <label for="tu_ngay">Từ ngày</label>
            <input type="date" id="tu_ngay" name="tu_ngay" value="{{ $tuNgay }}">
        </div>
        <div class="bo-loc-thong-ke__truong">
            <label for="den_ngay">Đến ngày</label>
            <input type="date" id="den_ngay" name="den_ngay" value="{{ $denNgay }}">
        </div>
        <div class="bo-loc-thong-ke__nut">
            <button type="submit" class="nut-chinh-cam">Lọc dữ liệu</button>
            <a href="{{ route('tai-khoan.thong-ke', ['tu_ngay' => now()->subDays(6)->toDateString(), 'den_ngay' => now()->toDateString()]) }}" class="nut-phu-nho">7 ngày</a>
            <a href="{{ route('tai-khoan.thong-ke', ['tu_ngay' => now()->subDays(29)->toDateString(), 'den_ngay' => now()->toDateString()]) }}" class="nut-phu-nho">30 ngày</a>
        </div>
    </form>

    {{-- 4 Chỉ số tổng quan --}}
    <div class="luoi-chi-so-thong-ke" data-xuat-hien="len">
        <div class="the-chi-so-tk the-chi-so-tk--xanh">
            <span class="the-chi-so-tk__nhan">Tổng lượt bài đã chấm</span>
            <strong class="the-chi-so-tk__so">{{ $chiSo['tong_luot_cham'] }}</strong>
            <small class="the-chi-so-tk__phu">Từ {{ \Illuminate\Support\Carbon::parse($tuNgay)->format('d/m/Y') }} đến {{ \Illuminate\Support\Carbon::parse($denNgay)->format('d/m/Y') }}</small>
        </div>

        <div class="the-chi-so-tk the-chi-so-tk--cam">
            <span class="the-chi-so-tk__nhan">Điểm trung bình hệ 10</span>
            <strong class="the-chi-so-tk__so">{{ $chiSo['diem_trung_binh'] !== null ? number_format($chiSo['diem_trung_binh'], 2) : '—' }}</strong>
            <small class="the-chi-so-tk__phu">Tính trên toàn bộ bài đã nộp</small>
        </div>

        <div class="the-chi-so-tk the-chi-so-tk--la">
            <span class="the-chi-so-tk__nhan">Tỷ lệ đạt (&ge; 5.0 điểm)</span>
            <strong class="the-chi-so-tk__so">{{ $chiSo['ty_le_dat'] }}%</strong>
            <small class="the-chi-so-tk__phu">{{ $chiSo['so_luot_dat'] }} / {{ $chiSo['tong_luot_cham'] }} lượt đạt yêu cầu</small>
        </div>

        <div class="the-chi-so-tk the-chi-so-tk--canh-bao">
            <span class="the-chi-so-tk__nhan">Bài cảnh báo rời tab (&ge; 2 lần)</span>
            <strong class="the-chi-so-tk__so">{{ $chiSo['canh_bao_roi_tab'] }}</strong>
            <small class="the-chi-so-tk__phu">Hỗ trợ giám sát trung thực</small>
        </div>
    </div>

    {{-- Cụm 2 Biểu đồ trực quan --}}
    <div class="luoi-bieu-do-tk" data-xuat-hien="len">
        <section class="hop-bieu-do-tk" aria-labelledby="tieu-de-pho-diem">
            <div class="hop-bieu-do-tk__dau">
                <div>
                    <h2 id="tieu-de-pho-diem">Biểu đồ phân bố phổ điểm</h2>
                    <p>Phân nhóm kết quả theo 5 ngưỡng đánh giá học lực</p>
                </div>
            </div>
            <div class="khung-canvas-bieu-do">
                <canvas
                    id="canvas-pho-diem"
                    data-bieu-do="cot"
                    data-labels='@json($bieuDoPhoDiem['labels'])'
                    data-values='@json($bieuDoPhoDiem['values'])'
                    data-unit="lượt"
                    aria-label="Biểu đồ cột phân bố phổ điểm"
                    role="img"
                ></canvas>
            </div>
        </section>

        <section class="hop-bieu-do-tk" aria-labelledby="tieu-de-xu-huong">
            <div class="hop-bieu-do-tk__dau">
                <div>
                    <h2 id="tieu-de-xu-huong">Lượt nộp bài &amp; Điểm TB theo ngày</h2>
                    <p>Cột xanh: số lượt nộp · Đường cam: điểm trung bình ngày</p>
                </div>
            </div>
            <div class="khung-canvas-bieu-do">
                <canvas
                    id="canvas-theo-ngay"
                    data-bieu-do="ket-hop"
                    data-labels='@json($bieuDoTheoNgay['labels'])'
                    data-counts='@json($bieuDoTheoNgay['counts'])'
                    data-averages='@json($bieuDoTheoNgay['averages'])'
                    aria-label="Biểu đồ lượt nộp bài và điểm trung bình theo ngày"
                    role="img"
                ></canvas>
            </div>
        </section>
    </div>

    {{-- Danh sách bài kiểm tra để đi vào Phân tích câu hỏi & Xuất CSV --}}
    <section class="phan-noi-dung-mon khoi-bang-thong-ke" aria-labelledby="tieu-de-ds-bai-tk" data-xuat-hien="len">
        <div class="dau-bang-thong-ke">
            <div>
                <h2 id="tieu-de-ds-bai-tk">Thống kê theo từng bài kiểm tra</h2>
                <p class="mo-ta-nho">Chọn một bài kiểm tra để xem phân tích tỷ lệ đúng từng câu, phương án nhiễu và tải bảng điểm CSV.</p>
            </div>
        </div>

        @if ($dsBaiKiemTra->isEmpty())
            <div class="hop-trong">Hiện chưa có bài kiểm tra nào trong phạm vi quản lý của bạn.</div>
        @else
            <div class="khung-bang-responsive">
                <table class="bang-du-lieu">
                    <thead>
                        <tr>
                            <th>Bài kiểm tra</th>
                            <th>Học phần / Lớp</th>
                            <th>Lượt chấm (trong kỳ)</th>
                            <th>Điểm TB</th>
                            <th>Thấp – Cao nhất</th>
                            <th>Phân tích &amp; Xuất điểm</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dsBaiKiemTra as $bkt)
                            @php
                                $tk = $thongKeTheoBai->get($bkt->id);
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $bkt->tieu_de }}</strong>
                                    <div class="chu-phu-bang">{{ $bkt->thoi_gian_phut }} phút · Tối đa {{ $bkt->so_lan_toi_da }} lượt</div>
                                </td>
                                <td>
                                    {{ $bkt->lop?->hocPhan?->ten ?? '—' }}
                                    @if ($bkt->lop)
                                        <div class="chu-phu-bang">Lớp: {{ $bkt->lop->ma_lop }}</div>
                                    @endif
                                </td>
                                <td><strong>{{ $tk ? (int) $tk->so_luot : 0 }}</strong> lượt</td>
                                <td>
                                    @if ($tk)
                                        <span class="diem-noi-bat">{{ number_format((float) $tk->diem_tb, 2) }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if ($tk)
                                        {{ number_format((float) $tk->diem_thap_nhat, 2) }} – {{ number_format((float) $tk->diem_cao_nhat, 2) }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    <div class="cum-nut-bang">
                                        <a href="{{ route('tai-khoan.thong-ke.bai-kiem-tra', $bkt->id) }}" class="nut-chinh-cam nut-nho">
                                            Phân tích câu hỏi
                                        </a>
                                        <a href="{{ route('tai-khoan.thong-ke.xuat-csv', $bkt->id) }}" class="nut-phu-nho">
                                            Xuất CSV
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/thong-ke.js') }}?v={{ filemtime(public_path('js/thong-ke.js')) }}" defer></script>
@endpush

