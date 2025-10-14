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
                            <h5 class="fw-bold">Deskripsi Produk</h5>
                            
                            <p class="product-description">{{ $product->description }}</p>
                            <p class="product-stock">Stok Tersedia: **{{ $product->stock }}**</p>
                        </div>
                        
                        <div class="d-grid gap-2 mt-5">
                            <button class="btn btn-beli-sekarang" type="button">Beli Sekarang</button>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-keranjang" type="submit">Tambah ke Keranjang</button>
                            </form>

                            <a class="btn btn-keranjang" type="button" method="POST" href="{{ route('cart.add', $product->id) }}">Tambah ke Keranjang</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection