@extends('layout.main')

@section('main')
@vite(['resources/css/app.css', 'resources/js/sec.js'])
<div>
    <h1>咖啡商品展示系統</h1>
        @if(!$right)
            @include("layout.time_count")
        <form action="/product_config">
            <button>商品管理</button>
        </form>
        <form action="/member_config">
            <button>會員管理</button>
        </form>
        @endif
</div>
<form action="/finder/product/{{ $right }}">
    <button>查詢</button>
</form>
@include('layout.muen')
@endsection
