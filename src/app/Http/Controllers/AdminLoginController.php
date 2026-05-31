<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    // 管理者ログイン画面
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // 管理者ログイン
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt(array_merge($credentials, ['role' => 'admin']))) {
            // 管理者ログインから来た印
            session(['login_type' => 'admin']);
            return redirect('/admin/attendance/list');
        }

        return back()->withErrors([
            'email' => '管理者のみログインできます。'
        ]);
    }

    // ログアウト
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}
