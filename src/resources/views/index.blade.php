@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
@if (session('error'))
    <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 10px;">
        {{ session('error') }}
    </div>
@endif

<div class="attendance__alert">
    {{$user->id}}
</div>
<div class="attendance__alert">
    {{$user->email}}
</div>

<form action="/search" method="get">
@csrf
  <input type="text" name="input" value="{{$keyword}}">
  <input type="submit" value="見つける">
</form>

@foreach($reviews as $review)
    記入者：{{$review->user->email}}<br>
    商品名：{{$review->product->product_name}}<br>
    タイトル：{{$review->title}}<br><br>
@endforeach

@if($user && $user->isAdmin())
    <div class="register__link">
        <a class="register__button-submit" href="/register">会員登録の方はこちら</a>
    </div>
@endif
@endsection

