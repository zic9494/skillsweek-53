@extends('layout.main') //引用layout/main.blade.php

@section("main")
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <h1>歡迎來到  無人咖啡廳</h1>
    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form action="/log_in" method="post">
        @csrf
        <input type="hidden" name="times" value="{{ $times }}">
        <input type="hidden" name="CAPTCH" id="CAPTCH" value="{{ $CAPTCH }}">
        <h3>帳號</h3>
        <input type="text" name="user_id"/>
        <h3>密碼</h3>
        <input type="password" name="passwd"/>
        <h3>驗證碼</h3>
        <input type="image" src="/Captcha_Img/{{ $CAPTCH }}" id="img">
        <button type="button" id="key">新的驗證碼</button>
        <input type="text" name="captch">
        <button>送出</button>
    </form>
@endsection
