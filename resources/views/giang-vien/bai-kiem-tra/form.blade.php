@extends('layouts.app')

@section('title', $cheDo === 'sua' ? 'Cấu hình bài kiểm tra & Ma trận' : 'Tạo bài kiểm tra mới')

@section('content')
@php
    $lopDaChonId = (int) old('lop_id', $lopMacDinhId);
    $moLucValue = old('mo_luc', $baiKiemTra?->mo_luc?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i'));
    $dongLucValue = old('dong_luc', $baiKiemTra?->dong_luc?->format('Y-m-d\TH:i') ?? now()->addDays(7)->format('Y-m-d\TH:i'));
    $xaoCau = old('_co_gui') ? (bool) old('xao_cau') : ($baiKiemTra?->xao_cau ?? true);
    $xaoDapAn = old('_co_gui') ? (bool) old('xao_dap_an') : ($baiKiemTra?->xao_dap_an ?? true);
    $choXemDapAn = old('_co_gui') ? (bool) old('cho_xem_dap_an') : ($baiKiemTra?->cho_xem_dap_an ?? false);

    $cacHocPhanTheoLop = $dsLop
        ->map(fn ($l) => $l->hocPhan)
        ->filter()
        ->unique('id')
        ->values();
@endphp

<div class="khung-chinh khoi-tai-khoan">
    <div class="dau-muc-thong-ke">
        <div>
            <h1>{{ $cheDo === 'sua' ? 'Cấu hình & Ma trận: ' . $baiKiemTra->tieu_de : 'Tạo bài kiểm tra mới theo ma trận' }}</h1>
            <p class="mo-ta-muc-ql">Hệ thống tự động đối chiếu số lượng câu hỏi thực tế theo từng (Chương × Mức độ) trước khi lưu.</p>
        </div>
        <a href="{{ route('tai-khoan.quan-ly-bai-kiem-tra') }}" class="nut-phu-ql">← Danh sách bài kiểm tra</a>
    </div>

    @if ($errors->any())
        <div role="alert" class="thong-bao-loi">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    @if ($dsLop->isEmpty())
        <div class="hop-trong">Bạn chưa được phân công lớp học phần nào để tạo bài kiểm tra.</div>
    @else
        <form
            method="post"
            action="{{ $cheDo === 'sua' ? route('giang-vien.bai-kiem-tra.update', $baiKiemTra->id) : route('giang-vien.bai-kiem-tra.store') }}"
            class="form-bai-kiem-tra"
        >
            @csrf
            @if ($cheDo === 'sua')
                @method('PUT')
            @endif
            <input type="hidden" name="_co_gui" value="1">

            <section class="the-quan-ly" aria-labelledby="tieu-de-thong-tin-bkt">
                <h2 id="tieu-de-thong-tin-bkt">1. Thông tin phòng thi</h2>

                <div class="luoi-form-2-cot">
                    <div class="nhom-truong">
                        <label for="lop_id">Lớp học phần <span class="bat-buoc">*</span></label>
                        <select id="lop_id" name="lop_id" class="o-nhap" data-chon-lop-bkt required>
                            @foreach ($dsLop as $lop)
                                <option
                                    value="{{ $lop->id }}"
                                    data-hoc-phan-id="{{ $lop->hoc_phan_id }}"
                                    @selected($lopDaChonId === $lop->id)
                                >
                                    {{ $lop->hocPhan?->ma_hp }} — {{ $lop->ten_lop }} ({{ $lop->ma_lop }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="nhom-truong">
                        <label for="tieu_de">Tiêu đề bài kiểm tra <span class="bat-buoc">*</span></label>
                        <input
                            id="tieu_de"
                            name="tieu_de"
                            type="text"
                            value="{{ old('tieu_de', $baiKiemTra?->tieu_de) }}"
                            class="o-nhap"
                            required
                            placeholder="Ví dụ: Kiểm tra giữa kỳ — Chương 1 & 2"
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="thoi_gian_phut">Thời lượng làm bài (phút) <span class="bat-buoc">*</span></label>
                        <input
                            id="thoi_gian_phut"
                            name="thoi_gian_phut"
                            type="number"
                            min="1"
                            max="300"
                            value="{{ old('thoi_gian_phut', $baiKiemTra?->thoi_gian_phut ?? 45) }}"
                            class="o-nhap"
                            required
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="so_lan_toi_da">Số lượt làm bài tối đa <span class="bat-buoc">*</span></label>
                        <input
                            id="so_lan_toi_da"
                            name="so_lan_toi_da"
                            type="number"
                            min="1"
                            max="20"
                            value="{{ old('so_lan_toi_da', $baiKiemTra?->so_lan_toi_da ?? 1) }}"
                            class="o-nhap"
                            required
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="mo_luc">Thời gian mở phòng thi <span class="bat-buoc">*</span></label>
                        <input id="mo_luc" name="mo_luc" type="datetime-local" value="{{ $moLucValue }}" class="o-nhap" required>
                    </div>

                    <div class="nhom-truong">
                        <label for="dong_luc">Thời gian đóng phòng thi <span class="bat-buoc">*</span></label>
                        <input id="dong_luc" name="dong_luc" type="datetime-local" value="{{ $dongLucValue }}" class="o-nhap" required>
                    </div>

                    <div class="nhom-truong">
                        <label for="mat_khau_phong">Mật khẩu phòng thi (để trống nếu không yêu cầu)</label>
                        <input
                            id="mat_khau_phong"
                            name="mat_khau_phong"
                            type="text"
                            value="{{ old('mat_khau_phong', $baiKiemTra?->mat_khau_phong) }}"
                            class="o-nhap"
                            placeholder="Ví dụ: UED2026"
                        >
                    </div>

                    <div class="nhom-truong">
                        <label for="mo_ta">Mô tả / Ghi chú cho sinh viên</label>
                        <input
                            id="mo_ta"
                            name="mo_ta"
                            type="text"
                            value="{{ old('mo_ta', $baiKiemTra?->mo_ta) }}"
                            class="o-nhap"
                            placeholder="Không bắt buộc..."
                        >
                    </div>
                </div>

                <div class="cum-tuy-chon-bkt">
                    <label class="o-tich-tuy-chon">
                        <input type="checkbox" name="xao_cau" value="1" @checked($xaoCau)>
                        <span>Xáo thứ tự câu hỏi cho mỗi sinh viên</span>
                    </label>
                    <label class="o-tich-tuy-chon">
                        <input type="checkbox" name="xao_dap_an" value="1" @checked($xaoDapAn)>
                        <span>Xáo thứ tự phương án A/B/C/D</span>
                    </label>
                    <label class="o-tich-tuy-chon">
                        <input type="checkbox" name="cho_xem_dap_an" value="1" @checked($choXemDapAn)>
                        <span>Cho phép sinh viên xem đáp án chi tiết sau khi nộp bài</span>
                    </label>
                </div>
            </section>

            <section class="the-quan-ly" aria-labelledby="tieu-de-ma-tran">
                <div class="the-quan-ly__dau">
                    <div>
                        <h2 id="tieu-de-ma-tran">2. Ma trận phân bổ câu hỏi (Chương × Mức độ)</h2>
                        <p class="chu-thich-nho">
                            Nhập số câu hỏi cần lấy ngẫu nhiên cho mỗi ô. Tổng số câu phải &ge; 1 và không vượt quá số lượng hiện có trong ngân hàng.
                        </p>
                    </div>
                    <div class="tom-tat-ma-tran">
                        <span>Tổng số câu đề thi: <strong data-tong-ma-tran>0</strong> câu</span>
                        <span class="trang-thai-du-cau" data-trang-thai-ma-tran></span>
                    </div>
                </div>

                @foreach ($cacHocPhanTheoLop as $hp)
                    @php
                        $lopDangChon = $dsLop->firstWhere('id', $lopDaChonId);
                        $laHpDangChon = $lopDangChon && $lopDangChon->hoc_phan_id === $hp->id;
                    @endphp
                    <div
                        class="khoi-ma-tran-hp"
                        data-ma-tran-hoc-phan="{{ $hp->id }}"
                        @if (! $laHpDangChon) hidden @endif
                    >
                        @if ($hp->chuongs->isEmpty())
                            <div class="hop-trong">Học phần {{ $hp->ten }} chưa có chương nào.</div>
                        @else
                            <div class="khung-bang-responsive">
                                <table class="bang-du-lieu bang-co-ke bang-ma-tran">
                                    <thead>
                                        <tr>
                                            <th>Chương</th>
                                            @foreach ($nhanMucDo as $maMucDo => $tenMucDo)
                                                <th>{{ $tenMucDo }}</th>
                                            @endforeach
                                            <th>Tổng chương</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($hp->chuongs as $chuong)
                                            <tr>
                                                <td>
                                                    <strong>Chương {{ $chuong->thu_tu }}</strong>
                                                    <div class="chu-thich-nho">{{ $chuong->ten }}</div>
                                                </td>
                                                @foreach (array_keys($nhanMucDo) as $maMucDo)
                                                    @php
                                                        $hienCo = $soCauHienCo[$chuong->id][$maMucDo] ?? 0;
                                                        $giaTriCu = old("ma_tran.{$chuong->id}.{$maMucDo}", $maTranHienTai[$chuong->id][$maMucDo] ?? 0);
                                                    @endphp
                                                    <td class="o-ma-tran">
                                                        <input
                                                            type="number"
                                                            min="0"
                                                            name="ma_tran[{{ $chuong->id }}][{{ $maMucDo }}]"
                                                            value="{{ (int) $giaTriCu }}"
                                                            class="o-nhap o-nhap--so-ngan"
                                                            data-o-ma-tran
                                                            data-chuong-id="{{ $chuong->id }}"
                                                            data-hien-co="{{ $hienCo }}"
                                                            @if (! $laHpDangChon) disabled @endif
                                                        >
                                                        <div class="chi-so-ngan-hang">Ngân hàng: <strong>{{ $hienCo }}</strong></div>
                                                        <div class="canh-bao-thieu-cau" data-canh-bao-o hidden>Không đủ câu!</div>
                                                    </td>
                                                @endforeach
                                                <td class="o-tong-chuong">
                                                    <strong data-tong-chuong="{{ $chuong->id }}">0</strong> câu
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                @endforeach

                <div class="hang-bo-sung-ngan-hang">
                    <a href="{{ route('giang-vien.cau-hoi.index') }}" class="lien-ket-nhe">+ Mở ngân hàng câu hỏi để thêm câu hỏi hoặc nhập CSV</a>
                </div>
            </section>

            <div class="hang-nut-luu">
                <button type="submit" class="nut-chinh-cam" data-nut-luu-bkt>
                    {{ $cheDo === 'sua' ? 'Lưu thay đổi & Ma trận' : 'Tạo bài kiểm tra' }}
                </button>
                <a href="{{ route('tai-khoan.quan-ly-bai-kiem-tra') }}" class="nut-phu-ql">Huỷ</a>
            </div>
        </form>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/giang-vien.js') }}?v={{ filemtime(public_path('js/giang-vien.js')) }}" defer></script>
@endpush
