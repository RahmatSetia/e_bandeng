@extends('layouts.app')

@section('content')

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card frosted-detail-card p-4 p-md-5">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <img src="{{ asset('images/products/' . $product->image) . '.jpg'}}" class="img-fluid product-detail-img" alt="{{ $product->name }}">
                    </div>
                    <div class="col-md-6 product-details">
                        <h1 class="product-name">{{ $product->name }}</h1>
                        <p class="product-category">Kategori: {{ $category}}</p>

                        <h2 class="product-price-detail mt-4">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>

                        <div class="mt-4">
                            <div class="col" style="display: flex; justify-content: space-between; align-items: center;">
                                <h5 class="fw-bold">Deskripsi</h5>
                                <p class="product-stock">Stok : {{ $product->stock }}</p>
                            </div>

                            <p class="product-description">{{ $product->description }}</p>
                        </div>

                        <div class="gap-2" style="display: flex; justify-content: space-between;">

                            <form action="{{ route('checkout.buyNow') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button class="btn btn-beli-sekarang" type="submit">
                                    Beli Sekarang
                                </button>
                            </form>

                            <form class="d-inline" action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-keranjang" type="submit">
                                    Tambah ke Keranjang
                                </button>
                                  
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection