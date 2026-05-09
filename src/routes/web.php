<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReviewlistController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware('auth')->group(function(){
    Route::get('/',[ReviewlistController::class,'index']);
    Route::get('/search',[ReviewlistController::class,'search']);
    Route::get('/index',[ReviewlistController::class,'index']);
    Route::get('/register',[ReviewlistController::class,'register'])->middleware('admin');
});
