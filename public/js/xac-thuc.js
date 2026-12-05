(function () {
    'use strict';

    var forms = document.querySelectorAll('form[data-form-xac-thuc]');
    if (!forms.length) {
        return;
    }

    var EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function timHopLoi(form, input) {
        var khoa = input.getAttribute('id') || input.getAttribute('name') || '';
        if (!khoa) {
            return null;
        }
        return form.querySelector('[data-loi-cho="' + khoa + '"]');
    }

    function kiemTraTruong(form, input) {
        var giaTri = (input.value || '').trim();
        var batBuoc = input.hasAttribute('required');
        var loai = (input.getAttribute('type') || 'text').toLowerCase();
        var minLength = parseInt(input.getAttribute('minlength') || '0', 10);
        var khopVoiId = input.getAttribute('data-khop-voi');
        var tenTruong = input.getAttribute('data-ten-truong') || 'Trường này';
        var thongBao = '';

        if (batBuoc && giaTri === '') {
            thongBao = 'Vui lòng nhập ' + tenTruong.toLowerCase() + '.';
        } else if (giaTri !== '' && loai === 'email' && !EMAIL_REGEX.test(giaTri)) {
            thongBao = 'Địa chỉ email không đúng định dạng.';
        } else if (giaTri !== '' && minLength > 0 && input.value.length < minLength) {
            thongBao = tenTruong + ' phải có ít nhất ' + minLength + ' ký tự.';
        } else if (khopVoiId) {
            var truongGoc = form.querySelector('#' + khopVoiId);
            if (truongGoc && input.value !== truongGoc.value) {
                thongBao = 'Mật khẩu xác nhận không khớp.';
            }
        }

        var hopLoi = timHopLoi(form, input);
        if (thongBao !== '') {
            input.classList.add('o-nhap-loi');
            input.setAttribute('aria-invalid', 'true');
            if (hopLoi) {
                hopLoi.textContent = thongBao;
                hopLoi.hidden = false;
            }
            return false;
        }

        input.classList.remove('o-nhap-loi');
        input.removeAttribute('aria-invalid');
        if (hopLoi) {
            hopLoi.textContent = '';
            hopLoi.hidden = true;
        }
        return true;
    }

    forms.forEach(function (form) {
        form.noValidate = true;

        var inputs = form.querySelectorAll('input[required], input[data-khop-voi], input[minlength]');

        inputs.forEach(function (input) {
            input.addEventListener('input', function () {
                if (input.classList.contains('o-nhap-loi')) {
                    kiemTraTruong(form, input);
                }
                if (input.id === 'mat_khau') {
                    var xacNhan = form.querySelector('[data-khop-voi="mat_khau"]');
                    if (xacNhan && (xacNhan.classList.contains('o-nhap-loi') || xacNhan.value !== '')) {
                        kiemTraTruong(form, xacNhan);
                    }
                }
            });

            input.addEventListener('blur', function () {
                if ((input.value || '').trim() !== '' || input.classList.contains('o-nhap-loi')) {
                    kiemTraTruong(form, input);
                }
            });
        });

        form.addEventListener('submit', function (event) {
            var dauTienLoi = null;
            var tatCaHopLe = true;

            inputs.forEach(function (input) {
                if (!kiemTraTruong(form, input)) {
                    tatCaHopLe = false;
                    if (!dauTienLoi) {
                        dauTienLoi = input;
                    }
                }
            });

            if (!tatCaHopLe) {
                event.preventDefault();
                if (dauTienLoi) {
                    dauTienLoi.focus();
                }
            }
        });
    });
})();
