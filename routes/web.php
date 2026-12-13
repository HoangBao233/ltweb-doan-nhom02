<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaiKiemTraController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NganHangCauHoiController;
use App\Http\Controllers\QuanLyBaiKiemTraController;
use App\Http\Controllers\QuanTriController;
use App\Http\Controllers\TaiKhoanController;
use App\Http\Controllers\TaiLieuController;
use App\Http\Controllers\ThongKeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('trang-chu');
Route::get('/hoc-phan/{slug}', [HomeController::class, 'hocPhan'])->name('hoc-phan.chi-tiet');
Route::get('/hoc-phan/{slug}/tai-lieu/chuong-{thuTu}', [HomeController::class, 'chuong'])
    ->whereNumber('thuTu')
    ->name('hoc-phan.chuong');
Route::get('/tai-lieu/{taiLieu}/tai-ve', [TaiLieuController::class, 'taiVe'])
    ->whereNumber('taiLieu')
    ->name('tai-lieu.tai-ve');
Route::view('/ve-chung-toi', 've-chung-toi')->name('ve-chung-toi');
Route::view('/dieu-khoan', 'dieu-khoan')->name('dieu-khoan');
Route::view('/chinh-sach-bao-mat', 'chinh-sach-bao-mat')->name('chinh-sach-bao-mat');

// Xác thực: Đăng nhập, Quên mật khẩu & Đăng xuất (Admin tạo tài khoản, không mở tự đăng ký)
Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('dang-nhap');
Route::post('/dang-nhap', [AuthController::class, 'login'])->name('dang-nhap.xu-ly');

Route::get('/quen-mat-khau', [AuthController::class, 'showForgotPassword'])->name('quen-mat-khau');
Route::post('/quen-mat-khau', [AuthController::class, 'sendResetLink'])->name('quen-mat-khau.gui');
Route::get('/dat-lai-mat-khau/{token}', [AuthController::class, 'showResetPassword'])
    ->where('token', '[A-Za-z0-9]+')
    ->name('dat-lai-mat-khau');
Route::post('/dat-lai-mat-khau', [AuthController::class, 'resetPassword'])->name('dat-lai-mat-khau.cap-nhat');

Route::post('/dang-xuat', [AuthController::class, 'logout'])->name('dang-xuat');
Route::match(['get', 'head'], '/dang-xuat', function () {
    return response()->view('errors.405', [], 405, ['Allow' => 'POST']);
});

