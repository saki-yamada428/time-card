<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function adminLogin()
    {
        return view('admin.login');
    }

    public function adminLoginPost()
    {
        $credentials = $request->only('email', 'password');

        // role = admin のユーザーだけログイン許可
        if (Auth::attempt(array_merge($credentials, ['role' => 'admin']))) {
            return redirect('/admin/attendance/list');
        }

        return back()->withErrors([
            'email' => '管理者としてログインできません。',
        ]);
    }
}
