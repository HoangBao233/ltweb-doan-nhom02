@extends('layouts.app')

@section('title', 'Làm bài: ' . $baiKiemTra->tieu_de)

@section('content')
@php
    $chuCai = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
    $nhanMucDo = [
        'nhan_biet' => 'Nhận biết',
        'thong_hieu' => 'Thông hiểu',
        'van_dung' => 'Vận dụng',
    ];
    $soCauDaTraLoi = $chiTietsHienThi->filter(fn ($item) => $item['da_chon_ids'] !== [])->count();
@endphp

<div
    id="phong-thi-truc-tuyen"
    class="phong-thi"
    data-bai-lam-id="{{ $baiLam->id }}"
    data-con-lai-giay="{{ $conLaiGiay }}"
    data-url-luu="{{ route('bai-kiem-tra.luu-dap-an', $baiLam->id) }}"
>
    <div class="thanh-tren-phong-thi">
        <div class="khung-chinh thanh-tren-phong-thi__noi-dung">
            <div class="thanh-tren-phong-thi__thong-tin">
                <span class="nhan-lan-thi">Lần {{ $baiLam->lan_thu }}/{{ $baiKiemTra->so_lan_toi_da }}</span>
                <div>
                    <h1 class="thanh-tren-phong-thi__tieu-de">{{ $baiKiemTra->tieu_de }}</h1>
                    <p class="thanh-tren-phong-thi__mon">{{ $hocPhan->ten }} · {{ $baiKiemTra->lop->ten_lop }}</p>
                </div>
            </div>

            <div class="thanh-tren-phong-thi__trang-thai">
                <span id="trang-thai-luu" class="trang-thai-luu" aria-live="polite">Đã đồng bộ máy chủ</span>

                <div class="dong-ho-dem-nguoc" aria-label="Thời gian còn lại">
                    <span class="dong-ho-dem-nguoc__nhan">Còn lại</span>
                    <strong id="dong-ho-thi" class="dong-ho-dem-nguoc__so">{{ gmdate('i:s', $conLaiGiay) }}</strong>
                </div>

                <button type="button" id="nut-mo-xac-nhan-nop" class="nut-chinh-cam">Nộp bài</button>
            </div>
        </div>
    </div>

    <div class="khung-chinh phong-thi__luoi">
        <form id="form-nop-bai" method="post" action="{{ route('bai-kiem-tra.nop-bai', $baiLam->id) }}" class="danh-sach-cau-hoi-thi">
            @csrf

            @foreach ($chiTietsHienThi as $item)
                @php
                    $chiTiet = $item['chi_tiet'];
                    $cauHoi = $item['cau_hoi'];
                    $luaChons = $item['lua_chons'];
                    $daChonIds = $item['da_chon_ids'];
                    $laNhieuDapAn = $cauHoi->loai === 'nhieu_dap_an';
                @endphp

                <section
                    id="cau-{{ $chiTiet->thu_tu_cau }}"
                    class="the-cau-hoi-thi"
                    data-cau-hoi-card
                    data-chi-tiet-id="{{ $chiTiet->id }}"
                >
                    <div class="the-cau-hoi-thi__dau">
                        <div class="the-cau-hoi-thi__nhan">
                            <span class="so-thu-tu-cau">Câu {{ $chiTiet->thu_tu_cau }}</span>
                            <span class="nhan-loai-cau">{{ $laNhieuDapAn ? 'Chọn nhiều đáp án' : 'Chọn 1 đáp án' }}</span>
                        </div>
                        <span class="nhan-muc-do nhan-muc-do--{{ $cauHoi->muc_do }}">
                            {{ $nhanMucDo[$cauHoi->muc_do] ?? $cauHoi->muc_do }}
                        </span>
                    </div>

                    <p class="the-cau-hoi-thi__noi-dung">{{ $cauHoi->noi_dung }}</p>

                    <div class="danh-sach-lua-chon-thi">
                        @foreach ($luaChons as $idx => $luaChon)
                            @php
                                $duocChon = in_array($luaChon->id, $daChonIds, true);
                                $kyTu = $chuCai[$idx] ?? (string) ($idx + 1);
                            @endphp
                            <label class="lua-chon-thi">
                                <input
                                    type="{{ $laNhieuDapAn ? 'checkbox' : 'radio' }}"
                                    name="tra_loi[{{ $chiTiet->id }}]{{ $laNhieuDapAn ? '[]' : '' }}"
                                    value="{{ $luaChon->id }}"
                                    data-chon-dap-an
                                    data-chi-tiet-id="{{ $chiTiet->id }}"
                                    @checked($duocChon)
                                >
                                <span class="lua-chon-thi__ky-tu">{{ $kyTu }}</span>
                                <span class="lua-chon-thi__chu">{{ $luaChon->noi_dung }}</span>
                            </label>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </form>

        <aside class="bang-dieu-huong-thi" aria-label="Bảng câu hỏi">
            <div class="bang-dieu-huong-thi__hop">
                <div class="bang-dieu-huong-thi__dau">
                    <h2>Bảng câu hỏi</h2>
                    <span id="tien-do-tra-loi">{{ $soCauDaTraLoi }} / {{ $chiTietsHienThi->count() }} câu</span>
                </div>

                <div class="luoi-o-so-cau">
                    @foreach ($chiTietsHienThi as $item)
                        @php
                            $chiTiet = $item['chi_tiet'];
                            $daTraLoi = $item['da_chon_ids'] !== [];
                        @endphp
                        <a
                            href="#cau-{{ $chiTiet->thu_tu_cau }}"
                            class="o-so-cau {{ $daTraLoi ? 'da-lam' : '' }}"
                            data-nav-cau="{{ $chiTiet->id }}"
                        >
                            {{ $chiTiet->thu_tu_cau }}
                        </a>
                    @endforeach
                </div>

                <div class="chu-thich-bang-cau">
                    <span><i class="cham-mau cham-mau--xanh"></i> Đã trả lời</span>
                    <span><i class="cham-mau cham-mau--xam"></i> Chưa trả lời</span>
                </div>

                <div class="chi-so-giam-sat">
                    Số lần rời tab thi: <strong id="so-lan-roi-trang">{{ $baiLam->so_lan_roi_trang }}</strong>
                </div>

                <button type="button" id="nut-nop-bai-ben" class="nut-chinh-cam nut-rong">
                    Nộp bài thi
                </button>
            </div>
        </aside>
    </div>

    <dialog id="hop-xac-nhan-nop" class="hop-thoai-nop" aria-labelledby="tieu-de-xac-nhan-nop">
        <div class="hop-thoai-nop__noi-dung">
            <h2 id="tieu-de-xac-nhan-nop">Xác nhận nộp bài thi</h2>
            <p id="tom-tat-xac-nhan-nop">
                Bạn đã trả lời <strong>{{ $soCauDaTraLoi }}</strong> trên tổng số <strong>{{ $chiTietsHienThi->count() }}</strong> câu hỏi.
            </p>
            <div class="hop-thoai-nop__nut">
                <button type="button" id="nut-huy-nop" class="nut-phu-xam">Quay lại làm tiếp</button>
                <button type="submit" form="form-nop-bai" id="nut-xac-nhan-nop" class="nut-chinh-cam">Xác nhận nộp bài</button>
            </div>
        </div>
    </dialog>
</div>
@endsection

@include('partials.katex-assets')
@push('scripts')
    <script src="{{ asset('js/phong-thi.js') }}?v={{ filemtime(public_path('js/phong-thi.js')) }}" defer></script>
@endpush
