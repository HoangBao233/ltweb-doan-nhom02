@php
    $chuongHienTaiId = $chuongHienTaiId ?? null;
@endphp

{{-- Menu bên trái sát mép màn hình (đồng bộ cho mọi trang trong học phần) --}}
<aside id="thanh-ben-mon" class="thanh-ben-mon" aria-label="Menu môn học">
    <div class="thanh-ben-mon__ben-trong">
        <button
            type="button"
            id="nut-an-thanh-ben"
            class="nut-cong-cu-mon nut-cong-cu-mon--thanh-ben"
            title="Thu gọn hoặc mở rộng menu bên trái"
            aria-label="Thu gọn hoặc mở rộng menu bên trái"
            aria-expanded="true"
            aria-controls="thanh-ben-noi-dung"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="16" rx="3" />
                <line x1="9" y1="4" x2="9" y2="20" />
            </svg>
        </button>

        <div id="thanh-ben-noi-dung" class="thanh-ben-mon__noi-dung">
            <div class="thanh-ben-mon__dau">
            <h2 class="thanh-ben-mon__ten" title="{{ $hocPhan->ten }}">
                <a href="{{ route('hoc-phan.chi-tiet', $hocPhan->slug) }}" @if ($muc === 'tat-ca') aria-current="page" @endif>
                    {{ $hocPhan->ten }}
                </a>
            </h2>
            <div class="thanh-ben-mon__cong-cu">
                <button
                    type="button"
                    id="nut-thu-gon-tat-ca"
                    class="nut-cong-cu-mon"
                    title="Mở rộng hoặc thu gọn các mục"
                    aria-label="Mở rộng hoặc thu gọn các mục"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m7 6 5 5 5-5" />
                        <path d="m7 13 5 5 5-5" />
                    </svg>
                </button>
            </div>
        </div>

        <nav class="cay-menu-mon" aria-label="Danh mục trong học phần">
            <ul class="cay-menu-mon__ds">
                {{-- 1. Tài liệu (đã gộp Bài giảng & Tài liệu) --}}
                <li class="nhom-cay-menu {{ ($muc === 'tat-ca' || $muc === 'tai-lieu') ? 'mo' : '' }}" data-cay-nhom="tai-lieu">
                    <div class="nhom-cay-menu__hang">
                        <button
                            type="button"
                            class="nhom-cay-menu__mui-ten"
                            data-cay-toggle
                            aria-expanded="{{ ($muc === 'tat-ca' || $muc === 'tai-lieu') ? 'true' : 'false' }}"
                            aria-label="Đóng mở mục con Tài liệu"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                        <a
                            href="{{ route('hoc-phan.chi-tiet', ['slug' => $hocPhan->slug, 'muc' => 'tai-lieu']) }}"
                            class="nhom-cay-menu__lien-ket {{ $muc === 'tai-lieu' && $chuongHienTaiId === null ? 'dang-chon' : '' }}"
                            @if ($muc === 'tai-lieu' && $chuongHienTaiId === null) aria-current="page" @endif
                        >
                            Tài liệu
                        </a>
                    </div>

                    <ul class="nhom-cay-menu__con">
                        @forelse ($hocPhan->chuongs as $chuongMuc)
                            @php
                                $dangXemChuong = $chuongHienTaiId === $chuongMuc->id;
                            @endphp
                            <li>
                                <a
                                    href="{{ route('hoc-phan.chuong', ['slug' => $hocPhan->slug, 'thuTu' => $chuongMuc->thu_tu]) }}"
                                    class="nhom-cay-menu__muc-con {{ $dangXemChuong ? 'dang-chon' : '' }}"
                                    title="{{ $chuongMuc->tenHienThi() }}"
                                    @if ($dangXemChuong) aria-current="page" @endif
                                >
                                    {{ $chuongMuc->tenHienThi() }}
                                </a>
                            </li>
                        @empty
                            <li class="nhom-cay-menu__trong">Chưa có mục tài liệu</li>
                        @endforelse
                    </ul>
                </li>

                {{-- 2. Bài kiểm tra --}}
                <li class="nhom-cay-menu {{ $muc === 'bai-kiem-tra' ? 'mo' : '' }}" data-cay-nhom="bai-kiem-tra">
                    <div class="nhom-cay-menu__hang">
                        <button
                            type="button"
                            class="nhom-cay-menu__mui-ten"
                            data-cay-toggle
                            aria-expanded="{{ $muc === 'bai-kiem-tra' ? 'true' : 'false' }}"
                            aria-label="Đóng mở mục con Bài kiểm tra"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                        <a
                            href="{{ route('hoc-phan.chi-tiet', ['slug' => $hocPhan->slug, 'muc' => 'bai-kiem-tra']) }}"
                            class="nhom-cay-menu__lien-ket {{ $muc === 'bai-kiem-tra' ? 'dang-chon' : '' }}"
                            @if ($muc === 'bai-kiem-tra') aria-current="page" @endif
                        >
                            Bài kiểm tra
                        </a>
                    </div>

                    <ul class="nhom-cay-menu__con">
                        @forelse ($dsBaiKT as $bkt)
                            <li>
                                @if ($bkt->dangMo())
                                    <a
                                        href="{{ route('bai-kiem-tra.hien-thi', $bkt->id) }}"
                                        class="nhom-cay-menu__muc-con {{ request()->routeIs('bai-kiem-tra.*') ? 'dang-chon' : '' }}"
                                        title="{{ $bkt->tieu_de }}"
                                    >
                                        {{ $bkt->tieu_de }}
                                    </a>
                                @else
                                    <a
                                        href="{{ route('hoc-phan.chi-tiet', ['slug' => $hocPhan->slug, 'muc' => 'bai-kiem-tra']) }}#bkt-{{ $bkt->id }}"
                                        class="nhom-cay-menu__muc-con"
                                        title="{{ $bkt->tieu_de }} ({{ $bkt->chuaMo() ? 'Chưa đến giờ thi' : 'Đã hết giờ thi' }})"
                                    >
                                        {{ $bkt->tieu_de }} ({{ $bkt->chuaMo() ? 'Chưa mở' : 'Đã đóng' }})
                                    </a>
                                @endif
                            </li>
                        @empty
                            <li class="nhom-cay-menu__trong">Chưa có bài kiểm tra</li>
                        @endforelse
                    </ul>
                </li>

                {{-- 3. Điểm số --}}
                <li class="nhom-cay-menu {{ $muc === 'diem-so' ? 'mo' : '' }}" data-cay-nhom="diem-so">
                    <div class="nhom-cay-menu__hang">
                        <button
                            type="button"
                            class="nhom-cay-menu__mui-ten"
                            data-cay-toggle
                            aria-expanded="{{ $muc === 'diem-so' ? 'true' : 'false' }}"
                            aria-label="Đóng mở mục con Điểm số"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                        <a
                            href="{{ route('hoc-phan.chi-tiet', ['slug' => $hocPhan->slug, 'muc' => 'diem-so']) }}"
                            class="nhom-cay-menu__lien-ket {{ $muc === 'diem-so' ? 'dang-chon' : '' }}"
                            @if ($muc === 'diem-so') aria-current="page" @endif
                        >
                            Điểm số
                        </a>
                    </div>

                    <ul class="nhom-cay-menu__con">
                        <li>
                            <a
                                href="{{ $muc === 'tat-ca' ? '#muc-diem-so' : route('hoc-phan.chi-tiet', ['slug' => $hocPhan->slug, 'muc' => 'diem-so']) }}"
                                class="nhom-cay-menu__muc-con"
                            >
                                Bảng điểm &amp; kết quả
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        </div>
    </div>
</aside>
