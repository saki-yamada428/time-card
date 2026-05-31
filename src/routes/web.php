<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\AdminLoginController;

use Illuminate\Support\Facades\Auth;

// 一般ユーザー ------------------------------------------------
// ログインページ
Route::get('/login',[AuthController::class,'login'])->name('login');

// 会員登録画面
Route::get('/register',[AuthController::class,'register'])->name('register');

// 勤怠ページ
Route::get('/attendance',[AttendanceController::class,'home'])
    // ->middleware('auth')
    ->name('attendance.home');
// ->middleware('auth', 'verified')

// 勤怠登録
Route::post('/attendance',[AttendanceController::class,'store'])
    ->middleware('auth')
    ->name('attendance.store');

// 勤怠一覧ページ
Route::get('/attendance/list',[AttendanceController::class,'list'])
    ->middleware('auth')
    ->name('attendance.list');

// 勤怠詳細ページ
Route::get('/attendance/detail/{id}',[AttendanceController::class,'detail'])
    ->middleware('auth')
    ->name('attendance.detail');

// 修正申請ボタン
Route::put('/attendance/detail/{id}',[RequestController::class,'update'])
    ->middleware('auth')
    ->name('attendance.update');

// 申請一覧ページ
Route::get('/stamp_correction_request/list',[RequestController::class,'list'])
    ->middleware('auth')
    ->name('request.list');

// 管理者---------------------------------------------------------
// 管理者ログイン関連
Route::prefix('admin')->group(function () { //URLの先頭に/adminをつける

    // 管理者ログイン画面
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])
        ->name('admin.login');

    // 管理者ログイン処理
    Route::post('/login', [AdminLoginController::class, 'login'])
        ->name('admin.login.post');

    // ログイン済みの時だけアクセスできるページ設定
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
    });
});

// 管理者勤怠一覧ページ
Route::get('/admin/attendance/list',[AttendanceController::class,'adminList'])
    ->middleware('auth','admin')
    ->name('admin.attendance.list');

// 管理者勤怠詳細ページ
Route::get('/admin/attendance/{id}',[AttendanceController::class,'adminDetail'])
    ->middleware('auth','admin')
    ->name('admin.attendance.detail');

// スタッフ一覧ページ
Route::get('/admin/staff/list',[AttendanceController::class,'staffList'])
    ->middleware('auth','admin')
    ->name('admin.staff.list');

// スタッフ別勤怠一覧ページ
Route::get('/admin/attendance/staff/{id}',[AttendanceController::class,'staffAttendance'])
    ->middleware('auth','admin')
    ->name('admin.staff.attendance');

// 申請承認画面
Route::get('/stamp_correction_request/approve/{attendance_correct_request_id}',
            [RequestController::class,'showApprove'])
            ->middleware('auth','admin')
            ->name('show.request.approve');

// 申請承認ボタン
Route::put('/stamp_correction_request/approve/{attendance_correct_request_id}',
            [RequestController::class, 'approve'])
            ->middleware(['auth', 'admin'])
            ->name('request.approve');
