@extends('layouts.app')

@section('content')

<div class="container shadow-lg p-4 mt-4">
    <h1>Keranjangmu</h1>

    @if($cartItems->isEmpty())
    <p>Keranjangmu masih kosong
        <a href="{{ route('products.index') }}" class="btn btn-primary">Beli Sekarang</a>
    </p>
    @else

    <form id="cartForm" method="POST" action="{{ route('checkout.cart') }}">
        @csrf

        @foreach ($cartItems as $item)
        <div class="container mb-3 cart-item" data-id="{{ $item->id }}" data-price="{{ $item->product->price }}">
            <div class="row justify-content-center">
                <div class="col">
                    <div class="card bandeng-cart-group">

                        <div class="card-header bandeng-cart-header d-flex align-items-center">
                            <label class="form-check-label bandeng-seller-label">
                                <i class="fas fa-store me-1 text-success"></i>
                                <span class="bandeng-cart-seller fw-bold">Bandeng Bu Darmono</span>
                            </label>
                        </div>

                        <div class="card-body bandeng-cart-body d-flex align-items-start">
                            <div class="me-3 d-flex align-items-center">
                                <input type="checkbox" class="form-check-input bandeng-cart-checkbox"
                                    name="selected_items[]" value="{{ $item->product_id }}">
                            </div>

                            <div class="product-thumb-container me-3">
                                <img src="{{ asset('images/products/' . $item->product->image . '.jpg') }}"
                                    class="bandeng-cart-thumb"
                                    alt="{{ $item->product->name }}">
                            </div>

                            <div class="flex-grow-1">
                                <p class="bandeng-cart-product-name mb-0">{{ $item->product->name }}</p>
                            </div>

                            <div class="text-end ms-3">
                                <p class="bandeng-cart-price mb-2">
                                    Rp <span class="price">{{ number_format($item->product->price, 0, ',', '.') }}</span>
                                </p>

                                <div class="d-flex align-items-center justify-content-end bandeng-cart-actions">

                                    {{-- Tombol hapus (tanpa form) --}}
                                    <button type="button"
                                        class="btn border-0 p-0 m-0 btn-delete-item"
                                        data-item-id="{{ $item->id }}"
                                        title="Hapus"
                                        style="background:none;">
                                        <i class="bi bi-trash bandeng-cart-icon me-3"></i>
                                    </button>

                                    {{-- Tombol qty manual --}}
                                    <div class="input-group bandeng-qty-input" style="width: 110px;">
                                        <button type="button" class="btn btn-sm bandeng-qty-btn qty-minus" data-id="{{ $item->id }}">-</button>
                                        <input type="text" class="form-control form-control-sm bandeng-qty-value text-center qty-value" value="{{ $item->quantity }}" readonly>
                                        <button type="button" class="btn btn-sm bandeng-qty-btn qty-plus" data-id="{{ $item->id }}">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        @endforeach

        {{-- Tombol BELI --}}
        <div class="text-end mt-4">
            <button type="button" id="buyButton" class="btn btn-success px-4">BELI</button>
        </div>
    </form>

    <div id="alertSelect" class="alert alert-warning mt-3 d-none" role="alert">
        Pilih terlebih dahulu sebelum beli!
    </div>

    @endif
</div>

{{-- JS Logic --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const csrfToken = "{{ csrf_token() }}";
        const buyButton = document.getElementById('buyButton');
        const alertBox = document.getElementById('alertSelect');
        const cartForm = document.getElementById('cartForm');

        // fungsi tombol + dan -
        document.querySelectorAll('.qty-plus').forEach(btn => {
            btn.addEventListener('click', async e => {
                const parent = e.target.closest('.bandeng-qty-input');
                if (!parent) return;

                const input = parent.querySelector('.qty-value');
                if (!input) return;

                const id = btn.dataset.id;

                try {
                    const response = await fetch(`/cart/qty/add/${id}`, {
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        }
                    });

                    const result = await response.json();

                    if (result.success) {
                        input.value = result.quantity;
                    } else {
                        alert(result.message);
                        input.value = result.quantity;
                    }

                } catch (err) {
                    console.error('Gagal update qty:', err);
                }
            });
        });

        document.querySelectorAll('.qty-minus').forEach(btn => {
            btn.addEventListener('click', async e => {
                const parent = e.target.closest('.bandeng-qty-input');
                if (!parent) return;

                const input = parent.querySelector('.qty-value');
                if (!input) return;

                const id = btn.dataset.id;

                try {
                    const response = await fetch(`/cart/qty/minus/${id}`, {
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                    });

                    const result = await response.json();

                    if (result.success) {
                        input.value = result.quantity;
                    } else {
                        alert(result.message);
                        input.value = result.quantity;
                    }

                } catch (err) {
                    console.error('Gagal update qty:', err);
                }
            });
        });

        // hapus item dari tampilan
        document.querySelectorAll('.btn-delete-item').forEach(btn => {
            btn.addEventListener('click', async e => {
                const itemElement = e.target.closest('.cart-item');
                const itemId = btn.dataset.itemId;

                if (!confirm('Yakin ingin menghapus item ini dari keranjang?')) return;

                try {
                    const response = await fetch(`/cart/remove/${itemId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });

                    const result = await response.json();

                    if (result.success) {
                        itemElement.remove();
                        console.log('Item berhasil dihapus.');
                    } else {
                        alert(result.message || 'Gagal menghapus item dari keranjang.');
                    }

                } catch (err) {
                    console.error('Gagal menghapus item:', err);
                    alert('Terjadi kesalahan saat menghapus item.');
                }
            });
        });

        // tombol BELI
        buyButton.addEventListener('click', () => {
            const selectedItems = [...document.querySelectorAll('input[name="selected_items[]"]:checked')].map(el => {
                const parent = el.closest('.cart-item');
                return {
                    id: el.value,
                    qty: parent.querySelector('.qty-value').value,
                    price: parent.dataset.price
                };
            });

            if (selectedItems.length === 0) {
                alertBox.classList.remove('d-none');
                setTimeout(() => alertBox.classList.add('d-none'), 3000);
                return;
            }

            // kirim data ke server (checkout)
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_data';
            input.value = JSON.stringify(selectedItems);
            cartForm.appendChild(input);

            cartForm.submit();
        });
    });
</script>

@endsection