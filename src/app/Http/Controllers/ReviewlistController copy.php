<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewlistController extends Controller
{
    public function index(Request $request) {
        // ログインユーザーを取得
        $user = \Illuminate\Support\Facades\Auth::user();

        // ログインユーザーの全レビューを、紐づく「商品情報(product)」と一緒に取得
        $reviews = $user->reviews()->with('product')->get();

        // 管理者でログインしていたら登録画面へ遷移
        if($user->is_admin==1){
            return view('register');
        }
        // 管理者以外なら必要な変数と一緒にレビュー一覧画面へ遷移
        return view('index',[
            'user_id' => $user->id,
            'login_id' => $user->email,
            'is_admin' => $user->is_admin,
            'reviews' => $reviews,
        ]);
    }

    // 管理者以外がURL指定で/registerへ遷移してきた時の対策
    public function register(Request $request) {
        $user = \Illuminate\Support\Facades\Auth::user(); 
        if($user->is_admin==1){
            return view('register');
        }
        return redirect('index');
    }
}
