@extends("layout.main")
@section("main")
@include("layout.time_count")
<h1>商品管理</h1>
<form action="/finder/edit_product/0">
    <button>查詢</button>
</form>

<form action="/add/product">
    <button>新增</button>
</form>
@include('layout.muen')
@endsection