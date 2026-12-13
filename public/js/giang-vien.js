document.addEventListener('DOMContentLoaded', () => {
    // 1. Xác nhận trước khi xoá bản ghi (không dùng onsubmit/onclick inline để tuân thủ CSP)
    document.querySelectorAll('form[data-xac-nhan]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const thongDiep = form.getAttribute('data-xac-nhan') || 'Bạn chắc chắn muốn thực hiện thao tác này?';
            if (!window.confirm(thongDiep)) {
                e.preventDefault();
            }
        });
    });

    // 2. Liên kết bộ lọc Học phần -> Chương (lọc option theo data-hoc-phan-id)
    const cacSelectHocPhan = document.querySelectorAll('[data-loc-hoc-phan]');
    cacSelectHocPhan.forEach((selectHp) => {
        const container = selectHp.closest('form') || document;
        const selectChuong = container.querySelector('[data-loc-chuong]');
        if (!selectChuong) {
            return;
        }

        const tatCaOption = Array.from(selectChuong.options).map((opt) => ({
            value: opt.value,
            text: opt.textContent,
            hpId: opt.getAttribute('data-hoc-phan-id') || '',
        }));

        const nhomMucMoi = container.querySelector('[data-nhom-muc-moi]');
        const inputMucMoi = nhomMucMoi ? nhomMucMoi.querySelector('input[name="ten_muc_moi"]') : null;

        const capNhatNhomMucMoi = () => {
            if (!nhomMucMoi) {
                return;
            }
            const dangTaoMoi = selectChuong.value === 'moi';
            nhomMucMoi.hidden = !dangTaoMoi;
            if (inputMucMoi) {
                inputMucMoi.required = dangTaoMoi;
            }
            selectHp.required = dangTaoMoi;
        };

        const capNhatChuong = () => {
            const hpDangChon = selectHp.value;
            const giaTriCu = selectChuong.value;

            selectChuong.innerHTML = '';
            tatCaOption.forEach((item) => {
                if (item.value === '' || item.value === 'moi' || hpDangChon === '' || item.hpId === hpDangChon) {
                    const opt = document.createElement('option');
                    opt.value = item.value;
                    opt.textContent = item.text;
                    if (item.hpId) {
                        opt.setAttribute('data-hoc-phan-id', item.hpId);
                    }
                    if (item.value === giaTriCu) {
                        opt.selected = true;
                    }
                    selectChuong.appendChild(opt);
                }
            });

            capNhatNhomMucMoi();
        };

        selectHp.addEventListener('change', capNhatChuong);
        selectChuong.addEventListener('change', capNhatNhomMucMoi);
        capNhatChuong();
    });

    // 3. Form thêm/sửa câu hỏi: một đáp án vs nhiều đáp án & nút hiện thêm phương án (tối đa 6)
    const selectLoai = document.querySelector('[data-loai-cau-hoi]');
    const dsLuaChonBox = document.querySelector('[data-ds-lua-chon]');
    const nutThemLuaChon = document.querySelector('[data-them-lua-chon]');
    const goiYDapAn = document.querySelector('[data-goi-y-dap-an]');

    if (selectLoai && dsLuaChonBox) {
        const cacCheckbox = dsLuaChonBox.querySelectorAll('[data-checkbox-dap-an]');

        const capNhatGoiY = () => {
            if (!goiYDapAn) {
                return;
            }
            goiYDapAn.textContent = selectLoai.value === 'mot_dap_an'
                ? 'Đánh dấu đúng 1 phương án chính xác.'
                : 'Đánh dấu tất cả phương án đúng.';
        };

        cacCheckbox.forEach((cb) => {
            cb.addEventListener('change', () => {
                if (selectLoai.value === 'mot_dap_an' && cb.checked) {
                    cacCheckbox.forEach((khac) => {
                        if (khac !== cb) {
                            khac.checked = false;
                        }
                    });
                }
            });
        });

        selectLoai.addEventListener('change', () => {
            capNhatGoiY();
            if (selectLoai.value === 'mot_dap_an') {
                let daGiuMot = false;
                cacCheckbox.forEach((cb) => {
                    if (cb.checked) {
                        if (!daGiuMot) {
                            daGiuMot = true;
                        } else {
                            cb.checked = false;
                        }
                    }
                });
            }
        });

        capNhatGoiY();
    }

    if (nutThemLuaChon && dsLuaChonBox) {
        const kiemTraAnNutThem = () => {
            const conDongAn = dsLuaChonBox.querySelector('[data-dong-lua-chon][hidden]');
            nutThemLuaChon.hidden = !conDongAn;
        };

        nutThemLuaChon.addEventListener('click', () => {
            const dongTiep = dsLuaChonBox.querySelector('[data-dong-lua-chon][hidden]');
            if (dongTiep) {
                dongTiep.hidden = false;
            }
            kiemTraAnNutThem();
        });

        kiemTraAnNutThem();
    }

    // 4. Form Tạo / Sửa bài kiểm tra theo ma trận (chuyển bảng theo lớp & tính tổng + cảnh báo thiếu câu live)
    const selectLopBkt = document.querySelector('[data-chon-lop-bkt]');
    const cacKhoiMaTran = document.querySelectorAll('[data-ma-tran-hoc-phan]');
    const nhanTongMaTran = document.querySelector('[data-tong-ma-tran]');
    const nhanTrangThaiMaTran = document.querySelector('[data-trang-thai-ma-tran]');
    const nutLuuBkt = document.querySelector('[data-nut-luu-bkt]');

    if (selectLopBkt && cacKhoiMaTran.length > 0) {
        const capNhatMaTranHienThi = () => {
            const optionChon = selectLopBkt.options[selectLopBkt.selectedIndex];
            const hpId = optionChon ? optionChon.getAttribute('data-hoc-phan-id') : '';

            cacKhoiMaTran.forEach((khoi) => {
                const trungKhop = khoi.getAttribute('data-ma-tran-hoc-phan') === hpId;
                khoi.hidden = !trungKhop;
                khoi.querySelectorAll('[data-o-ma-tran]').forEach((input) => {
                    input.disabled = !trungKhop;
                });
            });

            tinhTongVaKiemTraMaTran();
        };

        const tinhTongVaKiemTraMaTran = () => {
            const khoiHien = Array.from(cacKhoiMaTran).find((k) => !k.hidden);
            if (!khoiHien) {
                return;
            }

            let tongDe = 0;
            let coThieuCau = false;
            const tongTheoChuong = {};

            khoiHien.querySelectorAll('[data-o-ma-tran]').forEach((input) => {
                const val = Math.max(0, parseInt(input.value || '0', 10) || 0);
                const hienCo = parseInt(input.getAttribute('data-hien-co') || '0', 10) || 0;
                const chuongId = input.getAttribute('data-chuong-id') || '';

                tongDe += val;
                tongTheoChuong[chuongId] = (tongTheoChuong[chuongId] || 0) + val;

                const oTd = input.closest('td');
                const canhBao = oTd ? oTd.querySelector('[data-canh-bao-o]') : null;
                const biThieu = val > hienCo;

                if (biThieu) {
                    coThieuCau = true;
                }
                if (canhBao) {
                    canhBao.hidden = !biThieu;
                }
                input.classList.toggle('o-nhap--loi', biThieu);
            });

            Object.entries(tongTheoChuong).forEach(([chuongId, tongCh]) => {
                const elTongCh = khoiHien.querySelector(`[data-tong-chuong="${chuongId}"]`);
                if (elTongCh) {
                    elTongCh.textContent = String(tongCh);
                }
            });

            if (nhanTongMaTran) {
                nhanTongMaTran.textContent = String(tongDe);
            }

            if (nhanTrangThaiMaTran) {
                nhanTrangThaiMaTran.classList.remove('du-cau', 'thieu-cau');
                if (coThieuCau) {
                    nhanTrangThaiMaTran.textContent = 'Một số ô vượt quá số câu hiện có trong ngân hàng';
                    nhanTrangThaiMaTran.classList.add('thieu-cau');
                } else if (tongDe < 1) {
                    nhanTrangThaiMaTran.textContent = 'Cần chọn ít nhất 1 câu hỏi';
                    nhanTrangThaiMaTran.classList.add('thieu-cau');
                } else {
                    nhanTrangThaiMaTran.textContent = 'Ngân hàng đủ câu hỏi để tạo đề';
                    nhanTrangThaiMaTran.classList.add('du-cau');
                }
            }

            if (nutLuuBkt) {
                nutLuuBkt.disabled = false;
            }
        };

        selectLopBkt.addEventListener('change', capNhatMaTranHienThi);
        document.querySelectorAll('[data-o-ma-tran]').forEach((input) => {
            input.addEventListener('input', tinhTongVaKiemTraMaTran);
        });

        capNhatMaTranHienThi();
    }

    // 5. Form quản lý tài liệu: ẩn/hiện trường tệp / liên kết / nội dung theo loại
    const selectLoaiTl = document.querySelector('[data-chon-loai-tl]');
    const cacNhomTl = document.querySelectorAll('[data-nhom-loai-tl]');

    if (selectLoaiTl && cacNhomTl.length > 0) {
        const capNhatNhomTaiLieu = () => {
            const loai = selectLoaiTl.value;
            cacNhomTl.forEach((nhom) => {
                const khop = nhom.getAttribute('data-nhom-loai-tl') === loai;
                nhom.hidden = !khop;
            });
        };

        selectLoaiTl.addEventListener('change', capNhatNhomTaiLieu);
        capNhatNhomTaiLieu();
    }

    // 6. Quản trị lớp học phần: tìm nhanh, chọn tất cả / bỏ chọn & đếm sinh viên thêm vào lớp
    const khungThemSv = document.querySelector('[data-khung-them-sv]');
    if (khungThemSv) {
        const chuanHoaTim = (chuoi) => (chuoi || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .trim();

        const oLocSv = khungThemSv.querySelector('[data-loc-sv-input]');
        const nutChonTat = khungThemSv.querySelector('[data-chon-tat-sv]');
        const nutBoChon = khungThemSv.querySelector('[data-bo-chon-sv]');
        const nhanDem = khungThemSv.querySelector('[data-dem-sv-chon]');
        const dongKhongKhop = khungThemSv.querySelector('[data-sv-khong-khop]');
        const dsMucSv = Array.from(khungThemSv.querySelectorAll('[data-sv-item]'));
        const dsCheckbox = Array.from(khungThemSv.querySelectorAll('[data-sv-checkbox]'));

        const capNhatDemChon = () => {
            if (!nhanDem) {
                return;
            }
            const soDaChon = dsCheckbox.filter((cb) => cb.checked).length;
            nhanDem.textContent = String(soDaChon);
        };

        if (oLocSv) {
            oLocSv.addEventListener('input', () => {
                const tuKhoa = chuanHoaTim(oLocSv.value);
                let soHien = 0;

                dsMucSv.forEach((muc) => {
                    const chuoiTim = chuanHoaTim(muc.getAttribute('data-sv-tim'));
                    const khop = tuKhoa === '' || chuoiTim.includes(tuKhoa);
                    muc.hidden = !khop;
                    if (khop) {
                        soHien += 1;
                    }
                });

                if (dongKhongKhop) {
                    dongKhongKhop.hidden = soHien > 0;
                }
            });
        }

        if (nutChonTat) {
            nutChonTat.addEventListener('click', () => {
                dsMucSv.forEach((muc) => {
                    if (!muc.hidden) {
                        const cb = muc.querySelector('[data-sv-checkbox]');
                        if (cb) {
                            cb.checked = true;
                        }
                    }
                });
                capNhatDemChon();
            });
        }

        if (nutBoChon) {
            nutBoChon.addEventListener('click', () => {
                dsCheckbox.forEach((cb) => {
                    cb.checked = false;
                });
                capNhatDemChon();
            });
        }

        dsCheckbox.forEach((cb) => {
            cb.addEventListener('change', capNhatDemChon);
        });

        capNhatDemChon();
    }
});
