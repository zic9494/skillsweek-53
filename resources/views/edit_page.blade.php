@extends('layout.main')
@section('main')
@include("layout.time_count")
@vite(['resources/js/return_picture.js'])
<div>
    <form action='/change/{{ $what }}/{{ $data -> id }}' method="post" enctype="multipart/form-data">
    @CSRF
    @if($what == 'member')
    <h3>ID :{{$data -> id}}</h3>
    <h3>名稱</h3>
    <input type="text" name="name" value='{{$data -> name}}'>
    <h3>帳號</h3>
    <input type="text" name="account" value='{{$data -> account}}'>
    <h3>密碼</h3>
    <input type="text" name="passwd" value='{{$data -> passwd}}'>
    <h3>權限</h3>
    @if(($data -> right) == 0)
    <input type="checkbox" id="right" name="right" checked>
    @else
    <input type="checkbox" id="right" name="right">
    @endif
    
    <label for='right'>管理員</label><br>
    @elseif($what == 'product')
    <h3>ID :{{$data -> id}}</h3>
    <h3>名稱</h3>
    <input type="text" name="name" value='{{$data -> name}}'>
    <h3>詳細資料</h3>
    <textarea name="description" rows="5" cols="20">
    {{$data -> description}}
    </textarea>
    <h3>價格</h3>
    <input type="text" name="price" value='{{$data -> prince}}'>
    <h3>相關網址</h3>
    <input type="url" name="link" value='{{$data -> link}}'>
    <h3>外觀</h3>
    <input type="test" name="style" value='{{$data -> style}}'>
    <h3>照片</h3>
    <input type="file" id="picture" name="picture" accept=".jpg, .jpeg, .png">
    <div id="preview">
        <h3>預覽</h3>
        <img src="/product_Img/{{ $data->img_link }}" id="image"></img>
    </div>
    @endif
    <h3>刪除資料</h3>
    <input type="checkbox" name="del" id="del">
    <label for='del'>刪除</label><br>
    <button id="send">送出</button>  
    </form>
</div>
@endsection
