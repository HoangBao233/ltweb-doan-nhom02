<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaiKiemTraController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('trang-chu');
Route::get('/hoc-phan/{slug}', [HomeController::class, 'hocPhan'])->name('hoc-phan.chi-tiet');
Route::get('/hoc-phan/{slug}/tai-lieu/chuong-{thuTu}', [HomeController::class, 'chuong'])
    ->whereNumber('thuTu')
    ->name('hoc-phan.chuong');
Route::view('/ve-chung-toi', 've-chung-toi')->name('ve-chung-toi');
Route::view('/dieu-khoan', 'dieu-khoan')->name('dieu-khoan');
Route::view('/chinh-sach-bao-mat', 'chinh-sach-bao-mat')->name('chinh-sach-bao-mat');

// Xác thực: CHỈ hỗ trợ Đăng nhập & Đăng xuất (Admin tạo tài khoản, không có đăng ký)
Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('dang-nhap');
Route::post('/dang-nhap', [AuthController::class, 'login'])->name('dang-nhap.xu-ly');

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
});
