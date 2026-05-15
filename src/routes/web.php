<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\RequestController;



// ログインページ
Route::get('/login',[AuthController::class,'login'])->name('login');
// 会員登録画面
Route::get('/register',[AuthController::class,'register'])->name('register');
// 管理者ログイン画面
Route::get('/admin/login',[AuthController::class,'admin_login'])->name('admin_login');
// 勤怠ページ
Route::middleware(['auth'])->group(function () {
    Route::get('/attendance', function () {
        return view('attendance.index');
    })->name('index');
});

// Route::get('/attendance', function () {
//     dd(auth()->check(), auth()->user());
// });

Route::get('/attendance',[AttendanceController::class,'index'])
    ->middleware('auth')
    ->name('attendance.index');
// ->middleware('auth', 'verified')

// 勤怠一覧ページ
Route::get('/attendance/list',[AttendanceController::class,'list'])
    ->middleware('auth')
    ->name('attendance.list');

// 申請一覧ページ
Route::get('/request/list',[RequestController::class,'list'])
    ->middleware('auth')
    ->name('request.list');


// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AttendanceController;

// Route::get('/', function () {
//     return redirect('/attendance');
// });

// Route::middleware(['auth'])->group(function () {
//     Route::get('/attendance', [AttendanceController::class, 'index'])
//         ->name('attendance.index');
// });
