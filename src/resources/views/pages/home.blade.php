@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="hero">
    <div class="text-center">
        <h1 class="display-4 fw-bold">Nikmati Kelezatan Oleh-Oleh Khas Semarang</h1>
        <p class="lead">Bandeng Presto Bu Darmono – Oleh-oleh legendaris Semarang</p>
        <a href="{{ route('products.index') }}" class="btn btn-custom btn-lg mt-3">Belanja Sekarang</a>
    </div>
</section>

<!-- Produk -->
<section id="produk" class="py-5">
    <div class="container text-center">
        <h2 class="mb-4" style="color: #feffffff;">Produk Unggulan</h2>
        <div class="row g-4">

            @foreach ($displayProducts as $display)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('images/products/' . $display[0]->image . '.jpg') }}" class="card-img-top" height="250" alt="Bandeng Presto Original">
                    <div class="card-body">
                        <h5 class="card-title">{{ $display[0]->name }}</h5>
                        <p class="card-text">Caption</p>
                        <a href="{{ route('products.show', $display[0]->id) }}" class="btn btn-custom">Beli Sekarang</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection