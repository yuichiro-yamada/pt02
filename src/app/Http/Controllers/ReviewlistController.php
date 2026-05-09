<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review; 

class ReviewlistController extends Controller
{
    public function index(Request $request) {
        // ログインユーザーを取得
        $user = auth()->user();

        // ログインユーザーの全レビューを、紐づく「商品情報(product)」と一緒に取得
        $reviews = $user->reviews()->with('product')->get();

        // 必要な変数と一緒にレビュー一覧画面へ遷移
        return view('index',[
            'user' => $user,
            'reviews' => $reviews,
            'keyword' => '',
        ]);
    }
    // 管理者がURL指定で/registerへ遷移してきた時の対策
    // 管理者以外がURL指定で/registerへ遷移してきた時はmiddlewareで既に除外している
    public function register() {
            return view('register');
    }
    public function search(Request $request) {
        // ログインユーザーを取得
        $user = auth()->user();
        $keyword=$request->input;
        $reviews=$user->reviews()
            ->with('product')
            ->ReviewSearch($keyword)->get();
        return view('index', [
            'reviews' => $reviews,
            'user' => auth()->user(), // これを追加しないと index.blade でエラーになります
            'keyword' => $keyword,
            ]);
    }


    // 管理者以外がURL指定で/registerへ遷移してきた時の対策
    // public function register(Request $request) {
    //     $user = \Illuminate\Support\Facades\Auth::user(); 
    //    if($user->isadmin()){
    //        return view('register');
    //    }
    //    return redirect('index');
    //}
    //
}
