@extends('layouts.app')
@section('content')
<div class="container shadow-lg p-4 mt-4">
    <h1>Keranjangmu</h1>
    @if($cartItems->isEmpty())
    <p>Keranjangmu masih kosong
        <a href="{{ route('products.index') }}" class="btn btn-primary">Beli Sekarang</a>
    </p>
    @else
    @foreach ($cartItems as $item)
    <div class="container">
        <div class="row justify-content-center">
            <div class="col">
                <div class="card bandeng-cart-group mb-2">

                    <div class="card-header bandeng-cart-header d-flex align-items-center">
                        <label class="form-check-label bandeng-seller-label">
                            <i class="fas fa-store me-1 text-success"></i>
                            <span class="bandeng-cart-seller fw-bold">Bandeng Bu Darmono</span>
                        </label>
                    </div>

                    <div class="card-body bandeng-cart-body">
                        <div class="d-flex align-items-start">

                            <div class="d-flex flex-grow-1 align-items-start">
                                <div class="product-thumb-container me-3">
                                    <img src="{{ asset('images/products/' . $item->product->image . '.jpg') }}" class="bandeng-cart-thumb" alt="{{ $item->product->name }}">
                                </div>

                                <div class="flex-grow-1">
                                    <p class="bandeng-cart-product-name mb-0">{{ $item->product->name }}</p>
                                </div>

                                <div class="text-end ms-3">
                                    <p class="bandeng-cart-price mb-2">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>

                                    <div class="d-flex align-items-center justify-content-end bandeng-cart-actions">
                                        <i class="bi bi-heart bandeng-cart-icon me-2" title="Wishlist"></i>

                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn border-0 p-0 m-0"
                                                title="Hapus"
                                                style="background: none;">

                                                <i class="bi bi-trash bandeng-cart-icon me-3"></i>
                                            </button>
                                        </form>


                                        <div class="input-group bandeng-qty-input">
                                            <form action="{{ route('cart.qtyMinus', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button class="btn btn-sm bandeng-qty-btn bandeng-qty-minus" type="submit">-</button>
                                            </form>

                                            <input type="text" class="form-control form-control-sm bandeng-qty-value text-center" value="{{ $item->quantity }}">
                                            <!-- call route qtyAdd -->

                                            <form action="{{ route('cart.qtyAdd', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button class="btn btn-sm bandeng-qty-btn bandeng-qty-plus" type="submit">+</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    @endif



</div>
@endsection