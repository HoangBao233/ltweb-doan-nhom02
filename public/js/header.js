/* public/js/header.js — Tương tác & Chuyển động mượt ClassQuiz thuần JS (Tuân thủ CSP, 0 inline JS) */
document.documentElement.classList.add('js');
if (!('CSSViewTransitionRule' in window && 'onpagereveal' in window)) {
    document.documentElement.classList.add('khong-view-transition');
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
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', khoiTaoGiaoDienMuot);
} else {
    khoiTaoGiaoDienMuot();
}
