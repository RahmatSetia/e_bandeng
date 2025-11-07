@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <h3>Checkout</h3>
        <div class="col-lg-8 mb-1">
            <div class="card bandeng-checkout-card p-4 mb-3">
                <h2 class="bandeng-checkout-title mb-4"><i class="fas fa-truck me-2"></i> Alamat pengiriman</h2>
                <div class="row">
                    <div class="col">
                        <p id="selected_address_display">{{ $defaultAddressString ?? 'Pilih alamat...' }}</p>
                    </div>
                    <div class="col-md-2">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-primary border-1" data-bs-toggle="modal" data-bs-target="#chooseAddressModal">
                                Pilih
                            </button>
                        </div>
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
                            {{ $items[$index]['qty'] }} x Rp
                            <span class="price">{{ number_format($product->price, 0, ',', '.') }}</span>
                        </p>
                    </div>
                </div>
            </div>
            @endforeach


        </div>

        <div class="col">
            <form action="{{ route('checkout.confirm') }}" method="POST" id="checkoutForm">
                @csrf

                @php
                $ongkir = 15000;
                @endphp

                <div class="card bandeng-checkout-card p-4 bandeng-summary-sticky">
                    <h2 class="bandeng-checkout-title mb-4"><i class="fas fa-receipt me-2"></i> Ringkasan Pesanan</h2>

                    <div class="bandeng-summary-cost">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="bandeng-cost-label">Subtotal Produk</span>
                            <span class="bandeng-cost-value">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="bandeng-cost-label">Biaya Pengiriman</span>
                            <span class="bandeng-cost-value">Rp 15.000</span>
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
                        <textarea class="form-control bandeng-form-control" id="notes" name="notes" rows="2"></textarea>
                    </div>

                    <div class="bandeng-summary-total pt-3 mt-3">
                        <div class="d-flex justify-content-between">
                            <h4 class="bandeng-total-label-final">Total Bayar</h4>
                            <h4 class="bandeng-total-price-final">Rp {{ number_format($total + $ongkir, 0, ',', '.') }}</h4>
                        </div>
                    </div>

                    {{-- Hidden input untuk data --}}
                    <input type="hidden" name="total_price" value="{{ $total + $ongkir }}">
                    <input type="hidden" name="shipping_address_id" id="shipping_address_input" value="">
                    <input type="hidden" name="products" value="{{ json_encode($products) }}">
                    <input type="hidden" name="items" value="{{ json_encode($items) }}">

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-beli-sekarang">
                            Konfirmasi Pesanan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Pilih Alamat -->
<div class="modal fade" id="chooseAddressModal" tabindex="-1" aria-labelledby="chooseAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">

            <div class="modal-header bandeng-modal-header">
                <h5 class="modal-title" id="chooseAddressModalLabel">Pilih Alamat Pengiriman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                @foreach ($addresses as $address)
                <div class="card mb-3 p-3 address-option"
                    onclick="chooseAddress(
                    '{{ $address->id }}',
                    '{{ $address->recipient_name }}',
                    '{{ $address->address }}, {{ $address->city }}, {{ $address->province }}, {{ $address->postal_code }}'
                    )"
                    style="cursor: pointer;">

                    <h5 class="mb-1">
                        {{ $address->recipient_name }}
                        <span class="badge bg-secondary">{{ $address->label }}</span>
                    </h5>

                    <p class="mb-1">{{ $address->address }}, {{ $address->city }}, {{ $address->province }}, {{ $address->postal_code }}</p>
                    <p class="mb-0">Telepon: {{ $address->phone }}</p>
                </div>
                @endforeach
            </div>

        </div>
    </div>
</div>
<!-- end Modal -->

<script>
    function chooseAddress(addressId, name, fullAddress) {
        // Set input hidden hanya ID
        document.getElementById('shipping_address_input').value = addressId;

        // Jika kamu mau tampilkan address terpilih di card utama, contoh:
        document.getElementById('selected_address_display').innerText = name + " - " + fullAddress;

        // Tutup modal
        let modal = bootstrap.Modal.getInstance(document.getElementById('chooseAddressModal'));
        modal.hide();
    }

    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        const addressId = document.getElementById('shipping_address_input').value;

        if (!addressId) {
            e.preventDefault();
            alert("Silakan pilih alamat pengiriman terlebih dahulu.");
            return false;
        }
    });
</script>

@endsection