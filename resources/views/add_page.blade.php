@extends("layout.main")
@section("main")
@include("layout.time_count")
@vite(['resources/js/return_picture.js'])
<div>
    @if($errors->any())
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    @endif
    <form action="/create/{{ $what }}" method="post" enctype="multipart/form-data">
        @CSRF
        @if($what=="member")
        <h3>名稱</h3>
        <input type="text" name="name">
        <h3>帳號</h3>
        <input type="text" name="account">
        <h3>密碼</h3>
        <input type="text" name="passwd">
        <h3>權限</h3>
        <input type="checkbox" id="right" name="right">
        <label for="right">管理員</label><br>
        @elseif($what=="product")
        <h3>名稱</h3>
        <input type="text" name="name">
        <h3>詳細資料</h3>
        <textarea name="description" rows="5" cols="20">
        </textarea>
        <h3>價格</h3>
        <input type="text" name="price">
        <h3>相關網址</h3>
        <input type="url" name="link">
        <h3>照片</h3>
        <input type="file" name="picture" id="picture">
        <div id="preview"></div>
        <h3>外觀</h3>
        <input type="text" name="style">
        @endif
        <button>送出</button>
    </form>
<div>
@endsection