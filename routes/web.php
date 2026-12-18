<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;

Route::get('/', function () {
    return redirect()->route('login');
});

// 訪客專用路由
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// 會員頁面
Route::get('/member', [MemberController::class, 'index'])->name('member');

// 登出
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');