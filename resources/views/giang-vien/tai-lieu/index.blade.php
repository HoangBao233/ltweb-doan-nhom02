@extends('layouts.app')

@section('title', 'Quản lý tài liệu môn học')

@section('content')
@php
    $mucSua = $mucSua ?? null;
    $chuongDaChonId = old('chuong_id', $boLoc['chuong_id']);
    $hocPhanOld = old('hoc_phan_id', $boLoc['hoc_phan_id']);
    $hocPhanDaChonId = is_numeric($hocPhanOld) ? (int) $hocPhanOld : null;
    if (! $hocPhanDaChonId && $chuongDaChonId && (string) $chuongDaChonId !== 'moi') {
        foreach ($dsHocPhan as $hp) {
            if ($hp->chuongs->contains('id', (int) $chuongDaChonId)) {
                $hocPhanDaChonId = $hp->id;
                break;
            }
        }
    }
    $loaiHienTai = old('loai', 'tep');
    $dangTaoMucNhanh = (string) $chuongDaChonId === 'moi';
    $dsHocPhanHienThiMuc = $boLoc['hoc_phan_id']
        ? $dsHocPhan->where('id', (int) $boLoc['hoc_phan_id'])
        : $dsHocPhan;
@endphp

<div class="khung-chinh khoi-tai-khoan">
    <div class="dau-muc-thong-ke">
        <div>
            <h1>Quản lý tài liệu môn học</h1>
        </div>
    </div>

    @if (session('thong_bao'))
        <div role="status" class="thong-bao-thanh-cong">{{ session('thong_bao') }}</div>
    @endif

    @if ($errors->any())
        <div role="alert" class="thong-bao-loi">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <section class="the-quan-ly" aria-labelledby="tieu-de-them-tai-lieu">
        <h2 id="tieu-de-them-tai-lieu">Thêm tài liệu</h2>

        <form method="post" action="{{ route('giang-vien.tai-lieu.store') }}" enctype="multipart/form-data" class="form-tai-lieu">
            @csrf
            <div class="luoi-form-2-cot">
                <div class="nhom-truong">
                    <label for="tl-hoc-phan">Học phần</label>
                    <select id="tl-hoc-phan" name="hoc_phan_id" class="o-nhap" data-loc-hoc-phan>
                        <option value="">-- Tất cả học phần --</option>
                        @foreach ($dsHocPhan as $hp)
                            <option value="{{ $hp->id }}" @selected($hocPhanDaChonId === $hp->id)>
                                {{ $hp->ma_hp }} - {{ $hp->ten }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="nhom-truong">
                    <label for="chuong_id">Bài học / Mục lưu tài liệu <span class="bat-buoc">*</span></label>
                    <select id="chuong_id" name="chuong_id" class="o-nhap" data-loc-chuong required>
                        <option value="">-- Chọn bài học / mục có sẵn --</option>
                        @foreach ($dsHocPhan as $hp)
                            @foreach ($hp->chuongs as $ch)
                                <option
                                    value="{{ $ch->id }}"
                                    data-hoc-phan-id="{{ $hp->id }}"
                                    @selected(! $dangTaoMucNhanh && (int) $chuongDaChonId === $ch->id)
                                >
                                    {{ $hp->ma_hp }} - {{ $ch->tenHienThi() }}
                                </option>
                            @endforeach
                        @endforeach
                        <option value="moi" @selected($dangTaoMucNhanh)>+ Tạo bài học / mục mới (Bài 1, Bài 2, Bài 3...)</option>
                    </select>
                </div>

                <div class="nhom-truong" data-nhom-muc-moi @if (! $dangTaoMucNhanh) hidden @endif>
                    <label for="ten_muc_moi">Tên bài học / mục mới <span class="bat-buoc">*</span></label>
                    <input
                        id="ten_muc_moi"
                        name="ten_muc_moi"
                        type="text"
                        value="{{ old('ten_muc_moi') }}"
                        maxlength="150"
                        class="o-nhap"
                        placeholder="Ví dụ: Bài 1: Tổng quan, Bài 3: Mảng và Con trỏ..."
                    >
                </div>

                <div class="nhom-truong">
                    <label for="tieu_de">Tiêu đề tài liệu <span class="bat-buoc">*</span></label>
                    <input
                        id="tieu_de"
                        name="tieu_de"
                        type="text"
                        value="{{ old('tieu_de') }}"
                        class="o-nhap"
                        required
                        placeholder="Nhập tiêu đề tài liệu"
                    >
                </div>

                <div class="nhom-truong">
                    <label for="loai_tai_lieu">Loại tài liệu <span class="bat-buoc">*</span></label>
                    <select id="loai_tai_lieu" name="loai" class="o-nhap" data-chon-loai-tl required>
                        <option value="tep" @selected($loaiHienTai === 'tep')>Tệp đính kèm (PDF, PPTX, DOCX, XLSX, ZIP)</option>
                        <option value="lien_ket" @selected($loaiHienTai === 'lien_ket')>Liên kết ngoài (URL)</option>
                        <option value="bai_giang" @selected($loaiHienTai === 'bai_giang')>Ghi chú / Tóm tắt bài giảng</option>
                    </select>
                </div>
            </div>

            <div class="nhom-truong" data-nhom-loai-tl="tep" @if ($loaiHienTai !== 'tep') hidden @endif>
                <label for="tep_tai_lieu">Chọn tệp tải lên</label>
                <input id="tep_tai_lieu" name="tep_tai_lieu" type="file" accept=".pdf,.ppt,.pptx,.doc,.docx,.xls,.xlsx,.txt,.zip" class="o-nhap">
            </div>

            <div class="nhom-truong" data-nhom-loai-tl="lien_ket" @if ($loaiHienTai !== 'lien_ket') hidden @endif>
                <label for="lien_ket">Đường dẫn URL tài liệu</label>
                <input id="lien_ket" name="lien_ket" type="url" value="{{ old('lien_ket') }}" class="o-nhap" placeholder="https://...">
            </div>

            <div class="nhom-truong" data-nhom-loai-tl="bai_giang" @if ($loaiHienTai !== 'bai_giang') hidden @endif>
                <label for="noi_dung">Nội dung ghi chú</label>
                <textarea id="noi_dung" name="noi_dung" rows="4" class="o-nhap" placeholder="Nhập nội dung">{{ old('noi_dung') }}</textarea>
            </div>

            <div class="nhom-truong">
                <label for="mo_ta">Mô tả</label>
                <input id="mo_ta" name="mo_ta" type="text" value="{{ old('mo_ta') }}" class="o-nhap" placeholder="Nhập mô tả">
            </div>

            <div class="hang-nut-luu">
                <button type="submit" class="nut-chinh-cam">Lưu tài liệu</button>
            </div>
        </form>
    </section>

    <section class="the-quan-ly" aria-labelledby="tieu-de-ql-muc-tl">
        <div class="the-quan-ly__dau">
            <h2 id="tieu-de-ql-muc-tl">
                {{ $mucSua ? 'Đổi tên / Cập nhật bài học — mục tài liệu' : 'Quản lý bài học / mục tài liệu của học phần' }}
            </h2>
            @if ($mucSua)
                <a href="{{ route('giang-vien.tai-lieu.index', ['hoc_phan_id' => $mucSua->hoc_phan_id]) }}" class="nut-phu-nho">Huỷ chỉnh sửa</a>
            @endif
        </div>

        @if ($mucSua)
            <form method="post" action="{{ route('giang-vien.tai-lieu.muc.update', $mucSua->id) }}" class="form-tai-lieu">
                @csrf
                @method('PUT')
                <div class="luoi-form-2-cot">
                    <div class="nhom-truong">
                        <label for="muc-ten-sua">Tên bài học / mục <span class="bat-buoc">*</span></label>
                        <input
                            id="muc-ten-sua"
                            name="ten"
                            type="text"
                            value="{{ old('ten', $mucSua->ten) }}"
                            maxlength="150"
                            class="o-nhap"
                            required
                            placeholder="Ví dụ: Bài 1: Giới thiệu môn học"
                        >
                    </div>
                    <div class="nhom-truong">
                        <label for="muc-thu-tu-sua">Thứ tự hiển thị <span class="bat-buoc">*</span></label>
                        <input
                            id="muc-thu-tu-sua"
                            name="thu_tu"
                            type="number"
                            min="1"
                            max="255"
                            value="{{ old('thu_tu', $mucSua->thu_tu) }}"
                            class="o-nhap"
                            required
                        >
                    </div>
                </div>
                <div class="nhom-truong">
                    <label for="muc-mo-ta-sua">Mô tả mục (không bắt buộc)</label>
                    <input
                        id="muc-mo-ta-sua"
                        name="mo_ta"
                        type="text"
                        value="{{ old('mo_ta', $mucSua->mo_ta) }}"
                        maxlength="500"
                        class="o-nhap"
                        placeholder="Ghi chú ngắn cho bài học này"
                    >
                </div>
                <div class="hang-nut-luu">
                    <button type="submit" class="nut-chinh-xanh">Lưu thay đổi bài / mục</button>
                </div>
            </form>
        @else
            <form method="post" action="{{ route('giang-vien.tai-lieu.muc.store') }}" class="form-tai-lieu">
                @csrf
                <div class="luoi-form-2-cot">
                    <div class="nhom-truong">
                        <label for="muc-hoc-phan">Học phần <span class="bat-buoc">*</span></label>
                        <select id="muc-hoc-phan" name="hoc_phan_id" class="o-nhap" required>
                            <option value="">-- Chọn học phần --</option>
                            @foreach ($dsHocPhan as $hp)
                                <option value="{{ $hp->id }}" @selected($hocPhanDaChonId === $hp->id)>
                                    {{ $hp->ma_hp }} - {{ $hp->ten }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="nhom-truong">
                        <label for="muc-ten-moi">Tên bài học / mục tài liệu <span class="bat-buoc">*</span></label>
                        <input
                            id="muc-ten-moi"
                            name="ten"
                            type="text"
                            value="{{ old('ten') }}"
                            maxlength="150"
                            class="o-nhap"
                            required
                            placeholder="Ví dụ: Bài 1: Tổng quan, Bài 2: Cấu trúc điều khiển, Tuần 3..."
                        >
                    </div>
                    <div class="nhom-truong">
                        <label for="muc-thu-tu-moi">Thứ tự hiển thị</label>
                        <input
                            id="muc-thu-tu-moi"
                            name="thu_tu"
                            type="number"
                            min="1"
                            max="255"
                            value="{{ old('thu_tu') }}"
                            class="o-nhap"
                            placeholder="Để trống tự tăng tiếp (3, 4, 5...)"
                        >
                    </div>
                    <div class="nhom-truong">
                        <label for="muc-mo-ta-moi">Mô tả mục (không bắt buộc)</label>
                        <input
                            id="muc-mo-ta-moi"
                            name="mo_ta"
                            type="text"
                            value="{{ old('mo_ta') }}"
                            maxlength="500"
                            class="o-nhap"
                            placeholder="Ghi chú ngắn cho bài học này"
                        >
                    </div>
                </div>
                <div class="hang-nut-luu">
                    <button type="submit" class="nut-chinh-xanh">+ Thêm bài / mục tài liệu</button>
                </div>
            </form>
        @endif

        @php
            $dsMucBang = $dsHocPhanHienThiMuc->flatMap(fn ($hp) => $hp->chuongs->map(fn ($ch) => ['hp' => $hp, 'ch' => $ch]));
        @endphp

        @if ($dsMucBang->isNotEmpty())
            <div class="khung-bang-responsive">
                <table class="bang-du-lieu bang-co-ke">
                    <thead>
                        <tr>
                            <th>Học phần</th>
                            <th>Thứ tự</th>
                            <th>Tên bài học / mục</th>
                            <th>Tài liệu</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dsMucBang as $dong)
                            @php
                                $hpMuc = $dong['hp'];
                                $chMuc = $dong['ch'];
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $hpMuc->ma_hp }}</strong>
                                    <div class="chu-thich-nho">{{ $hpMuc->ten }}</div>
                                </td>
                                <td>#{{ $chMuc->thu_tu }}</td>
                                <td>
                                    <strong>{{ $chMuc->tenHienThi() }}</strong>
                                    @if ($chMuc->mo_ta)
                                        <div class="chu-thich-nho">{{ $chMuc->mo_ta }}</div>
                                    @endif
                                </td>
                                <td>{{ $chMuc->tai_lieus_count ?? 0 }}</td>
                                <td>
                                    <div class="cum-nut-bang">
                                        <a
                                            href="{{ route('giang-vien.tai-lieu.index', ['hoc_phan_id' => $hpMuc->id, 'chuong_id' => $chMuc->id]) }}"
                                            class="nut-phu-nho"
                                        >Chọn đăng TL</a>
                                        <a
                                            href="{{ route('hoc-phan.chuong', ['slug' => $hpMuc->slug, 'thuTu' => $chMuc->thu_tu]) }}"
                                            class="nut-phu-nho"
                                        >Xem mục</a>
                                        <a
                                            href="{{ route('giang-vien.tai-lieu.index', ['hoc_phan_id' => $hpMuc->id, 'sua_muc' => $chMuc->id]) }}#tieu-de-ql-muc-tl"
                                            class="nut-phu-nho"
                                        >Đổi tên</a>
                                        <form
                                            method="post"
                                            action="{{ route('giang-vien.tai-lieu.muc.destroy', $chMuc->id) }}"
                                            data-xac-nhan="Bạn chắc chắn muốn xoá '{{ $chMuc->tenHienThi() }}'?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nut-nguy-hiem nut-nho">Xoá</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="the-quan-ly" aria-labelledby="tieu-de-ds-tai-lieu">
        <div class="the-quan-ly__dau">
            <h2 id="tieu-de-ds-tai-lieu">Danh sách tài liệu đã đăng</h2>
            @if ($boLoc['chuong_id'] || $boLoc['hoc_phan_id'])
                <a href="{{ route('giang-vien.tai-lieu.index') }}" class="nut-phu-nho">Xem tất cả tài liệu</a>
            @endif
        </div>

        @if ($dsTaiLieu->isEmpty())
            <div class="hop-trong">Chưa có tài liệu nào được đăng cho phạm vi đã chọn.</div>
        @else
            <div class="khung-bang-responsive">
                <table class="bang-du-lieu bang-co-ke">
                    <thead>
                        <tr>
                            <th>Tiêu đề &amp; Mô tả</th>
                            <th>Học phần / Bài học</th>
                            <th>Loại</th>
                            <th>Chi tiết</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dsTaiLieu as $tl)
                            <tr>
                                <td>
                                    <strong>{{ $tl->tieu_de }}</strong>
                                    @if ($tl->mo_ta)
                                        <div class="chu-thich-nho">{{ $tl->mo_ta }}</div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $tl->chuong?->hocPhan?->ma_hp ?? '-' }}</strong>
                                    @if ($tl->chuong)
                                        <div class="chu-thich-nho">{{ $tl->chuong->tenHienThi() }}</div>
                                    @endif
                                </td>
                                <td><span class="nhan-phan-loai">{{ $tl->tenLoai() }}</span></td>
                                <td>
                                    @if ($tl->loai === 'tep')
                                        <span>{{ $tl->ten_tep_goc }}</span>
                                        @if ($tl->dungLuongHienThi() !== '')
                                            <div class="chu-thich-nho">{{ $tl->dungLuongHienThi() }}</div>
                                        @endif
                                    @elseif ($tl->loai === 'lien_ket')
                                        <span class="chu-thich-nho">{{ $tl->lien_ket }}</span>
                                    @else
                                        <span class="chu-thich-nho">{{ \Illuminate\Support\Str::limit($tl->noi_dung, 90) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="cum-nut-bang">
                                        @if ($tl->loai === 'tep')
                                            <a href="{{ route('tai-lieu.tai-ve', $tl->id) }}" class="nut-phu-nho">Tải xuống</a>
                                        @elseif ($tl->loai === 'lien_ket')
                                            <a href="{{ route('tai-lieu.tai-ve', $tl->id) }}" target="_blank" rel="noopener noreferrer" class="nut-phu-nho">Mở liên kết</a>
                                        @endif

                                        @if ($tl->chuong?->hocPhan)
                                            <a
                                                href="{{ route('hoc-phan.chuong', ['slug' => $tl->chuong->hocPhan->slug, 'thuTu' => $tl->chuong->thu_tu]) }}"
                                                class="nut-phu-nho"
                                            >Xem mục</a>
                                        @endif

                                        <form
                                            method="post"
                                            action="{{ route('giang-vien.tai-lieu.destroy', $tl->id) }}"
                                            data-xac-nhan="Bạn chắc chắn muốn xoá tài liệu '{{ $tl->tieu_de }}'?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nut-nguy-hiem nut-nho">Xoá</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="phan-trang-ql">
                {{ $dsTaiLieu->links() }}
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/giang-vien.js') }}?v={{ filemtime(public_path('js/giang-vien.js')) }}" defer></script>
@endpush
