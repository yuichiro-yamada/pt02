<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */

    public function handle(Request $request, Closure $next)
    {
        // ログインしていない、または管理者でない場合
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            // ホーム画面へリダイレクト（メッセージ付き）
            return redirect('/')->with('error', '管理者権限が必要です。');
        }
        return $next($request); // 条件をクリアしたら次の処理へ進む
    }
}
