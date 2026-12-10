@extends('layouts.app')

@section('title', 'Quản lý tài liệu môn học')

@section('content')
@php
    $chuongDaChonId = old('chuong_id', $boLoc['chuong_id']);
    $hocPhanDaChonId = $boLoc['hoc_phan_id'];
    if (! $hocPhanDaChonId && $chuongDaChonId) {
        foreach ($dsHocPhan as $hp) {
            if ($hp->chuongs->contains('id', (int) $chuongDaChonId)) {
                $hocPhanDaChonId = $hp->id;
                break;
            }
        }
    }
    $loaiHienTai = old('loai', 'tep');
@endphp

<div class="khung-chinh khoi-tai-khoan">
    <div class="dau-muc-thong-ke">
        <div>
            <h1>Quản lý tài liệu môn học</h1>
            <p class="mo-ta-muc-ql">Tải lên slide bài giảng, tài liệu đính kèm, liên kết tham khảo hoặc ghi chú trực tiếp cho từng chương.</p>
        </div>
        <a href="{{ route('tai-khoan.quan-ly-bai-kiem-tra') }}" class="nut-phu-ql">← Quản lý bài kiểm tra</a>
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
        <h2 id="tieu-de-them-tai-lieu">+ Thêm tài liệu vào chương</h2>

        <form method="post" action="{{ route('giang-vien.tai-lieu.store') }}" enctype="multipart/form-data" class="form-tai-lieu">
            @csrf
            <div class="luoi-form-2-cot">
                <div class="nhom-truong">
                    <label for="tl-hoc-phan">Học phần</label>
                    <select id="tl-hoc-phan" class="o-nhap" data-loc-hoc-phan>
                        <option value="">-- Tất cả học phần --</option>
                        @foreach ($dsHocPhan as $hp)
                            <option value="{{ $hp->id }}" @selected($hocPhanDaChonId === $hp->id)>
                                {{ $hp->ma_hp }} — {{ $hp->ten }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="nhom-truong">
                    <label for="chuong_id">Chương lưu tài liệu <span class="bat-buoc">*</span></label>
                    <select id="chuong_id" name="chuong_id" class="o-nhap" data-loc-chuong required>
                        <option value="">-- Chọn chương --</option>
                        @foreach ($dsHocPhan as $hp)
                            @foreach ($hp->chuongs as $ch)
                                <option
                                    value="{{ $ch->id }}"
                                    data-hoc-phan-id="{{ $hp->id }}"
                                    @selected((int) $chuongDaChonId === $ch->id)
                                >
                                    {{ $hp->ma_hp }} — Chương {{ $ch->thu_tu }}: {{ $ch->ten }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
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
                        placeholder="Ví dụ: Slide Chương 1 — Tổng quan Bảo mật Web"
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
                <label for="tep_tai_lieu">Chọn tệp tải lên (tối đa 10MB)</label>
                <input id="tep_tai_lieu" name="tep_tai_lieu" type="file" accept=".pdf,.ppt,.pptx,.doc,.docx,.xls,.xlsx,.txt,.zip" class="o-nhap">
            </div>

            <div class="nhom-truong" data-nhom-loai-tl="lien_ket" @if ($loaiHienTai !== 'lien_ket') hidden @endif>
                <label for="lien_ket">Đường dẫn URL tài liệu</label>
                <input id="lien_ket" name="lien_ket" type="url" value="{{ old('lien_ket') }}" class="o-nhap" placeholder="https://...">
            </div>

            <div class="nhom-truong" data-nhom-loai-tl="bai_giang" @if ($loaiHienTai !== 'bai_giang') hidden @endif>
                <label for="noi_dung">Nội dung ghi chú bài giảng</label>
                <textarea id="noi_dung" name="noi_dung" rows="4" class="o-nhap" placeholder="Nhập nội dung kiến thức trọng tâm của chương...">{{ old('noi_dung') }}</textarea>
            </div>

            <div class="nhom-truong">
                <label for="mo_ta">Mô tả ngắn (không bắt buộc)</label>
                <input id="mo_ta" name="mo_ta" type="text" value="{{ old('mo_ta') }}" class="o-nhap" placeholder="Ghi chú thêm cho sinh viên...">
            </div>

            <div class="hang-nut-luu">
                <button type="submit" class="nut-chinh-cam">Lưu tài liệu vào chương</button>
            </div>
        </form>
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
                            <th>Học phần / Chương</th>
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
                                    <strong>{{ $tl->chuong?->hocPhan?->ma_hp ?? '—' }}</strong>
                                    @if ($tl->chuong)
                                        <div class="chu-thich-nho">Chương {{ $tl->chuong->thu_tu }}: {{ $tl->chuong->ten }}</div>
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
                                            >Xem chương</a>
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
