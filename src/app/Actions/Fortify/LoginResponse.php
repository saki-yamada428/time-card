<?php

namespace App\Actions\Fortify;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        return redirect('/attendance');
        // return redirect()->to('/attendance');
        // return redirect()->intended('/attendance');
        // dd('LoginResponse hit');
    }
}

// use Laravel\Fortify\Contracts\LoginResponse as Contract;

// class LoginResponse implements Contract
// {
//     public function toResponse($request)
//     {
//         return redirect()->intended('/attendance');
//     }
// }
