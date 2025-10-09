@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="hero">
    <div class="text-center">
        <h1 class="display-4 fw-bold">Nikmati Kelezatan Oleh-Oleh Khas Semarang</h1>
        <p class="lead">Bandeng Presto Bu Darmono – Oleh-oleh legendaris Semarang</p>
        <a href="#produk" class="btn btn-custom btn-lg mt-3">Belanja Sekarang</a>
    </div>
</section>

<!-- Produk -->
<section id="produk" class="py-5">
    <div class="container text-center">
        <h2 class="mb-4">Produk Unggulan</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('images/produk1.jpg') }}" class="card-img-top" alt="Bandeng Presto Original">
                    <div class="card-body">
                        <h5 class="card-title">Bandeng Presto Original</h5>
                        <p class="card-text">Rasa autentik khas Semarang.</p>
                        <a href="#" class="btn btn-custom">Beli Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('images/produk2.jpg') }}" class="card-img-top" alt="Bandeng Duri Lunak">
                    <div class="card-body">
                        <h5 class="card-title">Bandeng Duri Lunak</h5>
                        <p class="card-text">Lezat dan mudah dinikmati semua umur.</p>
                        <a href="#" class="btn btn-custom">Beli Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('../resources/images/products/PRESTO.jpg') }}" class="card-img-top" alt="Paket Oleh-Oleh">
                    <div class="card-body">
                        <h5 class="card-title">Paket Oleh-Oleh</h5>
                        <p class="card-text">Pilihan hemat untuk keluarga.</p>
                        <a href="#" class="btn btn-custom">Beli Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection