<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaiKiemTraController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaiKhoanController;
use App\Http\Controllers\ThongKeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('trang-chu');
Route::get('/hoc-phan/{slug}', [HomeController::class, 'hocPhan'])->name('hoc-phan.chi-tiet');
Route::get('/hoc-phan/{slug}/tai-lieu/chuong-{thuTu}', [HomeController::class, 'chuong'])
    ->whereNumber('thuTu')
    ->name('hoc-phan.chuong');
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
    Route::get('/tai-khoan/quan-tri', [TaiKhoanController::class, 'quanTri'])
        ->middleware('role:quan_tri')
        ->name('tai-khoan.quan-tri');
});
