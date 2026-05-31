<?php

namespace App\Actions\Fortify;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    // public function toResponse($request)
    // {
    //     // 管理者ログイン設定
    //     $this->app->instance(LoginResponse::class, new class implements LoginResponse {

    //         public function toResponse($request)
    //         {
    //             $user = auth()->user();

    //             if ($user->role === 'admin') {
    //                 return redirect('/admin/attendance/list');
    //             }else{
    //                 throw ValidationException::withMessages([
    //                     'email' => '一般ユーザーではログインできません。'
    //                 ]);
    //             }

    //             return redirect('/admin/login');
    //         }
    //     });
    //     return redirect('/home');
    // }

    public function toResponse($request)
    {
        // 一般ログインから来た印として保存
        session(['login_type' => 'user']);

        return redirect('/attendance');
    }
}
