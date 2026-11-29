/* public/js/header.js — Tương tác Header IT-EDU thuần JavaScript (Tuân thủ CSP, 0 inline JS) */
document.documentElement.classList.add('js');

function khoiTaoHeader() {
    const nutMoMenu = document.getElementById('nut-mo-menu');
    const dieuHuongChinh = document.getElementById('dieu-huong-chinh');
    const tatCaDropdown = document.querySelectorAll('[data-dropdown]');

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

    if (nutMoMenu && dieuHuongChinh) {
        nutMoMenu.addEventListener('click', () => {
            const dangMo = dieuHuongChinh.classList.toggle('mo');
            nutMoMenu.setAttribute('aria-expanded', dangMo ? 'true' : 'false');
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
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            dongTatCaDropdown();
            if (dieuHuongChinh && dieuHuongChinh.classList.contains('mo')) {
                dieuHuongChinh.classList.remove('mo');
                if (nutMoMenu) {
                    nutMoMenu.setAttribute('aria-expanded', 'false');
                    nutMoMenu.focus();
                }
            }
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', khoiTaoHeader);
} else {
    khoiTaoHeader();
}
