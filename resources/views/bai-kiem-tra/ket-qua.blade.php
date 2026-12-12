@extends('layouts.app')

@section('title', 'Kết quả: ' . $baiKiemTra->tieu_de)

@section('content')
@php
    $chuCai = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
    $tenTrangThai = $baiLam->trang_thai === 'het_gio' ? 'Tự chốt do hết giờ' : 'Đã nộp bài';
@endphp

<div class="khung-chinh khoi-ket-qua-thi">
    <nav class="duong-dan-nhanh" aria-label="Đường dẫn">
        <a href="{{ route('trang-chu') }}">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('hoc-phan.chi-tiet', $hocPhan->slug) }}">{{ $hocPhan->ten }}</a>
        <span>/</span>
        <a href="{{ route('bai-kiem-tra.hien-thi', $baiKiemTra->id) }}">{{ $baiKiemTra->tieu_de }}</a>
        <span>/</span>
        <span class="duong-dan-nhanh__hien-tai" aria-current="page">Kết quả lần {{ $baiLam->lan_thu }}</span>
    </nav>

    <section class="the-tong-ket-diem" aria-labelledby="tieu-de-ket-qua">
        <div class="the-tong-ket-diem__trai">
            <span class="nhan-attempt nhan-attempt--{{ $baiLam->trang_thai }}">{{ $tenTrangThai }}</span>
            <h1 id="tieu-de-ket-qua">{{ $baiKiemTra->tieu_de }}</h1>
            <p class="giang-vien-hp">
                Thí sinh: <strong>{{ $baiLam->sinhVien->ho_ten }}</strong> · Lần thử {{ $baiLam->lan_thu }}/{{ $baiKiemTra->so_lan_toi_da }}
            </p>

            <div class="thong-so-ket-qua">
                <div>
                    <span>Số câu đúng</span>
                    <strong>{{ $baiLam->so_cau_dung }} / {{ $baiLam->tong_so_cau }}</strong>
                </div>
                <div>
                    <span>Bắt đầu</span>
                    <strong>{{ $baiLam->bat_dau->format('d/m/Y, h:i:s A') }}</strong>
                </div>
                <div>
                    <span>Nộp lúc</span>
                    <strong>{{ $baiLam->nop_luc ? $baiLam->nop_luc->format('d/m/Y, h:i:s A') : '-' }}</strong>
                </div>
                <div>
                    <span>Số lần rời tab</span>
                    <strong>{{ $baiLam->so_lan_roi_trang }}</strong>
                </div>
            </div>

            <div class="cum-nut-ket-qua">
                <a href="{{ route('bai-kiem-tra.hien-thi', $baiKiemTra->id) }}" class="nut-chinh-cam">Quay lại phòng thi</a>
                <a href="{{ route('hoc-phan.chi-tiet', $hocPhan->slug) }}" class="nut-phu-xam">Về trang học phần</a>
            </div>
        </div>

        <div class="the-tong-ket-diem__so">
            <span>Điểm tổng kết</span>
            <strong>{{ number_format((float) $baiLam->diem, 2) }}</strong>
            <small>Thang điểm 10</small>
        </div>
    </section>

    <section class="phan-noi-dung-mon" aria-labelledby="tieu-de-xem-lai">
        <h2 id="tieu-de-xem-lai">Chi tiết bài làm</h2>

        @if (! $coTheXemDapAn)
            <div class="hop-trong">
                Giảng viên hiện chưa mở chế độ xem lại đáp án chi tiết cho bài kiểm tra này.
            </div>
        @else
            <div class="danh-sach-cau-hoi-thi">
                @foreach ($chiTietsHienThi as $item)
                    @php
                        $chiTiet = $item['chi_tiet'];
                        $cauHoi = $item['cau_hoi'];
                        $luaChons = $item['lua_chons'];
                        $daChonIds = $item['da_chon_ids'];
                        $laDung = (bool) $chiTiet->dung;
                    @endphp

                    <article class="the-cau-hoi-thi {{ $laDung ? 'the-cau-hoi-thi--dung' : 'the-cau-hoi-thi--sai' }}">
                        <div class="the-cau-hoi-thi__dau">
                            <span class="so-thu-tu-cau">Câu {{ $chiTiet->thu_tu_cau }}</span>
                            <span class="nhan-ket-qua-cau {{ $laDung ? 'nhan-ket-qua-cau--dung' : 'nhan-ket-qua-cau--sai' }}">
                                {{ $laDung ? 'Chính xác' : ($daChonIds === [] ? 'Chưa trả lời' : 'Chưa đúng') }}
                            </span>
                        </div>

                        <p class="the-cau-hoi-thi__noi-dung">{{ $cauHoi->noi_dung }}</p>

                        <ul class="danh-sach-xem-lai-lua-chon">
                            @foreach ($luaChons as $idx => $luaChon)
                                @php
                                    $duocChon = in_array($luaChon->id, $daChonIds, true);
                                    $laDapAnDung = (bool) $luaChon->la_dap_an;
                                    $kyTu = $chuCai[$idx] ?? (string) ($idx + 1);
                                    $lopTrangThai = '';
                                    if ($laDapAnDung) {
                                        $lopTrangThai = 'lua-chon-xem-lai--dung';
                                    } elseif ($duocChon) {
                                        $lopTrangThai = 'lua-chon-xem-lai--sai';
                                    }
                                @endphp
                                <li class="lua-chon-xem-lai {{ $lopTrangThai }}">
                                    <span class="lua-chon-thi__ky-tu">{{ $kyTu }}</span>
                                    <span class="lua-chon-thi__chu">{{ $luaChon->noi_dung }}</span>
                                    <span class="lua-chon-xem-lai__nhan">
                                        @if ($duocChon && $laDapAnDung)
                                            Bạn chọn · Đáp án đúng
                                        @elseif ($duocChon)
                                            Bạn đã chọn
                                        @elseif ($laDapAnDung)
                                            Đáp án đúng
                                        @endif
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        @if ($cauHoi->giai_thich)
                            <p class="giai-thich-cau-hoi">
                                <strong>Giải thích:</strong> {{ $cauHoi->giai_thich }}
                            </p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection

@include('partials.katex-assets')
