<div class="tab-pane fade" id="nav-addreses" role="tabpanel" aria-labelledby="nav-addreses-tab">
    <h2 class="bandeng-profile-title mb-4"><i class="fas fa-map-marker-alt me-2"></i> Daftar Alamat</h2>
    <div class="d-flex justify-content-end mb-3">
        <button class="btn bandeng-btn-primary" data-bs-toggle="modal" data-bs-target="#addAddressModal">
            <i class="fas fa-plus me-1"></i> Tambah Alamat
        </button>
    </div>

    @if ($addresses != null)
    @foreach ($addresses as $address)
    <div class="card bandeng-address-card mb-3 p-3">
        <div class="card-body p-0">
            <h5 class="bandeng-address-name mb-1">{{ $address->recipient_name }}
                <span class="badge bandeng-address-badge">{{ $address->label }}</span>
                @if ($address->is_default == 1)
                <span class="badge bandeng-address-badge">Utama</span>
                @endif
            </h5>
            <p class="bandeng-address-text mb-1">{{ $address->address }}, {{ $address->subdistrict }}, {{ $address->district }}, {{ $address->city }}, {{ $address->province }}, {{ $address->postal_code }}</p>
            <p class="bandeng-address-text mb-2 text-bold">Telepon: {{ $address->phone }}</p>
            <div class="d-flex justify-content-end">
                @if ($address->is_default != 1)
                <button
                    class="btn bandeng-btn-secondary btn-sm me-2 set-defaultAddress-btn"
                    data-id="{{ $address->id }}">
                    Atur sebagai Utama
                </button>
                @endif

                <button
                    class="btn bandeng-btn-secondary btn-sm me-2"
                    data-bs-toggle="modal"
                    data-bs-target="#editAddressModal"
                    data-id="{{ $address->id }}"
                    data-label="{{ $address->label }}"
                    data-name="{{ $address->recipient_name }}"
                    data-phone="{{ $address->phone }}"
                    data-address="{{ $address->address }}"
                    data-province_id="{{ $address->province_id }}"
                    data-province="{{ $address->province }}"
                    data-city_id="{{ $address->city_id }}"
                    data-city="{{ $address->city }}"
                    data-district_id="{{ $address->district_id }}"
                    data-district="{{ $address->district }}"
                    data-subdistrict_id="{{ $address->subdistrict_id }}"
                    data-subdistrict="{{ $address->subdistrict }}"

                    data-postal="{{ $address->postal_code }}">
                    Ubah
                </button>
                <button class=" btn bandeng-btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delAddressModal" data-id="{{ $address->id }}">Hapus</button>
            </div>
        </div>
    </div>
    @endforeach
    @else
    <div class="alert bandeng-alert-info text-center" role="alert">
        Anda belum memiliki alamat tersimpan.
    </div>
    @endif
</div>