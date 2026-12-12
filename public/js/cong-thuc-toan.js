/* public/js/cong-thuc-toan.js — Hiển thị công thức toán KaTeX nội bộ (tuân thủ CSP, chống XSS) */
(function () {
    const CAU_HINH_KATEX = {
        delimiters: [
            { left: '$$', right: '$$', display: true },
            { left: '\\[', right: '\\]', display: true },
            { left: '$', right: '$', display: false },
            { left: '\\(', right: '\\)', display: false },
        ],
        output: 'html',
        throwOnError: true,
        errorCallback: () => {},
        strict: false,
        ignoredTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code'],
    };

    const BO_CHON_MUC_TIEU = [
        '.the-cau-hoi-thi__noi-dung',
        '.lua-chon-thi__chu',
        '.giai-thich-cau-hoi',
        '.noi-dung-cau-bang',
        '.ds-lua-chon-nho',
        '.noi-dung-bai-giang',
        '.the-phan-tich-cau__noi-dung',
        '.hop-phuong-an-nhieu',
        '[data-katex-render]',
    ].join(', ');

    function renderPhanTu(el) {
        if (!el || typeof window.renderMathInElement !== 'function') {
            return;
        }
        window.renderMathInElement(el, CAU_HINH_KATEX);
    }

    function renderTatCaTrongTrang() {
        if (typeof window.renderMathInElement !== 'function') {
            return;
        }
        document.querySelectorAll(BO_CHON_MUC_TIEU).forEach((el) => {
            renderPhanTu(el);
        });
    }

    function ganXemTruocCongThuc() {
        const dsNguon = document.querySelectorAll('[data-katex-nguon]');
        if (dsNguon.length === 0) {
            return;
        }

        dsNguon.forEach((input) => {
            const tenDich = input.getAttribute('data-katex-nguon');
            const hopXemTruoc = tenDich
                ? document.querySelector(`[data-katex-xem-truoc="${tenDich}"]`)
                : null;
            if (!hopXemTruoc) {
                return;
            }

            const noiDungHienThi = hopXemTruoc.querySelector('[data-katex-noi-dung]') || hopXemTruoc;

            const capNhat = () => {
                const giaTri = input.value.trim();
                if (giaTri === '' || !/(\$\$?.+?\$\$?|\\\(.+?\\\)|\\\[.+?\\\])/s.test(giaTri)) {
                    hopXemTruoc.hidden = true;
                    noiDungHienThi.textContent = '';
                    return;
                }
                hopXemTruoc.hidden = false;
                noiDungHienThi.textContent = giaTri;
                renderPhanTu(noiDungHienThi);
            };

            input.addEventListener('input', capNhat);
            capNhat();
        });
    }

    window.ClassQuizKaTeX = {
        renderPhanTu,
        renderTatCaTrongTrang,
    };

    document.addEventListener('DOMContentLoaded', () => {
        renderTatCaTrongTrang();
        ganXemTruocCongThuc();
    });
})();
