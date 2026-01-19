@extends('layouts.app')

@section('content')

<div class="container">
    <h1 class="mb-4 fw-light">Semua Pesanan</h1>
    <hr>
    <div class="col">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white fw-bold">Pesanan</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Jumlah Pesan</th>
                                <th>Total</th>
                                <th>Subtotal Produk</th>
                                <th>Biaya Peniriman</th>
                                <th>Tanggal Pesan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                            <tr>
                                <td>#ORD00{{ $order->id }}</td>
                                <td>{{ $order->user->full_name }}</td>
                                <td>{{ $order->orderItems->count() }}</td>
                                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($order->subtotal_products, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($order->cost_delivery, 0, ',', '.') }}</td>
                                <!-- fromat tanggal -->
                                <td>{{ $order->order_date }}</td>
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
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="" class="text-custom text-decoration-none fw-bold">Lihat Semua Pesanan <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>


@endsection