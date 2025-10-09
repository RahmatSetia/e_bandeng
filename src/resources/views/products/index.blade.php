@extends('layouts.app')

@section('content')

<div>
    <div class="container">
        <div class="row">
            @foreach ($products as $product)
            <div class="col-md-3 mb-3">
                <div class="card product-card">
                    <img src="{{ asset('images/products/' . $product['image']) . '.jpg' }}" class="card-img-top product-img" alt="{{ $product['name'] }}">
                    <div class="card-body">
                        <h5 class="card-title product-title">{{ $product['name'] }}</h5>
                        <p class="product-price">Rp {{ $product['price'] }}</p>
                        <div class="d-grid mt-3">
                            <a href="#" class="btn btn-beli">Beli Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection