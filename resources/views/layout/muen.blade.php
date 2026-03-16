@vite(['resources/js/show_picture'])
<div>
@foreach($products as $product)
    <div>
        <h2>{{ $product->id}} {{ $product->name}}</h2>
        <p>{{ $product->description}}</p>
        <a href='{{ $product->link}}'>相關連結</a>
        <h3>價格 :{{ $product->prince}}</h3>
        @if($edit)
        <form action="/edit/product/{{ $product->id }}">
            <button>編輯</button>
        </form>
        @endif
        <h3>更新時間{{ $product->updated_at}}</h3>
    </div>
@endforeach
</div>