/* public/js/header.js — Tương tác Header ClassQuiz thuần JavaScript (Tuân thủ CSP, 0 inline JS) */
document.documentElement.classList.add('js');

function khoiTaoHeader() {
    const tatCaDropdown = document.querySelectorAll('[data-dropdown]');
    const hopTimHeader = document.getElementById('hop-tim-header');
    const nutMoTimKiem = document.getElementById('nut-mo-tim-kiem');
    const oTimKiemHeader = document.getElementById('o-tim-kiem-header');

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

    if (nutMoTimKiem && hopTimHeader && oTimKiemHeader) {
        nutMoTimKiem.addEventListener('click', (e) => {
            e.stopPropagation();
            dongTatCaDropdown();
            const dangMo = hopTimHeader.classList.toggle('mo');
            nutMoTimKiem.setAttribute('aria-expanded', dangMo ? 'true' : 'false');
            if (dangMo) {
                oTimKiemHeader.focus();
                oTimKiemHeader.select();
            }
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
            hopTimHeader.classList.remove('mo');
            nutMoTimKiem.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            dongTatCaDropdown();
            if (hopTimHeader && nutMoTimKiem && hopTimHeader.classList.contains('mo')) {
                hopTimHeader.classList.remove('mo');
                nutMoTimKiem.setAttribute('aria-expanded', 'false');
                nutMoTimKiem.focus();
            }
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', khoiTaoHeader);
} else {
    khoiTaoHeader();
}
