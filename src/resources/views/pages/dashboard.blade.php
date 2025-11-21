@extends('layouts.app')

@section('content')
<div class="container">

    <h1 class="mb-4 fw-light">Dashboard Analitik Penjualan</h1>
    <hr>

    <!-- pesanan terbaru -->
    <div class="row g-4 mb-4">

        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-currency-dollar fs-3 me-3 text-success p-2 rounded-circle bg-success-subtle"></i>
                        <div>
                            <p class="text-muted mb-0">Total Penjualan</p>
                            <h4 class="fw-bold mb-0">Rp {{ number_format($amountOrders, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                    <small class="text-success fw-bold mt-2 d-block">+12.5% dari bulan lalu</small>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-box-seam fs-3 me-3 text-primary p-2 rounded-circle bg-primary-subtle"></i>
                        <div>
                            <p class="text-muted mb-0">Total Pesanan</p>
                            <h4 class="fw-bold mb-0">{{ $totalOrders }} Pesanan</h4>
                        </div>
                    </div>
                    <small class="text-primary fw-bold mt-2 d-block">+5.2% dari bulan lalu</small>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-layers fs-3 me-3 text-warning p-2 rounded-circle bg-warning-subtle"></i>
                        <div>
                            <p class="text-muted mb-0">Stok Rendah</p>
                            <h4 class="fw-bold mb-0">{{ $productLowStock }} Produk</h4>
                        </div>
                    </div>
                    <small class="text-danger fw-bold mt-2 d-block">Perlu diisi ulang segera!</small>
                </div>
            </div>
        </div>
    </div>

    <!-- product -->
    <div class="row g-4 mb-4">
        <div class="col">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white fw-bold">Pesanan Terbaru</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                <tr>
                                    <td>#ORD00{{ $order->id }}</td>
                                    <td>{{ $order->user->full_name }}</td>
                                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        @switch($order->payment_status)
                                        @case('unpaid')
                                        <span class="badge text-bg-secondary">Pending</span>
                                        @break
                                        @case('refunded')
                                        <span class="badge text-bg-warning">Dikembalikan</span>
                                        @break
                                        @case('paid')
                                        <span class="badge text-bg-success">Selesai</span>
                                        @endswitch
                                    </td>
                                    <td><a href="#" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                                </tr>
                                @endforeach

                                <tr>
                                    <td>#ORD002</td>
                                    <td>Siti Rahayu</td>
                                    <td>Rp 125.000</td>
                                    <td><span class="badge text-bg-success">Selesai</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                                </tr>
                                <tr>
                                    <td>#ORD003</td>
                                    <td>Ahmad Faisal</td>
                                    <td>Rp 80.000</td>
                                    <td><span class="badge text-bg-info">Dikirim</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="" class="text-custom text-decoration-none fw-bold">Lihat Semua Pesanan <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white fw-bold">Data Produk</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Produk</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                <tr>
                                    <td>#PROD00{{ $product->id }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td><a href="#" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('products.index') }}" class="text-custom text-decoration-none fw-bold"></i></a>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white fw-bold">Aksi Cepat Admin</div>
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-plus-circle me-2 text-custom"></i> Tambah Produk Baru
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-truck me-2 text-custom"></i> Konfirmasi Pengiriman
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-graph-up me-2 text-custom"></i> Laporan Keuangan
                    </a>
                    <a href="#" class="list-group-item list-group-item-action text-danger">
                        <i class="bi bi-bell-fill me-2 text-danger"></i> Cek Komplain Pelanggan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white fw-bold">Pesanan Terbaru</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                <tr>
                                    <td>#ORD00{{ $order->id }}</td>
                                    <td>{{ $order->user->full_name }}</td>
                                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        @switch($order->payment_status)
                                        @case('unpaid')
                                        <span class="badge text-bg-secondary">Pending</span>
                                        @break
                                        @case('refunded')
                                        <span class="badge text-bg-warning">Dikembalikan</span>
                                        @break
                                        @case('paid')
                                        <span class="badge text-bg-success">Selesai</span>
                                        @endswitch
                                    </td>
                                    <td><a href="#" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                                </tr>
                                @endforeach

                                <tr>
                                    <td>#ORD002</td>
                                    <td>Siti Rahayu</td>
                                    <td>Rp 125.000</td>
                                    <td><span class="badge text-bg-success">Selesai</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                                </tr>
                                <tr>
                                    <td>#ORD003</td>
                                    <td>Ahmad Faisal</td>
                                    <td>Rp 80.000</td>
                                    <td><span class="badge text-bg-info">Dikirim</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="" class="text-custom text-decoration-none fw-bold">Lihat Semua Pesanan <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white fw-bold">Aksi Cepat Admin</div>
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-plus-circle me-2 text-custom"></i> Tambah Produk Baru
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-truck me-2 text-custom"></i> Konfirmasi Pengiriman
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-graph-up me-2 text-custom"></i> Laporan Keuangan
                    </a>
                    <a href="#" class="list-group-item list-group-item-action text-danger">
                        <i class="bi bi-bell-fill me-2 text-danger"></i> Cek Komplain Pelanggan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection