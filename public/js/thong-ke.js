/* public/js/thong-ke.js — Vẽ biểu đồ Phổ điểm & Xu hướng theo ngày trên HTML5 Canvas (0 inline style, 100% tuân thủ CSP) */
(function () {
    const GIAM_CHUYEN_DONG = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const FONT_HE_THONG = 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif';

    function docJsonAnToan(chuoi, macDinh) {
        if (!chuoi) return macDinh;
        try {
            const kq = JSON.parse(chuoi);
            return Array.isArray(kq) ? kq : macDinh;
        } catch {
            return macDinh;
        }
    }

    function veHinhChuNhatBoGoc(ctx, x, y, w, h, r) {
        const banKinh = Math.min(r, w / 2, h / 2);
        if (h <= 0 || w <= 0) return;
        ctx.beginPath();
        ctx.moveTo(x + banKinh, y);
        ctx.lineTo(x + w - banKinh, y);
        ctx.quadraticCurveTo(x + w, y, x + w, y + banKinh);
        ctx.lineTo(x + w, y + h);
        ctx.lineTo(x, y + h);
        ctx.lineTo(x, y + banKinh);
        ctx.quadraticCurveTo(x, y, x + banKinh, y);
        ctx.closePath();
    }

    function veHopTooltip(ctx, width, x, y, dong1, dong2) {
        ctx.save();
        ctx.font = `600 12px ${FONT_HE_THONG}`;
        const w1 = ctx.measureText(dong1).width;
        ctx.font = `500 11.5px ${FONT_HE_THONG}`;
        const w2 = dong2 ? ctx.measureText(dong2).width : 0;

        const padX = 11;
        const padY = 8;
        const boxW = Math.max(w1, w2) + padX * 2;
        const boxH = dong2 ? 44 : 28;

        let bx = x - boxW / 2;
        if (bx < 8) bx = 8;
        if (bx + boxW > width - 8) bx = width - boxW - 8;
        const by = Math.max(6, y - boxH - 10);

        ctx.fillStyle = 'rgba(15, 23, 42, 0.94)';
        ctx.beginPath();
        ctx.roundRect ? ctx.roundRect(bx, by, boxW, boxH, 8) : ctx.rect(bx, by, boxW, boxH);
        ctx.fill();

        ctx.fillStyle = '#f8fafc';
        ctx.textAlign = 'left';
        ctx.textBaseline = 'top';
        ctx.font = `600 12px ${FONT_HE_THONG}`;
        ctx.fillText(dong1, bx + padX, by + padY);

        if (dong2) {
            ctx.fillStyle = '#93c5fd';
            ctx.font = `500 11.5px ${FONT_HE_THONG}`;
            ctx.fillText(dong2, bx + padX, by + padY + 17);
        }
        ctx.restore();
    }

    function khoiTaoBieuDoCot(canvas) {
        const labels = docJsonAnToan(canvas.getAttribute('data-labels'), []);
        const values = docJsonAnToan(canvas.getAttribute('data-values'), []).map((v) => Number(v) || 0);
        const donVi = canvas.getAttribute('data-unit') || 'lượt';
        const bangMau = ['#ef4444', '#f97316', '#3b82f6', '#2563eb', '#16a34a'];

        let chiSoHover = -1;
        let tienDo = GIAM_CHUYEN_DONG ? 1 : 0;
        let vungCot = [];

        function ve() {
            const rect = canvas.getBoundingClientRect();
            const width = Math.max(260, Math.floor(rect.width));
            const height = Math.max(200, Math.floor(rect.height));
            const dpr = window.devicePixelRatio || 1;

            if (canvas.width !== Math.floor(width * dpr) || canvas.height !== Math.floor(height * dpr)) {
                canvas.width = Math.floor(width * dpr);
                canvas.height = Math.floor(height * dpr);
            }

            const ctx = canvas.getContext('2d');
            if (!ctx) return;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            ctx.clearRect(0, 0, width, height);

            const leTrai = 38;
            const lePhai = 16;
            const leTren = 28;
            const leDuoi = 42;
            const vungW = width - leTrai - lePhai;
            const vungH = height - leTren - leDuoi;

            const maxVal = Math.max(4, ...values);
            const soBacY = 4;
            const tranY = Math.ceil(maxVal / soBacY) * soBacY;

            // Lưới ngang
            ctx.font = `500 11.5px ${FONT_HE_THONG}`;
            ctx.textAlign = 'right';
            ctx.textBaseline = 'middle';

            for (let i = 0; i <= soBacY; i++) {
                const giaTriY = (tranY / soBacY) * i;
                const y = leTren + vungH - (i / soBacY) * vungH;

                ctx.strokeStyle = i === 0 ? '#cbd5e1' : '#e2e8f0';
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(leTrai, y);
                ctx.lineTo(width - lePhai, y);
                ctx.stroke();

                ctx.fillStyle = '#64748b';
                ctx.fillText(String(Math.round(giaTriY)), leTrai - 8, y);
            }

            if (labels.length === 0) return;

            const buocX = vungW / labels.length;
            const doRongCot = Math.min(52, Math.max(20, buocX * 0.52));
            vungCot = [];

            labels.forEach((nhan, idx) => {
                const val = values[idx] || 0;
                const chieuCaoCot = (val / tranY) * vungH * tienDo;
                const x = leTrai + idx * buocX + (buocX - doRongCot) / 2;
                const y = leTren + vungH - chieuCaoCot;

                vungCot.push({ x, y: leTren, w: doRongCot, h: vungH, val, nhan, dinhY: y });

                // Đổ bóng nhẹ khi hover
                if (idx === chiSoHover) {
                    ctx.fillStyle = 'rgba(37, 99, 235, 0.07)';
                    ctx.fillRect(leTrai + idx * buocX + 4, leTren, buocX - 8, vungH);
                }

                ctx.fillStyle = bangMau[idx % bangMau.length];
                if (chieuCaoCot > 0.5) {
                    veHinhChuNhatBoGoc(ctx, x, y, doRongCot, chieuCaoCot, 7);
                    ctx.fill();
                }

                // Nhãn số trên đỉnh cột
                if (tienDo > 0.85 && val > 0) {
                    ctx.fillStyle = '#1e293b';
                    ctx.font = `700 12px ${FONT_HE_THONG}`;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'bottom';
                    ctx.fillText(String(val), x + doRongCot / 2, y - 5);
                }

                // Nhãn trục X
                ctx.fillStyle = '#475569';
                ctx.font = `500 11.5px ${FONT_HE_THONG}`;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'top';
                ctx.fillText(nhan, x + doRongCot / 2, leTren + vungH + 11);
            });

            if (chiSoHover >= 0 && vungCot[chiSoHover]) {
                const c = vungCot[chiSoHover];
                const tong = values.reduce((a, b) => a + b, 0);
                const phanTram = tong > 0 ? ((c.val / tong) * 100).toFixed(1) : '0.0';
                veHopTooltip(
                    ctx,
                    width,
                    c.x + c.w / 2,
                    c.dinhY,
                    `Mức ${c.nhan}`,
                    `${c.val} ${donVi} (${phanTram}%)`
                );
            }
        }

        if (!GIAM_CHUYEN_DONG) {
            const batDau = performance.now();
            const thoiLuong = 560;
            function khungHinh(t) {
                const p = Math.min(1, (t - batDau) / thoiLuong);
                tienDo = 1 - Math.pow(1 - p, 3);
                ve();
                if (p < 1) requestAnimationFrame(khungHinh);
            }
            requestAnimationFrame(khungHinh);
        } else {
            ve();
        }

        canvas.addEventListener('mousemove', (e) => {
            const r = canvas.getBoundingClientRect();
            const mx = e.clientX - r.left;
            const my = e.clientY - r.top;
            let moi = -1;
            vungCot.forEach((c, idx) => {
                if (mx >= c.x - 8 && mx <= c.x + c.w + 8 && my >= c.y && my <= c.y + c.h) {
                    moi = idx;
                }
            });
            if (moi !== chiSoHover) {
                chiSoHover = moi;
                ve();
            }
        });

        canvas.addEventListener('mouseleave', () => {
            if (chiSoHover !== -1) {
                chiSoHover = -1;
                ve();
            }
        });

        window.addEventListener('resize', ve, { passive: true });
    }

    function khoiTaoBieuDoKetHop(canvas) {
        const labels = docJsonAnToan(canvas.getAttribute('data-labels'), []);
        const counts = docJsonAnToan(canvas.getAttribute('data-counts'), []).map((v) => Number(v) || 0);
        const averages = docJsonAnToan(canvas.getAttribute('data-averages'), []).map((v) => Number(v) || 0);

        let chiSoHover = -1;
        let tienDo = GIAM_CHUYEN_DONG ? 1 : 0;
        let cacCot = [];

        function ve() {
            const rect = canvas.getBoundingClientRect();
            const width = Math.max(260, Math.floor(rect.width));
            const height = Math.max(200, Math.floor(rect.height));
            const dpr = window.devicePixelRatio || 1;

            if (canvas.width !== Math.floor(width * dpr) || canvas.height !== Math.floor(height * dpr)) {
                canvas.width = Math.floor(width * dpr);
                canvas.height = Math.floor(height * dpr);
            }

            const ctx = canvas.getContext('2d');
            if (!ctx) return;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            ctx.clearRect(0, 0, width, height);

            if (labels.length === 0) {
                ctx.fillStyle = '#64748b';
                ctx.font = `500 13px ${FONT_HE_THONG}`;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText('Chưa có lượt nộp bài nào trong khoảng ngày đã chọn.', width / 2, height / 2);
                return;
            }

            const leTrai = 38;
            const lePhai = 38;
            const leTren = 28;
            const leDuoi = 42;
            const vungW = width - leTrai - lePhai;
            const vungH = height - leTren - leDuoi;

            const maxCount = Math.max(4, ...counts);
            const soBac = 4;
            const tranCount = Math.ceil(maxCount / soBac) * soBac;

            ctx.font = `500 11.5px ${FONT_HE_THONG}`;
            ctx.textBaseline = 'middle';

            for (let i = 0; i <= soBac; i++) {
                const y = leTren + vungH - (i / soBac) * vungH;
                ctx.strokeStyle = i === 0 ? '#cbd5e1' : '#e2e8f0';
                ctx.beginPath();
                ctx.moveTo(leTrai, y);
                ctx.lineTo(width - lePhai, y);
                ctx.stroke();

                // Trục trái: số lượt
                ctx.fillStyle = '#2563eb';
                ctx.textAlign = 'right';
                ctx.fillText(String(Math.round((tranCount / soBac) * i)), leTrai - 8, y);

                // Trục phải: thang điểm 10
                ctx.fillStyle = '#ea580c';
                ctx.textAlign = 'left';
                ctx.fillText(((10 / soBac) * i).toFixed(1), width - lePhai + 8, y);
            }

            const buocX = vungW / labels.length;
            const doRongCot = Math.min(38, Math.max(14, buocX * 0.42));
            cacCot = [];
            const diemDuong = [];

            labels.forEach((nhan, idx) => {
                const soLuot = counts[idx] || 0;
                const diemTb = averages[idx] || 0;
                const chieuCaoCot = (soLuot / tranCount) * vungH * tienDo;
                const tamX = leTrai + idx * buocX + buocX / 2;
                const x = tamX - doRongCot / 2;
                const y = leTren + vungH - chieuCaoCot;
                const yDiem = leTren + vungH - (Math.min(10, Math.max(0, diemTb)) / 10) * vungH * tienDo;

                cacCot.push({ tamX, x, w: doRongCot, yDinh: Math.min(y, yDiem), nhan, soLuot, diemTb });
                diemDuong.push({ x: tamX, y: yDiem });

                if (idx === chiSoHover) {
                    ctx.fillStyle = 'rgba(37, 99, 235, 0.07)';
                    ctx.fillRect(leTrai + idx * buocX + 2, leTren, buocX - 4, vungH);
                }

                ctx.fillStyle = 'rgba(37, 99, 235, 0.85)';
                if (chieuCaoCot > 0.5) {
                    veHinhChuNhatBoGoc(ctx, x, y, doRongCot, chieuCaoCot, 6);
                    ctx.fill();
                }

                ctx.fillStyle = '#475569';
                ctx.font = `500 11.5px ${FONT_HE_THONG}`;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'top';
                ctx.fillText(nhan, tamX, leTren + vungH + 11);
            });

            // Đường điểm trung bình màu cam
            if (diemDuong.length > 0) {
                ctx.strokeStyle = '#f97316';
                ctx.lineWidth = 2.5;
                ctx.beginPath();
                diemDuong.forEach((pt, idx) => {
                    if (idx === 0) ctx.moveTo(pt.x, pt.y);
                    else ctx.lineTo(pt.x, pt.y);
                });
                ctx.stroke();

                diemDuong.forEach((pt, idx) => {
                    ctx.fillStyle = '#ffffff';
                    ctx.strokeStyle = '#ea580c';
                    ctx.lineWidth = 2.4;
                    ctx.beginPath();
                    ctx.arc(pt.x, pt.y, idx === chiSoHover ? 5.5 : 4, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.stroke();
                });
            }

            if (chiSoHover >= 0 && cacCot[chiSoHover]) {
                const c = cacCot[chiSoHover];
                veHopTooltip(
                    ctx,
                    width,
                    c.tamX,
                    c.yDinh,
                    `Ngày ${c.nhan}: ${c.soLuot} lượt nộp`,
                    `Điểm trung bình: ${c.diemTb.toFixed(2)} / 10`
                );
            }
        }

        if (!GIAM_CHUYEN_DONG) {
            const batDau = performance.now();
            const thoiLuong = 600;
            function khungHinh(t) {
                const p = Math.min(1, (t - batDau) / thoiLuong);
                tienDo = 1 - Math.pow(1 - p, 3);
                ve();
                if (p < 1) requestAnimationFrame(khungHinh);
            }
            requestAnimationFrame(khungHinh);
        } else {
            ve();
        }

        canvas.addEventListener('mousemove', (e) => {
            const r = canvas.getBoundingClientRect();
            const mx = e.clientX - r.left;
            let moi = -1;
            let khoangCachMin = Infinity;
            cacCot.forEach((c, idx) => {
                const kc = Math.abs(mx - c.tamX);
                if (kc < Math.max(24, c.w) && kc < khoangCachMin) {
                    khoangCachMin = kc;
                    moi = idx;
                }
            });
            if (moi !== chiSoHover) {
                chiSoHover = moi;
                ve();
            }
        });

        canvas.addEventListener('mouseleave', () => {
            if (chiSoHover !== -1) {
                chiSoHover = -1;
                ve();
            }
        });

        window.addEventListener('resize', ve, { passive: true });
    }

    function khoiTaoTatCaBieuDo() {
        document.querySelectorAll('canvas[data-bieu-do="cot"]').forEach(khoiTaoBieuDoCot);
        document.querySelectorAll('canvas[data-bieu-do="ket-hop"]').forEach(khoiTaoBieuDoKetHop);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', khoiTaoTatCaBieuDo);
    } else {
        khoiTaoTatCaBieuDo();
    }
})();

