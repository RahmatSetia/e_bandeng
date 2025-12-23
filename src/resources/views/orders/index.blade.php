@extends('layouts.app')

@section('content')

<div class="container shadow-lg p-4 mt-4">
    <div class="row">
        <div>
            <!-- view orders index -->
            <h2>Daftar Transaksi</h2>
            @if ($orders->isEmpty())
            <p>Tidak ada transaksi tersedia.</p>
            <a class="btn bandeng-btn-primary" href="{{ route('products.index') }}">
                Beli Sekarang
            </a>
            @endif

            @foreach ($orders as $order)
            <div class="container my-3">
                <div class="row justify-content-center">
                    <div class="col">
                        <div class="card bandeng-order-card shadow-sm">
                            <div class="bandeng-order-header d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-shopping-bag me-2 text-success"></i>
                                    <span class="fw-bold me-3">Belanja</span>
                                    <span class="me-3">{{ $order->created_at->format('d M Y') }}</span>
                                    @if ($order->payment_status == 'unpaid')
                                    <span class="badge bandeng-status-badge me-3">Belum Dibayar</span>
                                    @elseif ($order->payment_status == 'paid')
                                    <span class="badge bandeng-status-badge me-3">Dibayar</span>
                                    @elseif ($order->payment_status == 'refunded')
                                    <span class="badge bandeng-status-badge me-3">Dikembalikan</span>
                                    @endif
                                    <span class="text-muted bandeng-order-id">{{ $order->id }}</span>
                                </div>
                                <div class="seller-info">
                                    <i class="fas fa-store text-success me-1"></i>
                                    <span class="bandeng-seller-name">Bandeng Bu Darmono</span>
                                </div>
                            </div>

                            <div class="card-body bandeng-order-body">
                                @php $totalBelanja = 0; @endphp
                                @foreach ($order->orderItems as $item)
                                <div class="row mb-2">
                                    <div class="col-8 d-flex align-items-center">
                                        <img src="{{ asset('images/products/' . $item->product->image . '.jpg') }}" class="bandeng-product-thumb me-3" alt="Produk">
                                        <div>
                                            <p class="bandeng-product-name mb-1">{{ $item->product->name }}</p>
                                            <small class="bandeng-product-qty-price">Qty: {{ $item->quantity }} x Rp{{ number_format($item->product->price) }}</small>
                                        </div>
                                    </div>
                                    @php $totalBelanja += $item->quantity * $item->product->price; @endphp
                                </div>
                                @endforeach
                                <div class="row">
                                    <div class="col-12 text-end d-flex flex-column justify-content-center align-items-end">
                                        <small class="text-muted bandeng-total-label">Total Belanja</small>
                                        <h5 class="bandeng-total-price mb-0">Rp {{ number_format($totalBelanja) }}</h5>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end align-items-center mt-3 pt-3 bandeng-order-actions">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-link bandeng-action-link me-3 p-0">Lihat Detail Transaksi</a>
                                    <button class="btn bandeng-btn-ulas me-2">Ulas</button>
                                    <button class="btn bandeng-btn-beli-lagi me-2">Beli Lagi</button>
                                    <button class="btn btn-outline-secondary bandeng-more-options-btn" type="button">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection