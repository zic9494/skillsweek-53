@extends("layout.main")
@section("main")
<form action="/search/{{ $what }}/{{ $right }}" method="post" accept-charset="UTF-8">
    @if($right==0)
        @include("layout.time_count")
    @endif
    @csrf
    @if($what=='member')
    <h2>排序</h2>
    <input list="order_by" name="order_by">
    <datalist id="order_by">
        <option value="id">ID</option>
        <option value="account">帳號</option>
        <option value="name">名字</option>
    </datalist>
    <input list="up_down" name="order">
    <datalist id="up_down">
        <option value='asc'>升冪</option>
        <option value='desc'>降冪</option>
    </datalist>
    <h2>查詢</h2>
    <input list="search_by" name="search_by">
    <datalist id="search_by">
        <option value="id">ID</option>
        <option value="account">帳號</option>
        <option value="name">名字</option>
    </datalist>
    @elseif ($what=='product' || $what=='edit_product')
    <h2>查詢</h2>
    <input list="search_by" name="search_by">
    <datalist id="search_by">
        <option value="id">ID</option>
        <option value="name">名字</option>
        <option value="prince">價格</option>
        <option value="updated_at">更新日期</option>
    </datalist>
    <input list="up_down" name="order">
    <datalist id="up_down">
        <option value='asc'>升冪</option>
        <option value='desc'>降冪</option>
    </datalist>
    @endif
    <input type="text" name="search">
    <button>送出</button>
</form>
@endsection