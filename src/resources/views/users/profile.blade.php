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

@endsection