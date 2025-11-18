@extends('layouts.app')

@section('content')

<div>
    <div>
        <div class="container shadow-lg p-4 mt-4">
            <div class="row">
                <div>
                    <h2>Produk Kami</h2>
                </div>

                <div>
                    @role('admin')
                    <div class="d-grid mb-3">
                        <a href="" class="btn btn-beli" data-bs-toggle="modal" data-bs-target="#addProductModal">Tambah Produk</a>
                    </div>
                    @endrole
                </div>

                @if ($products->isEmpty())
                <p>Tidak ada produk tersedia.</p>
                @endif

                @foreach ($products as $product)
                <div class="col-md-3 mb-3">
                    <div class="card product-card" href="">
                        <img src="{{ asset('images/products/' . $product['image']) . '.jpg' }}" class="card-img-top product-img" alt="{{ $product['name'] }}">
                        <div class="card-body">
                            <h5 class="card-title product-title">{{ $product['name'] }}</h5>
                            <p class="product-price">Rp {{ $product['price'] }}</p>
                            <div>
                                @if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('superadmin'))
                                <div class="d-grid mt-3">
                                    <p>{{ $product['description'] }}</p>
                                    <div class="row">
                                        <div class="col-md-9">
                                            <a href="{{ route('products.show', $product['id']) }}" class="btn btn-beli">Detail</a>
                                        </div>
                                        <div class="col">
                                            <form action="{{ route('admin.removeProduct', $product['id']) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn border-1 p-0 m-0 btn-delete-item"><i class="bi bi-trash me-3"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="d-grid mt-3">
                                    <p>{{ $product['description'] }}</p>
                                    <a href="{{ route('products.show', $product['id']) }}" class="btn btn-beli">Detail</a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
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
<!-- end modal add product -->
@endsection