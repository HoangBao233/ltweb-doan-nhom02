@extends('layouts.app')

@section('title', $cheDo === 'sua' ? 'Chỉnh sửa câu hỏi' : 'Thêm câu hỏi mới')

@section('content')
@php
    $chuongDaChonId = old('chuong_id', $cauHoi?->chuong_id ?? request()->query('chuong_id'));
    $hocPhanMacDinhId = null;
    foreach ($dsHocPhan as $hp) {
        if ($hp->chuongs->contains('id', (int) $chuongDaChonId)) {
            $hocPhanMacDinhId = $hp->id;
            break;
        }
    }
    $loaiHienTai = old('loai', $cauHoi?->loai ?? 'mot_dap_an');
    $mucDoHienTai = old('muc_do', $cauHoi?->muc_do ?? 'nhan_biet');

    $luaChonCu = old('lua_chon');
    $dapAnCu = old('dap_an');

    if (! is_array($luaChonCu)) {
        $luaChonCu = $cauHoi
            ? $cauHoi->luaChons->pluck('noi_dung')->all()
            : ['', '', '', ''];
    }
    if (! is_array($dapAnCu)) {
        $dapAnCu = [];
        if ($cauHoi) {
            foreach ($cauHoi->luaChons->values() as $idx => $lc) {
                if ($lc->la_dap_an) {
                    $dapAnCu[] = $idx;
                }
            }
        }
    }
    $dapAnCu = array_map('intval', $dapAnCu);
    $soOToiThieu = max(4, count($luaChonCu));
@endphp

