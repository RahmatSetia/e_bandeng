@extends('layouts.app')

@section('content')
<div class="container">

    <h1 class="mb-4" style="font-weight: bold; color: #feffffff;">Dashboard Analitik Penjualan</h1>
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
                    <small class="fw-bold mt-2 d-block">+12.5% dari bulan lalu</small>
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
                    <small class="fw-bold mt-2 d-block">+5.2% dari bulan lalu</small>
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
                    <small class="fw-bold mt-2 d-block">Perlu diisi ulang segera!</small>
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
                                    <th>Jumlah Pesan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <!-- <th>Aksi</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                <tr>
                                    <td>#ORD00{{ $order->id }}</td>
                                    <td>{{ $order->user->full_name }}</td>
                                    <td>{{ $order->orderItems->count() }}</td>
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
                                    <!-- <td><a href="#" class="btn btn-sm btn-outline-secondary">Detail</a></td> -->
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('admin.allOrders') }}" class="text-white text-decoration-none fw-bold ">Lihat Semua Pesanan <i class="bi bi-arrow-right"></i></a>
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
                                    <th>Tampil di Home</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                <tr>
                                    <td>#PROD00{{ $product->id }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>
                                        <div class="form-check form-switch d-inline-block">
                                            <input class="form-check-input toggle-home-product" type="checkbox" role="switch"
                                                   data-id="{{ $product->id }}"
                                                   {{ in_array($product->id, $homeProductIds) ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-outline-secondary btn-add-stock" 
                                           data-id="{{ $product->id }}" 
                                           data-name="{{ $product->name }}"
                                           data-bs-toggle="modal" 
                                           data-bs-target="#addProductStockModal">+</a>
                                        <a href="{{ route('admin.deleteProduct', $product->id) }}" class="btn btn-sm btn-outline-secondary">Hapus</a>
                                    </td>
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

            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white fw-bold">Data Kategori</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                <tr>
                                    <td>#CAT00{{ $category->id }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->description }}</td>
                                    <td>
                                        <a href="{{ route('admin.deleteCategory', $category->id) }}" class="btn btn-sm btn-outline-secondary">Hapus</a>
                                    </td>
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
                    <a class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="bi bi-plus-circle me-2 text-custom"></i> Tambah Produk Baru
                    </a>
                    <a class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="bi bi-plus-circle me-2 text-custom"></i> Tambah Kategori Baru
                    </a>
                    <!-- <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-truck me-2 text-custom"></i> Konfirmasi Pengiriman
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-graph-up me-2 text-custom"></i> Laporan Keuangan
                    </a>
                    <a href="#" class="list-group-item list-group-item-action text-danger">
                        <i class="bi bi-bell-fill me-2 text-danger"></i> Cek Komplain Pelanggan
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- modal add category -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">
            <div class="modal-header bandeng-modal-header">
                <h5 class="modal-title" id="addCategoryModalLabel">Tambah Kategori Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bandeng-modal-body">
                <form id="addCategoryForm" method="POST" action="{{ route('admin.addCategory') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="categoryName" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" id="categoryName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="categoryDescription" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="categoryDescription" name="description"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- modal add product-stock by id -->
<div class="modal fade" id="addProductStockModal" tabindex="-1" aria-labelledby="addProductStockModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">
            <div class="modal-header bandeng-modal-header">
                <h5 class="modal-title" id="addProductStockModalLabel">Tambah Stok Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bandeng-modal-body">
                <form id="addProductStockForm" method="POST" action="{{ route('admin.addProductStock') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="stockProductName" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="stockProductName" readonly>
                        <input type="hidden" name="product_id" id="stockProductId">
                    </div>
                    <div class="mb-3">
                        <label for="stockQuantity" class="form-label">Tambah Stok</label>
                        <input type="number" class="form-control" id="stockQuantity" name="quantity" required min="1">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- modal add product -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">
            <form method="POST" action="{{ route('admin.addProduct') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bandeng-modal-header">
                    <h5 class="modal-title bandeng-modal-title" id="addProductModalLabel">
                        <i class="fas fa-plus-circle me-1"></i> Produk Baru
                    </h5>
                    <button type="button" class="btn-close bandeng-btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body bandeng-modal-body">

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="name" class="bandeng-form-name pt-2">Kategori</label>
                        </div>
                        <div class="col-md-8">
                            <div class="form-floating">
                                <select class="form-select" id="floatingSelect" name="category_id" required>
                                    @foreach ($categories as $category)
                                    <option value={{ $category->id }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <label for="floatingSelect">Pilih kategori</label>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="name" class="bandeng-form-name pt-2">Nama</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control bandeng-form-control" id="name" name="name" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="description" class="bandeng-form-product-description pt-2">Deskripsi</label>
                        </div>
                        <div class="col-md-8">
                            <textarea class="form-control bandeng-form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="price" class="bandeng-form-product-price pt-2">Harga</label>
                        </div>
                        <div class="col-md-8">
                            <input type="number" class="form-control bandeng-form-control" id="price" name="price" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="stock" class="bandeng-form-product-stock pt-2">Stok</label>
                        </div>
                        <div class="col-md-8">
                            <input type="number" class="form-control bandeng-form-control" id="stock" name="stock" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="image" class="bandeng-form-name pt-2">Gambar</label>
                        </div>
                        <div class="col-md-8">
                            <input type="file" class="form-control bandeng-form-control" id="image" name="image" accept="image/png" required>
                        </div>
                    </div>

                </div>

                <div class="modal-footer bandeng-modal-footer">
                    <button type="button" class="btn bandeng-modal-btn-close" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-beli-sekarang">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle add stock modal data
        const addStockButtons = document.querySelectorAll('.btn-add-stock');
        const productIdInput = document.getElementById('stockProductId');
        const productNameInput = document.getElementById('stockProductName');

        addStockButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                
                if(productIdInput) productIdInput.value = id;
                if(productNameInput) productNameInput.value = name;
            });
        });

        // Handle toggle home product (featured status)
        const toggleHomeCheckboxes = document.querySelectorAll('.toggle-home-product');
        toggleHomeCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const productId = this.getAttribute('data-id');
                const isFeatured = this.checked ? 1 : 0;

                fetch("{{ route('admin.toggleHomeProduct') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        is_featured: isFeatured
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        alert(data.message || 'Gagal memperbarui status produk unggulan');
                        this.checked = !this.checked;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan koneksi');
                    this.checked = !this.checked;
                });
            });
        });
    });
</script>

@endsection