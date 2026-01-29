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
                            <select class="form-select bandeng-form-control" id="province" name="province_id" required>
                                <option value="" disabled selected>Pilih Provinsi</option>
                                @foreach ($province as $provId => $provName)
                                <option value="{{ $provId }}">{{ $provName }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="city" class="bandeng-form-label pt-2">Kota</label>
                        </div>
                        <div class="col-md-8">
                            <select class="form-select bandeng-form-control" id="city" name="city_id" required>
                                <option value="">Pilih Kota</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="district" class="bandeng-form-label pt-2">Kecamatan</label>
                        </div>
                        <div class="col-md-8">
                            <select class="form-select bandeng-form-control" id="district" name="district_id" required>
                                <option value="">Pilih Kecamatan</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="subdistrict" class="bandeng-form-label pt-2">Desa</label>
                        </div>
                        <div class="col-md-8">
                            <select class="form-select bandeng-form-control" id="subdistrict" name="subdistrict_id" required>
                                <option value="">Pilih Desa</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="postal_code" class="bandeng-form-label pt-2">Kode Pos</label>
                        </div>
                        <div class="col-md-8">
                            <input readonly type="text" class="form-control bandeng-form-control" id="postal_code" name="postal_code" required>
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

<!-- Modal Edit Address -->
<div class="modal fade" id="editAddressModal" tabindex="-1" aria-labelledby="editAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">
            <form method="POST" id="editAddressForm">
                @csrf
                @method('PUT')


                <div class="modal-header bandeng-modal-header">
                    <h5 class="modal-title bandeng-modal-title" id="updateAddressModalLabel">
                        <i class="fas fa-plus-circle me-1"></i> Ubah Alamat
                    </h5>
                    <button type="button" class="btn-close bandeng-btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body bandeng-modal-body">

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="label" class="bandeng-form-label pt-2">Label Alamat (Contoh: Rumah/Kantor)</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control bandeng-form-control" id="editLabel" name="label" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="recipient_name" class="bandeng-form-label pt-2">Nama Penerima</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" class="form-control bandeng-form-control" id="editRecipientName" name="recipient_name" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="phone" class="bandeng-form-label pt-2">Nomor Telepon</label>
                        </div>
                        <div class="col-md-8">
                            <input type="tel" class="form-control bandeng-form-control" id="editPhone" name="phone" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="province" class="bandeng-form-label pt-2">Provinsi</label>
                        </div>
                        <div class="col-md-8">
                            <select class="form-select bandeng-form-control" name="province_id" id="editProvince">
                                <option value="">Pilih Provinsi</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="city" class="bandeng-form-label pt-2">Kota/Kabupaten</label>
                        </div>
                        <div class="col-md-8">
                            <select id="editCity" name="city_id" class="form-select bandeng-form-control" required>
                                <option value="">Pilih Kota/Kabupaten</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="district" class="bandeng-form-label pt-2">Kecamatan</label>
                        </div>
                        <div class="col-md-8">
                            <select id="editDistrict" name="district_id" class="form-select bandeng-form-control" required>
                                <option value="">Pilih Kecamatan</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="subdistrict" class="bandeng-form-label pt-2">Desa</label>
                        </div>
                        <div class="col-md-8">
                            <select id="editSubdistrict" name="subdistrict_id" class="form-select bandeng-form-control" required>
                                <option value="">Pilih Desa</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="postal_code" class="bandeng-form-label pt-2">Kode Pos</label>
                        </div>
                        <div class="col-md-8">
                            <input readonly type="text" class="form-control bandeng-form-control" id="editPostalCode" name="postal_code" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="address" class="bandeng-form-label pt-2">Alamat Lengkap (Jalan, Detail)</label>
                        </div>
                        <div class="col-md-8">
                            <textarea class="form-control bandeng-form-control" id="editAddress" name="address" rows="3" required></textarea>
                        </div>
                    </div>

                    <input type="hidden" name="province">
                    <input type="hidden" name="city">
                    <input type="hidden" name="district">
                    <input type="hidden" name="subdistrict">

                </div>

                <div class="modal-footer bandeng-modal-footer">
                    <button type="button" class="btn bandeng-modal-btn-close" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-beli-sekarang">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end modal update address -->

<!-- modal del address -->
<div class="modal fade" id="delAddressModal" tabindex="-1" aria-labelledby="delAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">
            <form method="POST" id="deleteAddressForm">
                @csrf
                @method('DELETE')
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

<!-- modal update name -->
<div class="modal fade" id="updateNameModal" tabindex="-1" aria-labelledby="updateNameModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">
            <form method="POST" id="updateNameForm">
                @csrf
                <div class="modal-header bandeng-modal-header">
                    <h5 class="modal-title bandeng-modal-title" id="updateNameModalLabel">
                        <i class="fa-solid fa-pencil"></i> Ubah nama
                    </h5>
                    <button type="button" class="btn-close bandeng-btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p>Apakah Anda yakin untuk mengubah nama ini?</p>
                    <input type="hidden" class="form-control bandeng-form-control" id="idUser" name="idUser" value="{{ $user->id }}" hidden>
                    <input type="text" class="form-control bandeng-form-control" id="changeName" name="changeName" placeholder="{{ $user->full_name }}">
                </div>

                <div class="modal-footer bandeng-modal-footer">
                    <button type="submit" id="btnChangeNameSave" class="btn btn-beli-sekarang">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end -->

<!-- modal update email -->
<div class="modal fade" id="updateEmailModal" tabindex="-1" aria-labelledby="updateEmailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">
            <!-- <form method="POST" id="updateNameForm"> -->
            <form method="POST" id="updateEmailForm">
                @csrf
                <div class="modal-header bandeng-modal-header">
                    <h5 class="modal-title bandeng-modal-title" id="updateEmailModalLabel">
                        <i class="fa-solid fa-pencil"></i> Ubah email
                    </h5>
                    <button type="button" class="btn-close bandeng-btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p>Apakah Anda yakin untuk mengubah email ini?</p>
                    <input type="hidden" class="form-control bandeng-form-control" id="idUser" name="idUser" value="{{ $user->id }}" hidden>
                    <input type="text" class="form-control bandeng-form-control" id="updateEmail" name="updateEmail" placeholder="{{ $user->email }}">
                </div>

                <div class="modal-footer bandeng-modal-footer">
                    <button type="submit" id="btnChangeNameSave" class="btn btn-beli-sekarang">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end -->

<!-- modal add phone -->
<div class="modal fade" id="addPhoneModal" tabindex="-1" aria-labelledby="addPhoneModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">
            <form method="POST" id="addPhoneForm">
                @csrf
                <div class="modal-header bandeng-modal-header">
                    <h5 class="modal-title bandeng-modal-title" id="addPhoneModalLabel">
                        <i class="fa-solid fa-pencil"></i> Tambah Nomor HP
                    </h5>
                    <button type="button" class="btn-close bandeng-btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p>Apakah Anda yakin untuk menambah Nomor ini?</p>
                    <input type="hidden" class="form-control bandeng-form-control" id="idUser" name="idUser" value="{{ $user->id }}" hidden>
                    <div class="input-group">
                        <span class="input-group-text">+62</span>
                        <input type="tel" class="form-control bandeng-form-control" id="addPhone" name="addPhone" placeholder="81234567890">
                    </div>
                </div>

                <div class="modal-footer bandeng-modal-footer">
                    <button type="submit" id="btnAddPhoneSave" class="btn btn-beli-sekarang">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end -->

<!-- modal update phone -->
<div class="modal fade" id="updatePhoneModal" tabindex="-1" aria-labelledby="updatePhoneModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bandeng-modal-content">
            <form method="POST" id="updatePhoneForm">
                @csrf
                <div class="modal-header bandeng-modal-header">
                    <h5 class="modal-title bandeng-modal-title" id="updateNameModalLabel">
                        <i class="fa-solid fa-pencil"></i> Ubah Nomor HP
                    </h5>
                    <button type="button" class="btn-close bandeng-btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p>Apakah Anda yakin untuk mengubah Nomor ini?</p>
                    <input type="idUser" class="form-control bandeng-form-control" id="idUser" name="idUser" value="{{ $user->id }}" hidden>
                    <div class="input-group">
                        <span class="input-group-text">+62</span>
                        <input type="tel" class="form-control bandeng-form-control" id="updatePhone" name="updatePhone" placeholder="{{ $user->phone }}">
                    </div>
                </div>

                <div class="modal-footer bandeng-modal-footer">
                    <button type="submit" id="btnChangePhoneSave" class="btn btn-beli-sekarang">Simpan</button>
                    <!-- <button type="submit" id="btnDeleteAddress" class="btn btn-beli-sekarang">Hapus</button> -->
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end -->

<!-- for parsing id address by user id -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function fillEditDropdown(id, data, placeholder, selectedId) {
            const select = document.getElementById(id);
            select.innerHTML = `<option value="">${placeholder}</option>`;
            select.disabled = false;

            Object.entries(data).forEach(([key, value]) => {
                const selected = key == selectedId ? 'selected' : '';
                select.innerHTML += `<option value="${key}" ${selected}>${value}</option>`;
            });
        }

        async function loadEditProvince(provinceId) {
            const res = await fetch('/api/provinces');
            const data = await res.json();
            fillEditDropdown('editProvince', data, 'Pilih Provinsi', provinceId);
        }

        // Load data kota berdasarkan provinsi
        async function loadEditCity(provinceId, cityId) {
            const res = await fetch(`/api/cities/${provinceId}`);
            const data = await res.json();
            fillEditDropdown('editCity', data, 'Pilih Kota', cityId);
        }

        // Load data kecamatan berdasarkan kota
        async function loadEditDistrict(cityId, districtId) {
            const res = await fetch(`/api/districts/${cityId}`);
            const data = await res.json();
            fillEditDropdown('editDistrict', data, 'Pilih Kecamatan', districtId);
        }

        // Load data desa berdasarkan kecamatan
        async function loadEditSubdistrict(districtId, subdistrictId) {
            const res = await fetch(`/api/subdistricts/${districtId}`);
            const data = await res.json();
            fillEditDropdown('editSubdistrict', data, 'Pilih Desa', subdistrictId);
        }

        const editAddressModal = document.getElementById('editAddressModal');
        editAddressModal.addEventListener('show.bs.modal', function(event) {
            const btn = event.relatedTarget;

            const addressId = btn.dataset.id;
            const provinceId = btn.dataset.province_id;
            const cityId = btn.dataset.city_id;
            const districtId = btn.dataset.district_id;
            const subdistrictId = btn.dataset.subdistrict_id;

            const form = document.getElementById('editAddressForm');
            form.action = `/address/${addressId}`;

            // Isi field text biasa
            document.getElementById('editLabel').value = btn.dataset.label;
            document.getElementById('editRecipientName').value = btn.dataset.name;
            document.getElementById('editPhone').value = btn.dataset.phone;
            document.getElementById('editAddress').value = btn.dataset.address;
            document.getElementById('editPostalCode').value = btn.dataset.postal;

            // Load dropdown secara cascade dengan data yang sudah ada
            loadEditProvince(provinceId).then(() => {
                if (provinceId) {
                    return loadEditCity(provinceId, cityId);
                }
            }).then(() => {
                if (cityId) {
                    return loadEditDistrict(cityId, districtId);
                }
            }).then(() => {
                if (districtId) {
                    return loadEditSubdistrict(districtId, subdistrictId);
                }
            });
        });

        // Event listener untuk perubahan dropdown Province
        document.getElementById('editProvince').addEventListener('change', function() {
            const provinceId = this.value;
            const provinceText = this.options[this.selectedIndex].text;

            // Update hidden input
            document.querySelector('#editAddressForm input[name="province"]').value = provinceText;

            // Reset dropdown berikutnya
            document.getElementById('editCity').innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
            document.getElementById('editDistrict').innerHTML = '<option value="">Pilih Kecamatan</option>';
            document.getElementById('editSubdistrict').innerHTML = '<option value="">Pilih Desa</option>';
            document.getElementById('editPostalCode').value = '';

            if (provinceId) {
                loadEditCity(provinceId, '');
            }
        });

        // Event listener untuk perubahan dropdown City
        document.getElementById('editCity').addEventListener('change', function() {
            const cityId = this.value;
            const cityText = this.options[this.selectedIndex].text;

            // Update hidden input
            document.querySelector('#editAddressForm input[name="city"]').value = cityText;

            // Reset dropdown berikutnya
            document.getElementById('editDistrict').innerHTML = '<option value="">Pilih Kecamatan</option>';
            document.getElementById('editSubdistrict').innerHTML = '<option value="">Pilih Desa</option>';
            document.getElementById('editPostalCode').value = '';

            if (cityId) {
                loadEditDistrict(cityId, '');
            }
        });

        // Event listener untuk perubahan dropdown District
        document.getElementById('editDistrict').addEventListener('change', function() {
            const districtId = this.value;
            const districtText = this.options[this.selectedIndex].text;

            // Update hidden input
            document.querySelector('#editAddressForm input[name="district"]').value = districtText;

            // Reset dropdown berikutnya
            document.getElementById('editSubdistrict').innerHTML = '<option value="">Pilih Desa</option>';
            document.getElementById('editPostalCode').value = '';

            if (districtId) {
                loadEditSubdistrict(districtId, '');
            }
        });

        // Event listener untuk perubahan dropdown Subdistrict
        document.getElementById('editSubdistrict').addEventListener('change', function() {
            const subdistrictId = this.value;
            const subdistrictText = this.options[this.selectedIndex].text;

            // Update hidden input
            document.querySelector('#editAddressForm input[name="subdistrict"]').value = subdistrictText;

            // Reset kode pos
            document.getElementById('editPostalCode').value = '';

            if (subdistrictId) {
                fetch(`/api/postal-code/${subdistrictId}`)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('editPostalCode').value = data.postal_code ?? '';
                    });
            }
        });

        const delAddressModal = document.getElementById('delAddressModal');
        delAddressModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const addressId = button.getAttribute('data-id');
            const form = document.getElementById('deleteAddressForm');

            // Ganti action form secara dinamis
            form.action = `/address/${addressId}`;
        });

        const updateNameModal = document.getElementById('updateNameModal');
        updateNameModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-id-user');
            const form = document.getElementById('updateNameForm');

            form.action = `/user/profile/update-name/${userId}`;
        });

        const updateEmailModal = document.getElementById('updateEmailModal');
        updateEmailModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-id-user');
            const form = document.getElementById('updateEmailForm');

            form.action = `/user/profile/update-email/${userId}`;
        });

        const addPhoneModal = document.getElementById('addPhoneModal');
        addPhoneModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-id-user-phone');
            const form = document.getElementById('addPhoneForm');

            form.action = `/user/profile/add-phone/${userId}`;
        });

        const updatePhoneModal = document.getElementById('updatePhoneModal');
        updatePhoneModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-id-user-phone');
            const form = document.getElementById('updatePhoneForm');

            form.action = `/user/profile/update-phone/${userId}`;
        });

        //for add address
        function resetDropdown(id, text) {
            const select = document.getElementById(id);
            select.innerHTML = `<option value="">${text}</option>`;
            select.disabled = true;
        }

        document.getElementById('province').addEventListener('change', function() {
            fetch(`/api/cities/${this.value}`)
                .then(res => res.json())
                .then(data => fillDropdown('city', data, 'Pilih Kota'));
        });

        document.getElementById('city').addEventListener('change', function() {
            fetch(`/api/districts/${this.value}`)
                .then(res => res.json())
                .then(data => fillDropdown('district', data, 'Pilih Kecamatan'));
        });

        document.getElementById('district').addEventListener('change', function() {
            fetch(`/api/subdistricts/${this.value}`)
                .then(res => res.json())
                .then(data => fillDropdown('subdistrict', data, 'Pilih Desa'));
        });

        document.getElementById('subdistrict').addEventListener('change', function() {
            const subdistrictId = this.value;

            if (!subdistrictId) {
                document.getElementById('postal_code').value = '';
                return;
            }

            fetch(`/api/postal-code/${subdistrictId}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('postal_code').value = data.postal_code ?? '';
                });
        });

        function fillDropdown(id, data, placeholder) {
            const select = document.getElementById(id);
            select.innerHTML = `<option value="">${placeholder}</option>`;
            select.disabled = false;

            Object.entries(data).forEach(([key, value]) => {
                select.innerHTML += `<option value="${key}">${value}</option>`;
            });
        }

        // set default address
        document.querySelectorAll('.set-defaultAddress-btn').forEach(button => {
            button.addEventListener('click', function() {
                const addressId = this.dataset.id;

                fetch(`/user/profile/set-default-address/${addressId}`, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        },
                        body: JSON.stringify({
                            id: addressId
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            location.reload(); // optional
                        }
                    })
                    .catch(err => console.error(err));
            });
        });
    });
</script>

@endsection