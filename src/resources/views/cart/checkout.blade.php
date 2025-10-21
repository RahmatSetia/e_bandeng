@extends('layouts.app')
@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <h3>Checkout</h3>
        <div class="col-lg-8 mb-4">
            <div class="card bandeng-checkout-card p-4 mb-4">
                <h2 class="bandeng-checkout-title mb-4"><i class="fas fa-truck me-2"></i> Alamat pengiriman</h2>

                <form>
                    <div class="mb-3">
                        <label for="address" class="bandeng-form-label">Alamat Lengkap</label>
                    </div>
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <b>
                                {{ $user->full_name }}
                            </b>
                            <br>
                            <!-- phone from address -->
                            {{ $addresses->first()->phone }}

                        </div>
                        <div class="col mb-3">
                            <textarea class="form-control bandeng-form-control" id="address" rows="3" required>{{ $addresses->first()->address }}</textarea>
                        </div>
                        <div class="col-md-2 ">
                            <button type="button" class="btn btn-primary border-1">Ubah</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card bandeng-checkout-card p-4">
                <h4>Bandeng bu darmono</h4>

                <form>
                    <div class="mb-3">
                        <label for="address" class="bandeng-form-label">Alamat Lengkap</label>
                        <textarea class="form-control bandeng-form-control" id="address" rows="3" required>Jl. Purwosari IV No. 17 Tambakrejo, Semarang</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="city" class="bandeng-form-label">Kota</label>
                            <input type="text" class="form-control bandeng-form-control" id="city" value="Semarang" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="zip" class="bandeng-form-label">Kode Pos</label>
                            <input type="text" class="form-control bandeng-form-control" id="zip" value="50174" required>
                        </div>
                    </div>

                    <h2 class="bandeng-checkout-title mt-4 mb-3"><i class="fas fa-wallet me-2"></i> Metode Pembayaran</h2>

                    <div class="form-check mb-2">
                        <input class="form-check-input bandeng-radio-input" type="radio" name="payment" id="transfer" checked>
                        <label class="form-check-label bandeng-radio-label" for="transfer">
                            Transfer Bank (BCA / Mandiri)
                        </label>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input bandeng-radio-input" type="radio" name="payment" id="qris">
                        <label class="form-check-label bandeng-radio-label" for="qris">
                            QRIS
                        </label>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="bandeng-form-label">Catatan untuk Penjual</label>
                        <textarea class="form-control bandeng-form-control" id="notes" rows="2"></textarea>
                    </div>
                </form>
            </div>
        </div>

        <div class="col">
            <div class="card bandeng-checkout-card p-4 bandeng-summary-sticky">
                <h2 class="bandeng-checkout-title mb-4"><i class="fas fa-receipt me-2"></i> Ringkasan Pesanan</h2>

                <div class="bandeng-summary-item pb-3 mb-3">
                    <div class="d-flex justify-content-between">
                        <span class="bandeng-item-name">Kompor Gas Portabel (x1)</span>
                        <span class="bandeng-item-price">Rp 95.000</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="bandeng-item-name">Bandeng Presto (x2)</span>
                        <span class="bandeng-item-price">Rp 60.000</span>
                    </div>
                </div>

                <div class="bandeng-summary-cost">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="bandeng-cost-label">Subtotal Produk</span>
                        <span class="bandeng-cost-value">Rp 155.000</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="bandeng-cost-label">Biaya Pengiriman</span>
                        <span class="bandeng-cost-value">Rp 15.000</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="bandeng-cost-label">Diskon Voucher</span>
                        <span class="bandeng-cost-value bandeng-discount">- Rp 10.000</span>
                    </div>
                </div>

                <div class="bandeng-summary-total pt-3 mt-3">
                    <div class="d-flex justify-content-between">
                        <h4 class="bandeng-total-label-final">Total Bayar</h4>
                        <h4 class="bandeng-total-price-final">Rp 160.000</h4>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-beli-sekarang">
                        Konfirmasi Pesanan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection