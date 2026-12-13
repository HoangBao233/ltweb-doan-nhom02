/* public/js/header.js — Tương tác & Chuyển động mượt ClassQuiz thuần JS (Tuân thủ CSP, 0 inline JS) */
document.documentElement.classList.add('js');
if (!('CSSViewTransitionRule' in window && 'onpagereveal' in window)) {
    document.documentElement.classList.add('khong-view-transition');
}

// Tự động xóa tham số ?i=1..3 (bước kiểm tra cookie __test chống bot của hosting InfinityFree) khỏi thanh địa chỉ
try {
    if (window.history && typeof window.history.replaceState === 'function' && window.location.search) {
        const urlHienTai = new URL(window.location.href);
        if (/^[1-3]$/.test(urlHienTai.searchParams.get('i') || '')) {
            urlHienTai.searchParams.delete('i');
            const duongDanSach = urlHienTai.pathname + (urlHienTai.search || '') + (urlHienTai.hash || '');
            window.history.replaceState(window.history.state, '', duongDanSach);
        }
    }
} catch {
    // Bỏ qua nếu môi trường không hỗ trợ URL API
}

function khoiTaoGiaoDienMuot() {
    const truyVanGiamChuyenDong = window.matchMedia('(prefers-reduced-motion: reduce)');
    const header = document.querySelector('.header-eduquiz');
    const tatCaDropdown = document.querySelectorAll('[data-dropdown]');
    const hopTimHeader = document.getElementById('hop-tim-header');
    const nutMoTimKiem = document.getElementById('nut-mo-tim-kiem');
    const oTimKiemHeader = document.getElementById('o-tim-kiem-header');

    let idKhungCuon = 0;
    let henGioNhanManh = 0;
    let trangThaiCuonTruoc = null;

    function huyCuonMuot() {
        if (idKhungCuon) {
            cancelAnimationFrame(idKhungCuon);
            idKhungCuon = 0;
        }
    }

    function cuonDenViTriMuot(dichY, khiXong = null) {
        const viTriToiDa = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
        const diemCuoi = Math.max(0, Math.min(dichY, viTriToiDa));

        if (truyVanGiamChuyenDong.matches) {
            huyCuonMuot();
            window.scrollTo({ top: diemCuoi, behavior: 'auto' });
            if (khiXong) khiXong();
            return;
        }

        huyCuonMuot();
        const diemDau = window.scrollY;
        const khoangCach = diemCuoi - diemDau;

        if (Math.abs(khoangCach) < 2) {
            window.scrollTo({ top: diemCuoi, behavior: 'instant' });
            if (khiXong) khiXong();
            return;
        }

        const thoiLuong = Math.min(720, Math.max(420, Math.abs(khoangCach) * 0.65));
        const mocBatDau = performance.now();

        function buocCuon(thoiGianHienTai) {
            const tienDo = Math.min(1, (thoiGianHienTai - mocBatDau) / thoiLuong);
            const heSoMuot = 1 - Math.pow(1 - tienDo, 4);
            window.scrollTo({
                top: diemDau + khoangCach * heSoMuot,
                behavior: 'instant',
            });

            if (tienDo < 1) {
                idKhungCuon = requestAnimationFrame(buocCuon);
            } else {
                idKhungCuon = 0;
                if (khiXong) khiXong();
            }
        }

        idKhungCuon = requestAnimationFrame(buocCuon);
    }

    function nhanManhDiemDen(phanTu) {
        const mucTieuHieuUng = phanTu.querySelector('h2, h1') || phanTu;
        if (henGioNhanManh) {
            clearTimeout(henGioNhanManh);
        }
        document.querySelectorAll('.vua-cuon-den').forEach((el) => el.classList.remove('vua-cuon-den'));
        mucTieuHieuUng.classList.add('vua-cuon-den');
        henGioNhanManh = setTimeout(() => {
            mucTieuHieuUng.classList.remove('vua-cuon-den');
            henGioNhanManh = 0;
        }, 980);
    }

    function capNhatHeaderCuon() {
        if (!header) return;
        const dangCuonXuong = window.scrollY > 8;
        if (dangCuonXuong !== trangThaiCuonTruoc) {
            trangThaiCuonTruoc = dangCuonXuong;
            header.classList.toggle('cuon-xuong', dangCuonXuong);
        }
    }

    function dongTatCaDropdown(truPhanTu = null) {
        tatCaDropdown.forEach((hop) => {
            if (hop !== truPhanTu) {
                hop.classList.remove('mo');
                const nut = hop.querySelector('[data-dropdown-toggle]');
                if (nut) {
                    nut.setAttribute('aria-expanded', 'false');
                }
            }
        });
    }

    function datTrangThaiTimKiem(dangMo) {
        if (!hopTimHeader || !nutMoTimKiem) return;
        hopTimHeader.classList.toggle('mo', dangMo);
        nutMoTimKiem.setAttribute('aria-expanded', dangMo ? 'true' : 'false');
        if (dangMo && oTimKiemHeader) {
            requestAnimationFrame(() => {
                oTimKiemHeader.focus({ preventScroll: true });
                oTimKiemHeader.select();
            });
        }
    }

    if (nutMoTimKiem && hopTimHeader && oTimKiemHeader) {
        nutMoTimKiem.addEventListener('click', (e) => {
            e.stopPropagation();
            dongTatCaDropdown();
            const seMo = !hopTimHeader.classList.contains('mo');
            datTrangThaiTimKiem(seMo);
        });
    }

    tatCaDropdown.forEach((hop) => {
        const nut = hop.querySelector('[data-dropdown-toggle]');
        if (!nut) return;

        nut.addEventListener('click', (e) => {
            e.stopPropagation();
            const seMo = !hop.classList.contains('mo');
            dongTatCaDropdown(hop);
            hop.classList.toggle('mo', seMo);
            nut.setAttribute('aria-expanded', seMo ? 'true' : 'false');
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-dropdown]')) {
            dongTatCaDropdown();
        }
        if (
            hopTimHeader &&
            nutMoTimKiem &&
            oTimKiemHeader &&
            hopTimHeader.classList.contains('mo') &&
            !e.target.closest('#hop-tim-header') &&
            oTimKiemHeader.value.trim() === ''
        ) {
            datTrangThaiTimKiem(false);
        }

        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
            return;
        }

        const lienKet = e.target.closest('a[href]');
        if (!lienKet || lienKet.hasAttribute('download') || lienKet.target) {
            return;
        }

        const rawHref = lienKet.getAttribute('href');
        if (!rawHref || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) {
            return;
        }

        let urlDich;
        try {
            urlDich = new URL(lienKet.href, window.location.href);
        } catch {
            return;
        }

        const cungTrang =
            urlDich.origin === window.location.origin &&
            urlDich.pathname === window.location.pathname &&
            urlDich.search === window.location.search;

        if (!cungTrang) return;

        if (urlDich.hash && urlDich.hash.length > 1) {
            let tenId = '';
            try {
                tenId = decodeURIComponent(urlDich.hash.slice(1));
            } catch {
                return;
            }
            const phanTuDich = document.getElementById(tenId);
            if (phanTuDich) {
                e.preventDefault();
                const chieuCaoHeader = header ? header.offsetHeight : 70;
                const toaDoY = phanTuDich.getBoundingClientRect().top + window.scrollY - chieuCaoHeader - 16;
                if (window.location.hash !== urlDich.hash) {
                    history.pushState(null, '', urlDich.hash);
                }
                cuonDenViTriMuot(toaDoY, () => nhanManhDiemDen(phanTuDich));
            }
            return;
        }

        if (!urlDich.hash && rawHref !== '#') {
            e.preventDefault();
            if (window.location.hash) {
                history.pushState(null, '', urlDich.pathname + urlDich.search);
            }
            cuonDenViTriMuot(0);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            dongTatCaDropdown();
            if (hopTimHeader && nutMoTimKiem && hopTimHeader.classList.contains('mo')) {
                datTrangThaiTimKiem(false);
                nutMoTimKiem.focus();
            }
        }
        if (['ArrowUp', 'ArrowDown', 'PageUp', 'PageDown', 'Home', 'End', ' '].includes(e.key)) {
            huyCuonMuot();
        }
    });

    window.addEventListener('wheel', huyCuonMuot, { passive: true });
    window.addEventListener('touchstart', huyCuonMuot, { passive: true });
    window.addEventListener('scroll', capNhatHeaderCuon, { passive: true });
    window.addEventListener('pagehide', () => {
        huyCuonMuot();
        dongTatCaDropdown();
    });
    capNhatHeaderCuon();

    // Hiệu ứng xuất hiện hiện đại khi lướt tới từng phần trên trang chủ
    const coHeroTrangChu = Boolean(document.querySelector('.gioi-thieu-hero'));
    if (coHeroTrangChu) {
        const footerCot = Array.from(document.querySelectorAll('.chan-trang-toi__luoi > div, .chan-trang-toi__day'));
        footerCot.forEach((el) => {
            if (!el.hasAttribute('data-xuat-hien')) {
                el.setAttribute('data-xuat-hien', 'len');
            }
        });
    }

    const laTrangGioiThieu = Boolean(
        document.querySelector('.trang-tinh--gioi-thieu, .trang-tinh--hieu-ung, .khoi-hoc-phan--tai-lieu-muot')
    );
    const phanTuXuatHien = Array.from(document.querySelectorAll('[data-xuat-hien]'));
    if (phanTuXuatHien.length > 0 && 'IntersectionObserver' in window) {
        phanTuXuatHien.forEach((el) => el.classList.add('cho-xuat-hien'));

        // Ép trình duyệt tính toán trạng thái ẩn ban đầu trước khi quan sát để không bao giờ bị nuốt animation
        void document.body.offsetHeight;

        const buocTreXuatHien = laTrangGioiThieu ? 95 : 85;
        const tranTreXuatHien = laTrangGioiThieu ? 1400 : 340;

        const boQuanSat = new IntersectionObserver(
            (entries) => {
                let thuTuTrongDot = 0;

                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    const mucTieu = entry.target;
                    boQuanSat.unobserve(mucTieu);

                    const doTre = Math.min(thuTuTrongDot * buocTreXuatHien, tranTreXuatHien);
                    thuTuTrongDot += 1;

                    setTimeout(() => {
                        requestAnimationFrame(() => {
                            mucTieu.classList.remove('cho-xuat-hien');
                            mucTieu.classList.add('da-xuat-hien');
                        });
                    }, doTre);
                });
            },
            {
                threshold: laTrangGioiThieu ? 0.02 : 0.1,
                rootMargin: laTrangGioiThieu ? '0px 0px 0px 0px' : '0px 0px -48px 0px',
            }
        );

        requestAnimationFrame(() => {
            phanTuXuatHien.forEach((el) => boQuanSat.observe(el));
        });
    }

    // Tương tác menu bên trái trang học phần (đóng mở cây mục & thu gọn thanh bên mượt)
    const khungHaiCot = document.getElementById('khung-hoc-phan-2-cot');
    const nutAnThanhBen = document.getElementById('nut-an-thanh-ben');
    const nutThuGonTatCa = document.getElementById('nut-thu-gon-tat-ca');
    const cacNhomCay = document.querySelectorAll('[data-cay-nhom]');
    const KHOA_CAY_MENU = 'classquiz.cayMenuMon';

    function luuTrangThaiCay() {
        if (cacNhomCay.length === 0) return;
        const trangThai = {};
        cacNhomCay.forEach((nhom) => {
            const khoa = nhom.getAttribute('data-cay-nhom');
            if (khoa) {
                trangThai[khoa] = nhom.classList.contains('mo');
            }
        });
        try {
            localStorage.setItem(KHOA_CAY_MENU, JSON.stringify(trangThai));
        } catch {
            // Bỏ qua nếu trình duyệt chặn localStorage
        }
    }

    function khoiPhucTrangThaiCay() {
        if (cacNhomCay.length === 0) return;
        let daLuu = null;
        try {
            const raw = localStorage.getItem(KHOA_CAY_MENU);
            if (raw) {
                daLuu = JSON.parse(raw);
            }
        } catch {
            daLuu = null;
        }
        if (!daLuu || typeof daLuu !== 'object') return;

        cacNhomCay.forEach((nhom) => {
            const khoa = nhom.getAttribute('data-cay-nhom');
            if (!khoa || typeof daLuu[khoa] !== 'boolean') return;
            const dangMo = daLuu[khoa];
            nhom.classList.toggle('mo', dangMo);
            const nutMuiTen = nhom.querySelector('[data-cay-toggle]');
            if (nutMuiTen) {
                nutMuiTen.setAttribute('aria-expanded', dangMo ? 'true' : 'false');
            }
        });
    }

    khoiPhucTrangThaiCay();

    cacNhomCay.forEach((nhom) => {
        const nutMuiTen = nhom.querySelector('[data-cay-toggle]');
        if (!nutMuiTen) return;

        nutMuiTen.addEventListener('click', () => {
            const seMo = !nhom.classList.contains('mo');
            nhom.classList.toggle('mo', seMo);
            nutMuiTen.setAttribute('aria-expanded', seMo ? 'true' : 'false');
            luuTrangThaiCay();
        });
    });

    if (nutThuGonTatCa && cacNhomCay.length > 0) {
        nutThuGonTatCa.addEventListener('click', () => {
            const coMucDangMo = Array.from(cacNhomCay).some((nhom) => nhom.classList.contains('mo'));
            const trangThaiMoi = !coMucDangMo;
            cacNhomCay.forEach((nhom) => {
                nhom.classList.toggle('mo', trangThaiMoi);
                const nutMuiTen = nhom.querySelector('[data-cay-toggle]');
                if (nutMuiTen) {
                    nutMuiTen.setAttribute('aria-expanded', trangThaiMoi ? 'true' : 'false');
                }
            });
            luuTrangThaiCay();
        });
    }

    if (khungHaiCot && nutAnThanhBen) {
        const KHOA_THU_GON = 'classquiz.sidebarMonThuGon';
        const noiDungThanhBen = document.getElementById('thanh-ben-noi-dung');

        function apDungTrangThaiThanhBen(thuGon, luu = true) {
            khungHaiCot.classList.toggle('thu-gon', thuGon);
            nutAnThanhBen.setAttribute('aria-expanded', thuGon ? 'false' : 'true');
            if (noiDungThanhBen) {
                noiDungThanhBen.setAttribute('aria-hidden', thuGon ? 'true' : 'false');
            }
            if (luu) {
                try {
                    localStorage.setItem(KHOA_THU_GON, thuGon ? '1' : '0');
                } catch {
                    // Bỏ qua nếu trình duyệt chặn localStorage
                }
            }
        }

        try {
            if (localStorage.getItem(KHOA_THU_GON) === '1') {
                khungHaiCot.classList.add('khong-chuyen-dong');
                apDungTrangThaiThanhBen(true, false);
                void khungHaiCot.offsetWidth;
                khungHaiCot.classList.remove('khong-chuyen-dong');
            }
        } catch {
            // Bỏ qua nếu trình duyệt chặn localStorage
        }

        nutAnThanhBen.addEventListener('click', () => {
            apDungTrangThaiThanhBen(!khungHaiCot.classList.contains('thu-gon'), true);
        });
    }

    document.querySelectorAll('[data-toggle-password]').forEach((nut) => {
        nut.addEventListener('click', () => {
            const idInput = nut.getAttribute('data-toggle-password');
            const oNhap = idInput ? document.getElementById(idInput) : null;
            if (!oNhap) return;
            const dangAn = oNhap.getAttribute('type') === 'password';
            oNhap.setAttribute('type', dangAn ? 'text' : 'password');
            nut.classList.toggle('dang-hien', dangAn);
            nut.setAttribute('aria-pressed', dangAn ? 'true' : 'false');
            nut.setAttribute('aria-label', dangAn ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
            if (!nut.querySelector('svg')) {
                nut.textContent = dangAn ? 'Ẩn' : 'Hiện';
            }
        });
    });

    document.querySelectorAll('[data-preview-avatar]').forEach((input) => {
        input.addEventListener('change', () => {
            const khungId = input.getAttribute('data-preview-avatar');
            const khung = khungId ? document.getElementById(khungId) : null;
            const tep = input.files && input.files[0];
            if (!khung || !tep) return;

            const nhanTen = document.getElementById('ten-tep-anh-chon');
            if (nhanTen) {
                nhanTen.textContent = tep.name;
            }

            const reader = new FileReader();
            reader.onload = (ev) => {
                const ketQua = ev.target ? ev.target.result : '';
                if (typeof ketQua !== 'string' || !ketQua.startsWith('data:image/')) return;
                khung.innerHTML = '';
                const img = document.createElement('img');
                img.src = ketQua;
                img.alt = 'Ảnh đại diện xem trước';
                img.className = 'avatar-ho-so__anh';
                khung.appendChild(img);
            };
            reader.readAsDataURL(tep);
        });
    });

    document.querySelectorAll('.bo-loc-trang-chu select').forEach((chon) => {
        chon.addEventListener('change', () => {
            const form = chon.closest('form');
            if (form) {
                form.submit();
            }
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', khoiTaoGiaoDienMuot);
} else {
    khoiTaoGiaoDienMuot();
}
