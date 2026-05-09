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
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /* 登録ボタンを押したときにどのクラスを使って登録するかを指定 */
        /* App/Action/Fortify/CreateNewUser.phpにバリデーションやDB保存ロジックが書かれている */
        Fortify::createUsersUsing(CreateNewUser::class);

        /* 登録画面にregister.blade.phpを指定 */
        Fortify::registerView(function () {
            return view('auth.register');
        });

        /* ログイン処理、ログイン画面へ */
        Fortify::loginView(function () {
            return view('auth.login');
        });

        /* ログイン試行制限、１０回まで、メアドとIPアドレスの組み合わせで識別しカウントする */
        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;
            return Limit::perMinute(10)->by($email . $request->ip());
        });
    }
}
