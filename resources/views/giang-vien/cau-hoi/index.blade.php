@extends('layouts.app')

@section('title', 'Ngân hàng câu hỏi')

@section('content')
<div class="khung-chinh khoi-tai-khoan">
    <div class="dau-muc-thong-ke">
        <h1>Ngân hàng câu hỏi</h1>
        <div class="cum-nut-hanh-dong">
            <a href="{{ route('giang-vien.cau-hoi.create') }}" class="nut-chinh-cam">+ Thêm câu hỏi</a>
            <a href="{{ route('giang-vien.cau-hoi.mau-csv') }}" class="nut-phu-ql">Tải CSV mẫu</a>
            <a href="{{ route('tai-khoan.quan-ly-bai-kiem-tra') }}" class="nut-phu-ql">Quản lý bài kiểm tra</a>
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

    <section class="the-quan-ly khoi-nhap-csv" aria-labelledby="tieu-de-nhap-csv">
        <div class="the-quan-ly__dau">
            <div>
                <h2 id="tieu-de-nhap-csv">Nhập hàng loạt câu hỏi từ tệp CSV</h2>
                <p class="chu-thich-nho">
                    Hỗ trợ cột <code>ma_hp</code>, <code>thu_tu_chuong</code>, <code>loai</code>, <code>muc_do</code>,
                    <code>noi_dung</code>, <code>lua_chon_a</code>..<code>lua_chon_f</code>, <code>dap_an</code> (<code>A</code> hoặc <code>A,C</code>), <code>giai_thich</code>.
                    Nếu tệp CSV bỏ trống <code>ma_hp</code>/<code>thu_tu_chuong</code>, hệ thống dùng chương mặc định bên dưới.
                </p>
            </div>
        </div>

        <form method="post" action="{{ route('giang-vien.cau-hoi.nhap-csv') }}" enctype="multipart/form-data" class="form-nhap-csv">
            @csrf
            <div class="luoi-form-3-cot">
                <div class="nhom-truong">
                    <label for="chuong_mac_dinh_id">Chương mặc định (tùy chọn)</label>
                    <select id="chuong_mac_dinh_id" name="chuong_mac_dinh_id" class="o-nhap">
                        <option value="">-- Tự nhận diện theo cột ma_hp &amp; thu_tu_chuong --</option>
                        @foreach ($dsHocPhan as $hp)
                            <optgroup label="{{ $hp->ma_hp }} - {{ $hp->ten }}">
                                @foreach ($hp->chuongs as $ch)
                                    <option value="{{ $ch->id }}" @selected(old('chuong_mac_dinh_id') == $ch->id)>
                                        {{ $ch->tenHienThi() }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div class="nhom-truong">
                    <label for="tep_csv">Chọn tệp CSV (.csv, tối đa 2MB)</label>
                    <input id="tep_csv" name="tep_csv" type="file" accept=".csv,.txt,text/csv" class="o-nhap" required>
                </div>

                <div class="nhom-truong nhom-truong--nut-cuoi">
                    <button type="submit" class="nut-chinh-xanh">Nhập câu hỏi từ CSV</button>
                </div>
            </div>
        </form>
    </section>

    <section class="the-quan-ly" aria-labelledby="tieu-de-bo-loc">
        <h2 id="tieu-de-bo-loc" class="an-truc-quan">Bộ lọc ngân hàng câu hỏi</h2>
        <form method="get" action="{{ route('giang-vien.cau-hoi.index') }}" class="form-bo-loc-ngan-hang">
            <div class="luoi-bo-loc">
                <div class="nhom-truong">
                    <label for="loc-hoc-phan">Học phần</label>
                    <select id="loc-hoc-phan" name="hoc_phan_id" class="o-nhap" data-loc-hoc-phan>
                        <option value="">Tất cả học phần</option>
                        @foreach ($dsHocPhan as $hp)
                            <option value="{{ $hp->id }}" @selected($boLoc['hoc_phan_id'] === $hp->id)>
                                {{ $hp->ma_hp }} - {{ $hp->ten }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="nhom-truong">
                    <label for="loc-chuong">Chương</label>
                    <select id="loc-chuong" name="chuong_id" class="o-nhap" data-loc-chuong>
                        <option value="">Tất cả chương</option>
                        @foreach ($dsHocPhan as $hp)
                            @foreach ($hp->chuongs as $ch)
                                <option
                                    value="{{ $ch->id }}"
                                    data-hoc-phan-id="{{ $hp->id }}"
                                    @selected($boLoc['chuong_id'] === $ch->id)
                                >
                                    {{ $hp->ma_hp }} - {{ $ch->tenHienThi() }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                </div>

                <div class="nhom-truong">
                    <label for="loc-muc-do">Mức độ</label>
                    <select id="loc-muc-do" name="muc_do" class="o-nhap">
                        <option value="">Tất cả mức độ</option>
                        <option value="nhan_biet" @selected($boLoc['muc_do'] === 'nhan_biet')>Nhận biết</option>
                        <option value="thong_hieu" @selected($boLoc['muc_do'] === 'thong_hieu')>Thông hiểu</option>
                        <option value="van_dung" @selected($boLoc['muc_do'] === 'van_dung')>Vận dụng</option>
                    </select>
                </div>

                <div class="nhom-truong">
                    <label for="loc-loai">Loại câu hỏi</label>
                    <select id="loc-loai" name="loai" class="o-nhap">
                        <option value="">Tất cả loại</option>
                        <option value="mot_dap_an" @selected($boLoc['loai'] === 'mot_dap_an')>Một đáp án</option>
                        <option value="nhieu_dap_an" @selected($boLoc['loai'] === 'nhieu_dap_an')>Nhiều đáp án</option>
                    </select>
                </div>

                <div class="nhom-truong">
                    <label for="loc-sap-xep">Sắp xếp</label>
                    <select id="loc-sap-xep" name="sap_xep" class="o-nhap">
                        <option value="moi_nhat" @selected(($boLoc['sap_xep'] ?? 'moi_nhat') === 'moi_nhat')>Mới nhất trước</option>
                        <option value="cu_nhat" @selected(($boLoc['sap_xep'] ?? '') === 'cu_nhat')>Cũ nhất trước</option>
                        <option value="muc_do_tang" @selected(($boLoc['sap_xep'] ?? '') === 'muc_do_tang')>Mức độ: Dễ đến Khó</option>
                        <option value="muc_do_giam" @selected(($boLoc['sap_xep'] ?? '') === 'muc_do_giam')>Mức độ: Khó đến Dễ</option>
                    </select>
                </div>

                <div class="nhom-truong">
                    <label for="loc-tu-khoa">Từ khóa</label>
                    <input id="loc-tu-khoa" name="q" type="search" value="{{ $boLoc['q'] }}" placeholder="Tìm có dấu hoặc không dấu..." class="o-nhap">
                </div>
            </div>

            <div class="hang-nut-bo-loc">
                <div class="cum-nut-loc">
                    <button type="submit" class="nut-chinh-cam">Lọc &amp; Sắp xếp</button>
                    <a href="{{ route('giang-vien.cau-hoi.index') }}" class="nut-phu-nho">Đặt lại</a>
                </div>
            </div>
        </form>

        @if ($dsCauHoi->isEmpty())
            <div class="hop-trong">Chưa có câu hỏi nào phù hợp với điều kiện lọc hiện tại.</div>
        @else
            <div class="khung-bang-responsive">
                <table class="bang-du-lieu bang-co-ke">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Học phần / Chương</th>
                            <th>Nội dung câu hỏi &amp; Phương án</th>
                            <th>Phân loại</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dsCauHoi as $cauHoi)
                            <tr>
                                <td>#{{ $cauHoi->id }}</td>
                                <td>
                                    <strong>{{ $cauHoi->chuong?->hocPhan?->ma_hp ?? '-' }}</strong>
                                    <div class="chu-thich-nho">
                                        @if ($cauHoi->chuong)
                                            {{ $cauHoi->chuong->tenHienThi() }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="noi-dung-cau-bang">{{ $cauHoi->noi_dung }}</div>
                                    <ul class="ds-lua-chon-nho">
                                        @foreach ($cauHoi->luaChons as $idx => $lc)
                                            <li class="{{ $lc->la_dap_an ? 'dap-an-dung-nho' : '' }}">
                                                <span class="ky-tu-lc">{{ chr(65 + $idx) }}.</span>
                                                <span>{{ $lc->noi_dung }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    <div class="cum-nhan-nho">
                                        <span class="nhan-phan-loai">{{ $cauHoi->tenMucDo() }}</span>
                                        <span class="nhan-phan-loai nhan-phan-loai--phu">{{ $cauHoi->tenLoai() }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="cum-nut-bang">
                                        <a href="{{ route('giang-vien.cau-hoi.edit', $cauHoi->id) }}" class="nut-phu-nho">Sửa</a>
                                        <form
                                            method="post"
                                            action="{{ route('giang-vien.cau-hoi.destroy', $cauHoi->id) }}"
                                            data-xac-nhan="Bạn chắc chắn muốn xoá câu hỏi #{{ $cauHoi->id }} khỏi ngân hàng?"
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
                {{ $dsCauHoi->links() }}
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/giang-vien.js') }}?v={{ filemtime(public_path('js/giang-vien.js')) }}" defer></script>
@endpush
