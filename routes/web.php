<?php

use App\Http\Controllers\AuthController;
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