// Phòng thi trắc nghiệm trực tuyến (yêu cầu đăng nhập & mật khẩu phòng thi trước khi tạo Attempt)
Route::middleware('auth')->group(function () {
    Route::get('/bai-kiem-tra/{baiKiemTra}', [BaiKiemTraController::class, 'hienThi'])
        ->whereNumber('baiKiemTra')
        ->name('bai-kiem-tra.hien-thi');
    Route::post('/bai-kiem-tra/{baiKiemTra}/bat-dau', [BaiKiemTraController::class, 'batDau'])
        ->whereNumber('baiKiemTra')
        ->name('bai-kiem-tra.bat-dau');
    Route::get('/bai-lam/{baiLam}', [BaiKiemTraController::class, 'lamBai'])
        ->whereNumber('baiLam')
        ->name('bai-kiem-tra.lam-bai');
    Route::post('/bai-lam/{baiLam}/luu-dap-an', [BaiKiemTraController::class, 'luuDapAn'])
        ->whereNumber('baiLam')
        ->name('bai-kiem-tra.luu-dap-an');
    Route::post('/bai-lam/{baiLam}/nop-bai', [BaiKiemTraController::class, 'nopBai'])
        ->whereNumber('baiLam')
        ->name('bai-kiem-tra.nop-bai');
    Route::get('/bai-lam/{baiLam}/ket-qua', [BaiKiemTraController::class, 'ketQua'])
        ->whereNumber('baiLam')
        ->name('bai-kiem-tra.ket-qua');

    // Khu vực tài khoản cá nhân & mục theo vai trò
    Route::get('/tai-khoan/ho-so', [TaiKhoanController::class, 'hoSo'])
        ->name('tai-khoan.ho-so');
    Route::get('/tai-khoan/cai-dat', [TaiKhoanController::class, 'caiDat'])
        ->name('tai-khoan.cai-dat');
    Route::post('/tai-khoan/cai-dat/thong-tin', [TaiKhoanController::class, 'capNhatThongTin'])
        ->name('tai-khoan.cap-nhat-thong-tin');
    Route::post('/tai-khoan/cai-dat/mat-khau', [TaiKhoanController::class, 'doiMatKhau'])
        ->name('tai-khoan.doi-mat-khau');
    Route::post('/tai-khoan/cai-dat/tuy-chon', [TaiKhoanController::class, 'capNhatTuyChon'])
        ->name('tai-khoan.cap-nhat-tuy-chon');
    Route::get('/tai-khoan/lich-su-lam-bai', [TaiKhoanController::class, 'lichSuLamBai'])
        ->name('tai-khoan.lich-su-lam-bai');
    Route::get('/tai-khoan/quan-ly-bai-kiem-tra', [TaiKhoanController::class, 'quanLyBaiKiemTra'])
        ->middleware('role:giang_vien,quan_tri')
        ->name('tai-khoan.quan-ly-bai-kiem-tra');
    Route::get('/tai-khoan/thong-ke', [ThongKeController::class, 'tongQuan'])
        ->middleware('role:giang_vien,quan_tri')
        ->name('tai-khoan.thong-ke');
    Route::get('/tai-khoan/bai-kiem-tra/{baiKiemTra}/thong-ke', [ThongKeController::class, 'chiTietBaiKiemTra'])
        ->whereNumber('baiKiemTra')
        ->middleware('role:giang_vien,quan_tri')
        ->name('tai-khoan.thong-ke.bai-kiem-tra');
    Route::get('/tai-khoan/bai-kiem-tra/{baiKiemTra}/xuat-csv', [ThongKeController::class, 'xuatBangDiemCsv'])
        ->whereNumber('baiKiemTra')
        ->middleware('role:giang_vien,quan_tri')
        ->name('tai-khoan.thong-ke.xuat-csv');
    Route::middleware('role:quan_tri')->group(function () {
        Route::get('/tai-khoan/quan-tri', [QuanTriController::class, 'index'])
            ->name('tai-khoan.quan-tri');
        Route::post('/tai-khoan/quan-tri/cau-hinh-mail', [QuanTriController::class, 'luuCauHinhMail'])
            ->name('quan-tri.cau-hinh-mail.luu');
        Route::post('/tai-khoan/quan-tri/cau-hinh-mail/gui-thu', [QuanTriController::class, 'guiThuKiemTraMail'])
            ->name('quan-tri.cau-hinh-mail.gui-thu');
        Route::get('/tai-khoan/quan-tri/tai-khoan/mau-csv', [QuanTriController::class, 'mauTaiKhoanCsv'])
            ->name('quan-tri.tai-khoan.mau-csv');
        Route::post('/tai-khoan/quan-tri/tai-khoan/nhap-csv', [QuanTriController::class, 'nhapTaiKhoanCsv'])
            ->name('quan-tri.tai-khoan.nhap-csv');
        Route::post('/tai-khoan/quan-tri/tai-khoan', [QuanTriController::class, 'storeTaiKhoan'])
            ->name('quan-tri.tai-khoan.store');
        Route::put('/tai-khoan/quan-tri/tai-khoan/{nguoiDung}', [QuanTriController::class, 'updateTaiKhoan'])
            ->whereNumber('nguoiDung')
            ->name('quan-tri.tai-khoan.update');
        Route::post('/tai-khoan/quan-tri/tai-khoan/{nguoiDung}/doi-trang-thai', [QuanTriController::class, 'doiTrangThaiTaiKhoan'])
            ->whereNumber('nguoiDung')
            ->name('quan-tri.tai-khoan.doi-trang-thai');

        Route::post('/tai-khoan/quan-tri/hoc-phan', [QuanTriController::class, 'storeHocPhan'])
            ->name('quan-tri.hoc-phan.store');
        Route::post('/tai-khoan/quan-tri/hoc-phan/{hocPhan}/mo-lop', [QuanTriController::class, 'moLopChoHocPhan'])
            ->whereNumber('hocPhan')
            ->name('quan-tri.hoc-phan.mo-lop');
        Route::put('/tai-khoan/quan-tri/hoc-phan/{hocPhan}', [QuanTriController::class, 'updateHocPhan'])
            ->whereNumber('hocPhan')
            ->name('quan-tri.hoc-phan.update');
        Route::delete('/tai-khoan/quan-tri/hoc-phan/{hocPhan}', [QuanTriController::class, 'destroyHocPhan'])
            ->whereNumber('hocPhan')
            ->name('quan-tri.hoc-phan.destroy');

        Route::post('/tai-khoan/quan-tri/chuong', [QuanTriController::class, 'storeChuong'])
            ->name('quan-tri.chuong.store');
        Route::put('/tai-khoan/quan-tri/chuong/{chuong}', [QuanTriController::class, 'updateChuong'])
            ->whereNumber('chuong')
            ->name('quan-tri.chuong.update');
        Route::delete('/tai-khoan/quan-tri/chuong/{chuong}', [QuanTriController::class, 'destroyChuong'])
            ->whereNumber('chuong')
            ->name('quan-tri.chuong.destroy');

        Route::post('/tai-khoan/quan-tri/lop', [QuanTriController::class, 'storeLop'])
            ->name('quan-tri.lop.store');
        Route::post('/tai-khoan/quan-tri/lop/khoi-tao-tat-ca', [QuanTriController::class, 'khoiTaoLopChoTatCaHocPhan'])
            ->name('quan-tri.lop.khoi-tao-tat-ca');
        Route::put('/tai-khoan/quan-tri/lop/{lop}', [QuanTriController::class, 'updateLop'])
            ->whereNumber('lop')
            ->name('quan-tri.lop.update');
        Route::delete('/tai-khoan/quan-tri/lop/{lop}', [QuanTriController::class, 'destroyLop'])
            ->whereNumber('lop')
            ->name('quan-tri.lop.destroy');
        Route::post('/tai-khoan/quan-tri/lop/{lop}/sinh-vien', [QuanTriController::class, 'ganSinhVienVaoLop'])
            ->whereNumber('lop')
            ->name('quan-tri.lop.gan-sinh-vien');
        Route::delete('/tai-khoan/quan-tri/lop/{lop}/sinh-vien/{sinhVien}', [QuanTriController::class, 'goSinhVienKhoiLop'])
            ->whereNumber(['lop', 'sinhVien'])
            ->name('quan-tri.lop.go-sinh-vien');
    });

    // Khu vực giảng dạy (Giảng viên & Quản trị viên): Ngân hàng câu hỏi, Nhập CSV, Tạo đề ma trận, Tài liệu
    Route::middleware('role:giang_vien,quan_tri')->group(function () {
        Route::get('/tai-khoan/ngan-hang-cau-hoi', [NganHangCauHoiController::class, 'index'])
            ->name('giang-vien.cau-hoi.index');
        Route::get('/tai-khoan/ngan-hang-cau-hoi/tao', [NganHangCauHoiController::class, 'create'])
            ->name('giang-vien.cau-hoi.create');
        Route::post('/tai-khoan/ngan-hang-cau-hoi', [NganHangCauHoiController::class, 'store'])
            ->name('giang-vien.cau-hoi.store');
        Route::get('/tai-khoan/ngan-hang-cau-hoi/{cauHoi}/sua', [NganHangCauHoiController::class, 'edit'])
            ->whereNumber('cauHoi')
            ->name('giang-vien.cau-hoi.edit');
        Route::put('/tai-khoan/ngan-hang-cau-hoi/{cauHoi}', [NganHangCauHoiController::class, 'update'])
            ->whereNumber('cauHoi')
            ->name('giang-vien.cau-hoi.update');
        Route::delete('/tai-khoan/ngan-hang-cau-hoi/{cauHoi}', [NganHangCauHoiController::class, 'destroy'])
            ->whereNumber('cauHoi')
            ->name('giang-vien.cau-hoi.destroy');
        Route::get('/tai-khoan/ngan-hang-cau-hoi/mau-csv', [NganHangCauHoiController::class, 'mauCsv'])
            ->name('giang-vien.cau-hoi.mau-csv');
        Route::post('/tai-khoan/ngan-hang-cau-hoi/nhap-csv', [NganHangCauHoiController::class, 'nhapCsv'])
            ->name('giang-vien.cau-hoi.nhap-csv');

        Route::get('/tai-khoan/bai-kiem-tra/tao', [QuanLyBaiKiemTraController::class, 'create'])
            ->name('giang-vien.bai-kiem-tra.create');
        Route::post('/tai-khoan/bai-kiem-tra', [QuanLyBaiKiemTraController::class, 'store'])
            ->name('giang-vien.bai-kiem-tra.store');
        Route::get('/tai-khoan/bai-kiem-tra/{baiKiemTra}/sua', [QuanLyBaiKiemTraController::class, 'edit'])
            ->whereNumber('baiKiemTra')
            ->name('giang-vien.bai-kiem-tra.edit');
        Route::put('/tai-khoan/bai-kiem-tra/{baiKiemTra}', [QuanLyBaiKiemTraController::class, 'update'])
            ->whereNumber('baiKiemTra')
            ->name('giang-vien.bai-kiem-tra.update');

        Route::get('/tai-khoan/tai-lieu', [TaiLieuController::class, 'index'])
            ->name('giang-vien.tai-lieu.index');
        Route::post('/tai-khoan/tai-lieu', [TaiLieuController::class, 'store'])
            ->name('giang-vien.tai-lieu.store');
        Route::post('/tai-khoan/tai-lieu/muc', [TaiLieuController::class, 'storeMuc'])
            ->name('giang-vien.tai-lieu.muc.store');
        Route::put('/tai-khoan/tai-lieu/muc/{chuong}', [TaiLieuController::class, 'updateMuc'])
            ->whereNumber('chuong')
            ->name('giang-vien.tai-lieu.muc.update');
        Route::delete('/tai-khoan/tai-lieu/muc/{chuong}', [TaiLieuController::class, 'destroyMuc'])
            ->whereNumber('chuong')
            ->name('giang-vien.tai-lieu.muc.destroy');
        Route::delete('/tai-khoan/tai-lieu/{taiLieu}', [TaiLieuController::class, 'destroy'])
            ->whereNumber('taiLieu')
            ->name('giang-vien.tai-lieu.destroy');
    });
});
