@extends('layouts.app')

@section('content')

<div>
    <div>
    <div class="container shadow-lg p-4 mt-4">
        <div class="row">
            <div>
                <h2>Produk Kami</h2>
            </div>
            @if ($products->isEmpty())
                <p>Tidak ada produk tersedia.</p>
            @endif

            @foreach ($products as $product)
            <div class="col-md-3 mb-3">
                <div class="card product-card" href="">
                    <img src="{{ asset('images/products/' . $product['image']) . '.jpg' }}" class="card-img-top product-img" alt="{{ $product['name'] }}">
                    <div class="card-body">
                        <h5 class="card-title product-title">{{ $product['name'] }}</h5>
                        <p class="product-price">Rp {{ $product['price'] }}</p>
                        <div class="d-grid mt-3">
                            <p>{{ $product['description'] }}</p>
                            <a href="{{ route('products.show', $product['id']) }}" class="btn btn-beli">Detail</a>
                        </div>  
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
</div>

@endsection