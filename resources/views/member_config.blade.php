@extends('layout.main')
@section("main")
@include("layout.time_count")
<div>
    <h1>使用者管理</h1>
    <form action='/finder/member/1'>
        <button>查詢</button>
    </form>
    <form action="/add/member">
        <button>新增</button>
    </form>
    @foreach($members as $member)
    <div>
        <h3>流水號: {{ $member-> id }}</h3>
        <h2>名字 :{{ $member->name }}</h2>
        <h2>帳戶 :{{ $member->account }}</h2>
        <h3>密碼 :{{ $member->passwd }}</h3>
        @if($member->right=='0')
        <h3>身分別 :管理員<h3>
        @else
        <h3>身分別 :一般使用者<h3>
        @endif
        @if($member->id!=1)
        <form action="/edit/member/{{ $member->id }}/">
            <button>編輯</button>
        </form>
        @endif
    </div>
    @endforeach
</div>
@endsection