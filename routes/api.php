<?php

use App\Http\Controllers\Api\HocPhanApiController;
use Illuminate\Support\Facades\Route;

Route::get('/hoc-phan', [HocPhanApiController::class, 'index']);
Route::get('/hoc-phan/{id}', [HocPhanApiController::class, 'show']);
