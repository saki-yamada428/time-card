<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;

// 追記
use Laravel\Fortify\Contracts\LoginResponse;
use App\Actions\Fortify\LoginResponse as CustomLoginResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Laravel\Fortify\Contracts\LogoutResponse;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // 管理者ログイン設定
        // $this->app->instance(LoginResponse::class, new class implements LoginResponse {

        //     public function toResponse($request)
        //     {
        //         $user = auth()->user();

        //         if ($user->role === 'admin') {
        //             return redirect('/admin/attendance/list');
        //         }else{
        //             throw ValidationException::withMessages([
        //                 'email' => '一般ユーザーではログインできません。'
        //             ]);
        //         }

        //         return redirect('/admin/login');
        //     }
        // });

        // ログアウト後の遷移先
        // $this->app->singleton(
        //     LogoutResponseContract::class, LogoutResponse::class);

        $this->app->singleton(LoginResponse::class, CustomLoginResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('passkeys', function (Request $request) {
            $credentialId = $request->input('credential.id');

            return Limit::perMinute(10)->by(
                ($credentialId ?: $request->session()->getId()).'|'.$request->ip()
            );
        });

        // 新規登録用
        Fortify::registerView(function () {
            return view('auth.register');
        });

        // ログイン用ページ
        Fortify::loginView(function () {
            return view('auth.login');
        });

        // 管理者ログインページで一般ユーザーがログインしようとしたとき
        // Fortify::authenticateUsing(function (Request $request) {

        //     $user = User::where('email', $request->email)->first();

        //     if (
        //         $user &&
        //         Hash::check($request->password, $user->password)
        //     ) {

        //         // 管理者ログインページの場合
        //         if ($request->is('admin/login')) {

        //             if ($user->role !== 'admin') {

        //                 throw ValidationException::withMessages([
        //                     'email' => '一般ユーザーではログインできません。'
        //                 ]);
        //             }
        //         }

        //         return $user;
        //     }

        //     return null;
        // });
    }
}
