@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">
                    <h5>Order #{{ $orderData->id }}</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Status Order:</strong>
                            <span class="badge bg-{{ $orderData->status === 'pending' ? 'warning' : ($orderData->status === 'processing' ? 'info' : 'success') }}">
                                {{ ucfirst($orderData->status) }}
                            </span>
                        </div>

                        <div class="col-md-6">
                            @if($payment)
                            <strong>Status Pembayaran:</strong>
                            <span class="badge bg-{{ $payment->isPending() ? 'warning' : ($payment->isSuccess() ? 'success' : 'danger') }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                            @endif
                        </div>
                    </div>

                    @if($payment && $payment->paid_at)
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Dibayar pada: {{ $payment->paid_at->format('d M Y H:i') }}
                        <br>
                        <small>Metode: {{ strtoupper($payment->payment_method ?? '-') }}</small>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h5>Alamat Pengiriman</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $addressLine }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Detail Pesanan</h5>
                </div>
                <div class="card-body">
                    @foreach($items as $index => $item)
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            @if(isset($products[$index]) && $products[$index]->image)
                            <img src="{{ asset('images/products/' . $products[$index]->image . '.jpg') }}" class="img-fluid rounded" alt="{{ $products[$index]->name }}">
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-1">{{ $products[$index]->name ?? 'Product' }}</h6>
                            <small class="text-muted">Qty: {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                        </div>
                        <div class="col-md-4 text-end">
                            <strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    @if(!$loop->last)
                    <hr>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bandeng-checkout-card bandeng-summary-sticky">
                <div class="card-header">
                    <h5>Ringkasan Pembayaran</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal Produk</span>
                        <span>Rp {{ number_format($orderData->total_price - $orderData->cost_delivery, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Ongkos Kirim</span>
                        <span>Rp {{ number_format($orderData->cost_delivery, 0, ',', '.') }}</span>
                    </div>
                    <hr>
                    <div>
                        <label for="notes" class="bandeng-form-label mb-2">Catatan untuk Penjual</label>
                        <textarea class="form-control bandeng-form-control" id="notes" name="notes" rows="2">{{ $orderData->notes }}</textarea>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total Pembayaran</strong>
                        <strong>Rp {{ number_format($orderData->total_price, 0, ',', '.') }}</strong>
                    </div>

                    @if($payment)
                    @if($payment->isPending() && $payment->snap_token)
                    <button id="pay-button" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-credit-card"></i> Bayar Sekarang
                    </button>
                    <small class="text-muted d-block text-center">
                        Bayar sebelum: {{ $payment->expired_at->format('d M Y H:i') }}
                    </small>
                    @elseif($payment->isSuccess())
                    <div class="alert alert-success mb-0">
                        <i class="fas fa-check-circle"></i> <strong>Pembayaran Berhasil</strong>
                        <br>
                        <small>Transaction ID: {{ $payment->transaction_id }}</small>
                    </div>
                    @elseif($payment->isFailed())
                    <div class="alert alert-danger mb-0">
                        <i class="fas fa-times-circle"></i> <strong>Pembayaran Gagal/Dibatalkan</strong>
                    </div>
                    @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($payment && $payment->isPending() && $payment->snap_token)
{{-- Gunakan sandbox untuk testing, production untuk live --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
    const payButton = document.getElementById('pay-button');

    payButton.addEventListener('click', function() {
        payButton.disabled = true;
        payButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat...';

        window.snap.pay('{{ $payment->snap_token }}', {
            onSuccess: function(result) {
                console.log('Payment success:', result);
                alert('Pembayaran berhasil! Halaman akan dimuat ulang.');
                window.location.reload();
            },
            onPending: function(result) {
                console.log('Payment pending:', result);
                alert('Menunggu pembayaran Anda');
                window.location.reload();
            },
            onError: function(result) {
                console.log('Payment error:', result);
                alert('Terjadi kesalahan dalam pembayaran');
                payButton.disabled = false;
                payButton.innerHTML = '<i class="fas fa-credit-card"></i> Bayar Sekarang';
            },
            onClose: function() {
                console.log('Payment popup closed');
                payButton.disabled = false;
                payButton.innerHTML = '<i class="fas fa-credit-card"></i> Bayar Sekarang';
            }
        });
    });
</script>
@endif
@endsection