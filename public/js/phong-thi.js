/* public/js/phong-thi.js — Đồng hồ đếm ngược máy chủ, tự lưu fetch POST + offline localStorage & giám sát rời tab */
(function () {
    const phongThi = document.getElementById('phong-thi-truc-tuyen');
    const formNopBai = document.getElementById('form-nop-bai');
    if (!phongThi || !formNopBai) return;

    const baiLamId = phongThi.getAttribute('data-bai-lam-id') || '';
    const urlLuu = phongThi.getAttribute('data-url-luu') || '';
    let conLaiGiay = parseInt(phongThi.getAttribute('data-con-lai-giay') || '0', 10);
    if (Number.isNaN(conLaiGiay) || conLaiGiay < 0) conLaiGiay = 0;

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

    const elDongHo = document.getElementById('dong-ho-thi');
    const elTrangThaiLuu = document.getElementById('trang-thai-luu');
    const elTienDo = document.getElementById('tien-do-tra-loi');
    const elSoLanRoi = document.getElementById('so-lan-roi-trang');
    const hopXacNhan = document.getElementById('hop-xac-nhan-nop');
    const elTomTatNop = document.getElementById('tom-tat-xac-nhan-nop');
    const nutMoNopTop = document.getElementById('nut-mo-xac-nhan-nop');
    const nutMoNopBen = document.getElementById('nut-nop-bai-ben');
    const nutHuyNop = document.getElementById('nut-huy-nop');

    const KHOA_HANG_DOI = `classquiz.hangDoiBaiLam.${baiLamId}`;
    const tongSoCau = document.querySelectorAll('[data-cau-hoi-card]').length;
    const mocKetThuc = Date.now() + conLaiGiay * 1000;

    let dangNopBai = false;
    let soLanRoiChuaGui = 0;
    let dangDongBo = false;

    function dinhDangThoiGian(giay) {
        const tong = Math.max(0, Math.floor(giay));
        const gio = Math.floor(tong / 3600);
        const phut = Math.floor((tong % 3600) / 60);
        const giayLe = tong % 60;
        const pad = (n) => String(n).padStart(2, '0');
        return gio > 0 ? `${pad(gio)}:${pad(phut)}:${pad(giayLe)}` : `${pad(phut)}:${pad(giayLe)}`;
    }

    function capNhatTrangThaiLuu(noiDung, lop = '') {
        if (!elTrangThaiLuu) return;
        elTrangThaiLuu.textContent = noiDung;
        elTrangThaiLuu.classList.remove('dang-luu', 'mat-mang');
        if (lop) elTrangThaiLuu.classList.add(lop);
    }

    function docHangDoi() {
        try {
            const raw = localStorage.getItem(KHOA_HANG_DOI);
            const parsed = raw ? JSON.parse(raw) : {};
            return parsed && typeof parsed === 'object' ? parsed : {};
        } catch {
            return {};
        }
    }

    function ghiHangDoi(obj) {
        try {
            if (!obj || Object.keys(obj).length === 0) {
                localStorage.removeItem(KHOA_HANG_DOI);
            } else {
                localStorage.setItem(KHOA_HANG_DOI, JSON.stringify(obj));
            }
        } catch {
            // Bỏ qua nếu trình duyệt chặn localStorage
        }
    }

    function layDanhSachDaChonTheoCau(chiTietId) {
        const inputs = formNopBai.querySelectorAll(
            `[data-chon-dap-an][data-chi-tiet-id="${chiTietId}"]:checked`
        );
        return Array.from(inputs)
            .map((el) => parseInt(el.value, 10))
            .filter((n) => !Number.isNaN(n));
    }

    function capNhatTienDoVaBangCau() {
        let soCauDaLam = 0;
        document.querySelectorAll('[data-cau-hoi-card]').forEach((card) => {
            const ctId = card.getAttribute('data-chi-tiet-id');
            const daChon = layDanhSachDaChonTheoCau(ctId).length > 0;
            if (daChon) soCauDaLam++;
            const oNav = document.querySelector(`[data-nav-cau="${ctId}"]`);
            if (oNav) oNav.classList.toggle('da-lam', daChon);
        });

        if (elTienDo) {
            elTienDo.textContent = `${soCauDaLam} / ${tongSoCau} câu`;
        }
        return soCauDaLam;
    }

    async function guiLuuLenMayChu(payload) {
        const res = await fetch(urlLuu, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(payload),
        });

        const data = await res.json().catch(() => ({}));
        if (res.status === 409 && data.chuyen_huong) {
            dangNopBai = true;
            ghiHangDoi({});
            window.location.href = data.chuyen_huong;
            return null;
        }
        if (!res.ok || !data.ok) {
            throw new Error('Luu that bai');
        }
        return data;
    }

    async function dongBoHangDoi() {
        if (dangDongBo || !urlLuu) return;
        const hangDoi = docHangDoi();
        const danhSach = Object.keys(hangDoi).map((chiTietId) => ({
            chi_tiet_id: parseInt(chiTietId, 10),
            lua_chon_ids: hangDoi[chiTietId],
        }));

        if (danhSach.length === 0 && soLanRoiChuaGui === 0) return;

        dangDongBo = true;
        capNhatTrangThaiLuu('Đang đồng bộ...', 'dang-luu');

        const roiGuiLanNay = soLanRoiChuaGui;
        try {
            const data = await guiLuuLenMayChu({
                danh_sach: danhSach,
                so_lan_roi_trang_them: roiGuiLanNay,
            });
            if (data) {
                ghiHangDoi({});
                soLanRoiChuaGui = Math.max(0, soLanRoiChuaGui - roiGuiLanNay);
                if (elSoLanRoi && typeof data.so_lan_roi_trang === 'number') {
                    elSoLanRoi.textContent = String(data.so_lan_roi_trang);
                }
                capNhatTrangThaiLuu(`Đã lưu lúc ${data.da_luu_luc}`);
            }
        } catch {
            capNhatTrangThaiLuu('Mất kết nối - đã lưu tạm trên máy', 'mat-mang');
        } finally {
            dangDongBo = false;
        }
    }

    // Khôi phục tạm đáp án nếu vừa tải lại trang sau khi rớt mạng
    const hangDoiKhoiPhuc = docHangDoi();
    Object.keys(hangDoiKhoiPhuc).forEach((ctId) => {
        const dsIds = Array.isArray(hangDoiKhoiPhuc[ctId]) ? hangDoiKhoiPhuc[ctId] : [];
        formNopBai.querySelectorAll(`[data-chon-dap-an][data-chi-tiet-id="${ctId}"]`).forEach((input) => {
            input.checked = dsIds.includes(parseInt(input.value, 10));
        });
    });
    capNhatTienDoVaBangCau();
    if (Object.keys(hangDoiKhoiPhuc).length > 0 && navigator.onLine) {
        dongBoHangDoi();
    }

    formNopBai.addEventListener('change', (e) => {
        const input = e.target.closest('[data-chon-dap-an]');
        if (!input) return;

        const ctId = input.getAttribute('data-chi-tiet-id');
        if (!ctId) return;

        const luaChonIds = layDanhSachDaChonTheoCau(ctId);
        capNhatTienDoVaBangCau();

        const hangDoi = docHangDoi();
        hangDoi[ctId] = luaChonIds;
        ghiHangDoi(hangDoi);

        capNhatTrangThaiLuu('Đang lưu...', 'dang-luu');

        const roiGui = soLanRoiChuaGui;
        guiLuuLenMayChu({
            chi_tiet_id: parseInt(ctId, 10),
            lua_chon_ids: luaChonIds,
            so_lan_roi_trang_them: roiGui,
        })
            .then((data) => {
                if (!data) return;
                const moiNhat = docHangDoi();
                delete moiNhat[ctId];
                ghiHangDoi(moiNhat);
                soLanRoiChuaGui = Math.max(0, soLanRoiChuaGui - roiGui);
                capNhatTrangThaiLuu(`Đã lưu lúc ${data.da_luu_luc}`);
            })
            .catch(() => {
                capNhatTrangThaiLuu('Mất kết nối - đã lưu tạm trên máy', 'mat-mang');
            });
    });

    window.addEventListener('online', () => {
        dongBoHangDoi();
    });

    document.addEventListener('visibilitychange', () => {
        if (dangNopBai) return;
        if (document.visibilityState === 'hidden') {
            soLanRoiChuaGui += 1;
            if (elSoLanRoi) {
                const hienTai = parseInt(elSoLanRoi.textContent || '0', 10) || 0;
                elSoLanRoi.textContent = String(hienTai + 1);
            }
        } else if (document.visibilityState === 'visible' && soLanRoiChuaGui > 0) {
            dongBoHangDoi();
        }
    });

    function moHopXacNhan() {
        const daTraLoi = capNhatTienDoVaBangCau();
        if (elTomTatNop) {
            elTomTatNop.innerHTML =
                `Bạn đã trả lời <strong>${daTraLoi}</strong> trên tổng số <strong>${tongSoCau}</strong> câu hỏi.` +
                (daTraLoi < tongSoCau ? ' Vẫn còn câu chưa trả lời.' : '');
        }
        if (hopXacNhan && typeof hopXacNhan.showModal === 'function') {
            hopXacNhan.showModal();
        } else {
            dangNopBai = true;
            ghiHangDoi({});
            formNopBai.submit();
        }
    }

    if (nutMoNopTop) nutMoNopTop.addEventListener('click', moHopXacNhan);
    if (nutMoNopBen) nutMoNopBen.addEventListener('click', moHopXacNhan);
    if (nutHuyNop && hopXacNhan) {
        nutHuyNop.addEventListener('click', () => hopXacNhan.close());
    }

    formNopBai.addEventListener('submit', () => {
        dangNopBai = true;
        ghiHangDoi({});
    });

    // Đồng hồ đếm ngược trên trình duyệt (máy chủ vẫn giữ quyền quyết định cuối)
    function capNhatDongHo() {
        if (!elDongHo) return;
        const conLai = Math.max(0, Math.ceil((mocKetThuc - Date.now()) / 1000));
        elDongHo.textContent = dinhDangThoiGian(conLai);

        const hopDongHo = elDongHo.closest('.dong-ho-dem-nguoc');
        if (hopDongHo) {
            hopDongHo.classList.toggle('canh-bao', conLai <= 300 && conLai > 60);
            hopDongHo.classList.toggle('nguy-hiem', conLai <= 60);
        }

        if (conLai <= 0 && !dangNopBai) {
            clearInterval(boDem);
            dangNopBai = true;
            ghiHangDoi({});
            formNopBai.submit();
        }
    }

    capNhatDongHo();
    const boDem = setInterval(capNhatDongHo, 1000);
})();
