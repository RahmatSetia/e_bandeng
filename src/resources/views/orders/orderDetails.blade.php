@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-3">
            <div>
                <h1 class="fw-light mb-0">Transaksi #{{ $orderData->id }}</h1>
                <p class="text-muted mb-0 small">Tanggal Pesan: {{ $orderData->created_at }}</p>
            </div>
            <div class="text-end">
                <span class="badge rounded p-2 fw-bold fs-6 status-badge" style="background-color: #C75B7A; color: white;">
                    {{ $orderData->status }}
                </span>
            </div>
        </div>

        <div class="col-lg-8 mb-1">
            <div class="card bandeng-checkout-card p-4 mb-3">
                <h2 class="bandeng-checkout-title mb-4"><i class="fas fa-truck me-2"></i> Alamat pengiriman</h2>
                <div class="row">
                    <div class="col">
                        <p>{{$addressLine}}</p>
                    </div>
                </div>
            </div>

            @foreach ($products as $index => $product)
            <div class="card bandeng-checkout-card p-3 mb-1">
                <h4>Pesanan {{ $loop->iteration }}</h4>
                <div class="card-body bandeng-cart-body d-flex align-items-start">

                    <div class="product-thumb-container me-3">
                        <img src="{{ asset('images/products/' . $product->image . '.jpg') }}"
                            class="bandeng-cart-thumb"
                            alt="{{ $product->name }}">
                    </div>

                    <div class="flex-grow-1">
                        <p class="bandeng-cart-product-name mb-0">{{ $product->name }}</p>
                    </div>

                    <div class="text-end ms-3">
                        <p class="bandeng-cart-price mb-2">
                            {{ $items[$index]['quantity'] }} x Rp
                            <span class="price">{{ number_format($product->price, 0, ',', '.') }}</span>
                        </p>
                    </div>
                </div>
            </div>
            @endforeach

        </div>

        <div class="col">
            <div class="card bandeng-checkout-card p-4 bandeng-summary-sticky">
                <h2 class="bandeng-checkout-title mb-4"><i class="fas fa-receipt me-2"></i> Ringkasan Pesanan</h2>

                <div class="bandeng-summary-cost">

                    <div class="d-flex justify-content-between mb-2">
                        <span class="bandeng-cost-label">Subtotal Produk</span>
                        <span class="bandeng-cost-value">Rp {{ number_format($orderData->subtotal_products, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="bandeng-cost-label">Biaya Pengiriman</span>
                        <span id="shipping-cost">Rp {{ number_format($orderData->cost_delivery, 0, ',', '.') }}</span>
                    </div>
                </div>

                <h3 class="bandeng-checkout-title mt-4 mb-3"><i class="fas fa-wallet me-2"></i> Metode Pembayaran</h3>

                <div class="form-check mb-4">
                    <input class="form-check-input bandeng-radio-input" type="radio" name="payment_method" id="qris" value="QRIS" checked>
                    <label class="form-check-label bandeng-radio-label" for="qris">
                        QRIS
                    </label>
                </div>

                <div>
                    <label for="notes" class="bandeng-form-label">Catatan untuk Penjual</label>
                    <textarea class="form-control bandeng-form-control" id="notes" name="notes" rows="2">{{ $orderData->notes }}</textarea>
                </div>

                <div class="bandeng-summary-total pt-3 mt-3">
                    <div class="d-flex justify-content-between">
                        <h4 class="bandeng-total-label-final">Total Bayar</h4>
                        <h4 class="bandeng-total-price-final">Rp {{ number_format($orderData->total_price, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling kustom untuk konsistensi branding */
    .text-custom {
        color: #C75B7A !important;
    }

    .bg-custom {
        background-color: #C75B7A !important;
    }

    .btn-custom {
        background-color: #C75B7A;
        color: white;
        border: 1px solid #C75B7A;
        transition: all 0.2s ease;
    }

    .btn-custom:hover {
        background-color: #a34862;
        color: white;
        border-color: #a34862;
    }

    .btn-outline-custom {
        color: #C75B7A;
        border-color: #C75B7A;
        transition: all 0.2s ease;
    }

    .btn-outline-custom:hover {
        background-color: #C75B7A;
        color: white;
    }

    .border-bottom-light {
        border-bottom: 1px solid #f0f0f0 !important;
    }

    .status-badge {
        /* Meningkatkan visibilitas badge status */
        box-shadow: 0 4px 8px rgba(199, 91, 122, 0.3);
    }
</style>
@endsection