<div class="khung-chinh khoi-tai-khoan">
    <div class="dau-muc-thong-ke">
        <div>
            <h1>{{ $cheDo === 'sua' ? 'Chỉnh sửa câu hỏi #' . $cauHoi->id : 'Thêm câu hỏi mới' }}</h1>
            <p class="mo-ta-muc-ql">Thiết lập chương, mức độ nhận thức, nội dung và đánh dấu các phương án đúng.</p>
        </div>
        <a href="{{ route('giang-vien.cau-hoi.index') }}" class="nut-phu-ql">← Quay lại ngân hàng</a>
    </div>

    @if ($errors->any())
        <div role="alert" class="thong-bao-loi">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <section class="the-quan-ly">
        <form
            method="post"
            action="{{ $cheDo === 'sua' ? route('giang-vien.cau-hoi.update', $cauHoi->id) : route('giang-vien.cau-hoi.store') }}"
            class="form-cau-hoi"
        >
            @csrf
            @if ($cheDo === 'sua')
                @method('PUT')
            @endif

            <div class="luoi-form-2-cot">
                <div class="nhom-truong">
                    <label for="chon-hp-cau-hoi">Học phần</label>
                    <select id="chon-hp-cau-hoi" class="o-nhap" data-loc-hoc-phan>
                        <option value="">-- Tất cả học phần --</option>
                        @foreach ($dsHocPhan as $hp)
                            <option value="{{ $hp->id }}" @selected($hocPhanMacDinhId === $hp->id)>
                                {{ $hp->ma_hp }} - {{ $hp->ten }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="nhom-truong">
                    <label for="chuong_id">Chương <span class="bat-buoc">*</span></label>
                    <select id="chuong_id" name="chuong_id" class="o-nhap" data-loc-chuong required>
                        <option value="">-- Chọn chương --</option>
                        @foreach ($dsHocPhan as $hp)
                            @foreach ($hp->chuongs as $ch)
                                <option
                                    value="{{ $ch->id }}"
                                    data-hoc-phan-id="{{ $hp->id }}"
                                    @selected((int) $chuongDaChonId === $ch->id)
                                >
                                    {{ $hp->ma_hp }} - {{ $ch->tenHienThi() }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                </div>

                <div class="nhom-truong">
                    <label for="loai">Loại câu hỏi <span class="bat-buoc">*</span></label>
                    <select id="loai" name="loai" class="o-nhap" data-loai-cau-hoi required>
                        <option value="mot_dap_an" @selected($loaiHienTai === 'mot_dap_an')>Một đáp án đúng</option>
                        <option value="nhieu_dap_an" @selected($loaiHienTai === 'nhieu_dap_an')>Nhiều đáp án đúng</option>
                    </select>
                </div>

                <div class="nhom-truong">
                    <label for="muc_do">Mức độ nhận thức <span class="bat-buoc">*</span></label>
                    <select id="muc_do" name="muc_do" class="o-nhap" required>
                        <option value="nhan_biet" @selected($mucDoHienTai === 'nhan_biet')>Nhận biết</option>
                        <option value="thong_hieu" @selected($mucDoHienTai === 'thong_hieu')>Thông hiểu</option>
                        <option value="van_dung" @selected($mucDoHienTai === 'van_dung')>Vận dụng</option>
                    </select>
                </div>
            </div>

            <div class="nhom-truong">
                <label for="noi_dung">Nội dung câu hỏi <span class="bat-buoc">*</span></label>
                <textarea id="noi_dung" name="noi_dung" rows="3" class="o-nhap" data-katex-nguon="cau-hoi" required placeholder="Nhập nội dung câu hỏi trắc nghiệm (hỗ trợ công thức toán $...$ hoặc $$...$$)...">{{ old('noi_dung', $cauHoi?->noi_dung) }}</textarea>
                <div class="xem-truoc-toan" data-katex-xem-truoc="cau-hoi" hidden>
                    <span class="xem-truoc-toan__nhan">Xem trước công thức:</span>
                    <div class="xem-truoc-toan__noi-dung" data-katex-noi-dung></div>
                </div>
            </div>

            <div class="nhom-lua-chon-form">
                <div class="nhom-lua-chon-form__dau">
                    <strong>Các phương án trả lời (tối thiểu 2, tối đa 6)</strong>
                    <span class="chu-thich-nho" data-goi-y-dap-an>
                        {{ $loaiHienTai === 'mot_dap_an' ? 'Đánh dấu đúng 1 phương án chính xác.' : 'Đánh dấu tất cả phương án đúng.' }}
                    </span>
                </div>

                <div class="ds-o-lua-chon" data-ds-lua-chon>
                    @for ($i = 0; $i < 6; $i++)
                        @php
                            $anDong = $i >= $soOToiThieu;
                        @endphp
                        <div class="dong-lua-chon" data-dong-lua-chon @if ($anDong) hidden @endif>
                            <label class="o-tich-dap-an" title="Đánh dấu đáp án đúng">
                                <input
                                    type="checkbox"
                                    name="dap_an[]"
                                    value="{{ $i }}"
                                    data-checkbox-dap-an
                                    @checked(in_array($i, $dapAnCu, true))
                                >
                                <span>{{ chr(65 + $i) }}</span>
                            </label>
                            <input
                                type="text"
                                name="lua_chon[{{ $i }}]"
                                value="{{ $luaChonCu[$i] ?? '' }}"
                                class="o-nhap"
                                placeholder="Nhập nội dung phương án {{ chr(65 + $i) }}..."
                            >
                        </div>
                    @endfor
                </div>

                <div class="hang-them-lua-chon">
                    <button type="button" class="nut-phu-nho" data-them-lua-chon>+ Hiện thêm phương án (tối đa 6)</button>
                </div>
            </div>

            <div class="nhom-truong">
                <label for="giai_thich">Giải thích đáp án (hiển thị sau khi nộp bài nếu được bật)</label>
                <textarea id="giai_thich" name="giai_thich" rows="2" class="o-nhap" data-katex-nguon="giai-thich" placeholder="Giải thích ngắn gọn lý do đáp án đúng (hỗ trợ $...$)...">{{ old('giai_thich', $cauHoi?->giai_thich) }}</textarea>
                <div class="xem-truoc-toan" data-katex-xem-truoc="giai-thich" hidden>
                    <span class="xem-truoc-toan__nhan">Xem trước giải thích:</span>
                    <div class="xem-truoc-toan__noi-dung" data-katex-noi-dung></div>
                </div>
            </div>

            <div class="hang-nut-luu">
                <button type="submit" class="nut-chinh-cam">
                    {{ $cheDo === 'sua' ? 'Lưu thay đổi câu hỏi' : 'Thêm câu hỏi vào ngân hàng' }}
                </button>
                <a href="{{ route('giang-vien.cau-hoi.index') }}" class="nut-phu-ql">Huỷ</a>
            </div>
        </form>
    </section>
</div>
@endsection

@include('partials.katex-assets')
@push('scripts')
<script src="{{ asset('js/giang-vien.js') }}?v={{ filemtime(public_path('js/giang-vien.js')) }}" defer></script>
@endpush
