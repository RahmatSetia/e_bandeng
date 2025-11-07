@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-8">
            <div class="card bandeng-profile-nav-card p-4">
                <h2>🎉 Pesanan Berhasil Dibuat!</h2>
                <p>ID Pesanan: <strong>#{{ $order->id }}</strong></p>
                <p>Total Bayar: <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></p>
                <p>Status Pembayaran: unpaid</p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-3">Kembali ke Beranda</a>
            </div>
        </div>

        <div class="col">
            <div class="card bandeng-profile-nav-card p-4">
                <h3>QR code: </h3>
                <div class="d-flex justify-content-center align-items-center">
                    <img alt="QR Hello World"
                        src="{{ asset('images/qrcode.jpg') }}"
                        width="200" height="200" />
                </div>
            </div>
        </div>
    </div>
</div>
@endsection