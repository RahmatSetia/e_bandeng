@extends('layouts.app')

@section('content')

<div class="container my-5">
    <div class="row">

        <div class="col-lg-3 mb-4">
            <div class="card bandeng-profile-nav-card p-4">

                <div class="text-center">
                    <div style="padding: 5 5 5 5;">
                        @role('user')
                        <p style="font-weight: bold;">USER</p>
                        @endrole

                        @role('admin')
                        <p style="font-weight: bold;">ADMIN</p>
                        @endrole

                        @role('superadmin')
                        <p style="font-weight: bold;">Super ADMIN</p>
                        @endrole


                        @if ($user->profile_picture)
                        <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="User Avatar" class="bandeng-image-avatar rounded mb-2">
                        @else
                        <img src="{{ asset('images/profile/avatar.png') }}" alt="Default Avatar" class="bandeng-image-avatar rounded mb-2">
                        @endif
                        <p class="mb-0 fw-bold mt-2">Halo, {{ $user->full_name }}</p>
                        <small class="text-white-50">{{ $user->email }}</small>
                    </div>
                </div>

                <hr class="bandeng-divider">

                <div class="list-group bandeng-profile-list-group" role="tablist">

                    <a class="list-group-item bandeng-list-item-tab active" id="nav-bio-tab" data-bs-toggle="list" href="#nav-bio" role="tab" aria-controls="nav-bio">
                        <i class="fas fa-address-card me-2"></i> Biodata Diri
                    </a>
                    <a class="list-group-item bandeng-list-item-tab" id="nav-addreses-tab" data-bs-toggle="list" href="#nav-addreses" role="tab" aria-controls="nav-addreses">
                        <i class="fas fa-map-marker-alt me-2"></i> Daftar Alamat
                    </a>
                    <a class="list-group-item bandeng-list-item-tab" id="nav-changePass-tab" data-bs-toggle="list" href="#nav-changePass" role="tab" aria-controls="nav-changePass">
                        <i class="fas fa-lock me-2"></i> Ubah Password
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card bandeng-checkout-card p-4">
                <div class="tab-content" id="nav-tabContent">

                    <!-- biodata -->
                    @include('users.user-details.biodata')

                    <!-- address-->
                    @include('users.user-details.addresses')

                    <!-- change password -->
                    @include('users.user-details.change-password')

                </div>
            </div>
        </div>
    </div>
</div>

<!-- modal add address -->
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">
            <form method="POST" action="{{ route('address.add') }}">
                @csrf
                <div class="modal-header bandeng-modal-header">
                    <h5 class="modal-title bandeng-modal-title" id="addAddressModalLabel">
                        <i class="fas fa-plus-circle me-1"></i> Tambah Alamat Baru
                    </h5>
                    <button type="button" class="btn-close bandeng-btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body bandeng-modal-body">

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="label" class="bandeng-form-label pt-2">Label Alamat (Contoh: Rumah/Kantor)</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control bandeng-form-control" id="label" name="label" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="recipient_name" class="bandeng-form-label pt-2">Nama Penerima</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control bandeng-form-control" id="recipient_name" name="recipient_name" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="phone" class="bandeng-form-label pt-2">Nomor Telepon</label>
                        </div>
                        <div class="col-md-8">
                            <input type="tel" class="form-control bandeng-form-control" id="phone" name="phone" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="province" class="bandeng-form-label pt-2">Provinsi</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control bandeng-form-control" id="province" name="province" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="city" class="bandeng-form-label pt-2">Kota</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control bandeng-form-control" id="city" name="city" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="postal_code" class="bandeng-form-label pt-2">Kode Pos</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control bandeng-form-control" id="postal_code" name="postal_code" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="address" class="bandeng-form-label pt-2">Alamat Lengkap (Jalan, Detail)</label>
                        </div>
                        <div class="col-md-8">
                            <textarea class="form-control bandeng-form-control" id="address" name="address" rows="3" required></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bandeng-modal-footer">
                    <button type="button" class="btn bandeng-modal-btn-close" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-beli-sekarang">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end modal add address -->

<!-- modal del address -->
<div class="modal fade" id="delAddressModal" tabindex="-1" aria-labelledby="delAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">
            <form method="POST" action="{{ route('address.del') }}">
                @csrf
                <input type="hidden" name="address_id" id="deleteAddressId">
                <div class="modal-header bandeng-modal-header">
                    <h5 class="modal-title bandeng-modal-title" id="delAddressModalLabel">
                        <i class="fas fa-circle-minus me-1"></i> Hapus Alamat
                    </h5>
                    <button type="button" class="btn-close bandeng-btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p>Apakah Anda yakin untuk menghapus alamat ini? Anda tidak dapat mengembalikan alamat yang sudah dihapus.</p>
                    <p></p>
                </div>

                <div class="modal-footer bandeng-modal-footer">
                    <button type="button" class="btn bandeng-modal-btn-close" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnDeleteAddress" class="btn btn-beli-sekarang">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end modal del address -->

<!-- for parsing id address by user id -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const delAddressModal = document.getElementById('delAddressModal');
        delAddressModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget; // tombol yang diklik
            const addressId = button.getAttribute('data-id');

            // Tampilkan di teks modal
            const modalItemId = delAddressModal.querySelector('#modalItemId');
            modalItemId.textContent = addressId;

            // Isi input hidden form
            const inputId = delAddressModal.querySelector('#deleteAddressId');
            inputId.value = addressId;
        });
    });
</script>


@endsection