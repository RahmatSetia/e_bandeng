<div class="tab-pane fade show active" id="nav-bio" role="tabpanel" aria-labelledby="nav-bio-tab">
    <h2 class="bandeng-profile-title mb-4"><i class="fas fa-address-card me-2"></i> Ubah Biodata Diri</h2>
    <form method="POST" action="{URL_UPDATE_BIODATA}">
        @csrf

        <div class="row mb-3 align-items-center">
            <div class="col-md-3">
                <p>Username</p>
            </div>
            <div class="col-md-5">
                <p class="form-control bandeng-form-control">{{ $user->username }}</p>
            </div>
            <div class="col">
                <small class="text-white-50">Username tidak bisa diubah.</small>
            </div>
        </div>

        <div class="row mb-3 align-items-center">
            <div class="col-md-3">
                <p for="fullname" class="bandeng-form-label pt-2">Nama Lengkap</p>
            </div>
            <div class="col-md-5">
                <p class="form-control bandeng-form-control">{{ $user->full_name }}</p>
            </div>
            @if ($user->full_name == null)
            <div class="col">
                <a style="color: rgba(99, 240, 250, 0.81); cursor: pointer;" data-bs-toggle="modal" data-bs-target="#updateNameModal" data-id-user="{{ $user->id }}">Tambah</a>
            </div>
            @else
            <div class="col">
                <a style="color: rgba(99, 240, 250, 0.81); cursor: pointer;"
                    data-bs-toggle="modal"
                    data-bs-target="#updateNameModal"
                    data-id-user="{{ $user->id }}">
                    Ubah</a>
            </div>
            @endif
        </div>

        <div class="row mb-3 align-items-center">
            <div class="col-md-3">
                <label for="email" class="col-form-label bandeng-form-label pt-2">Email</label>
            </div>
            <div class="col-md-5">
                <p type="email" class="form-control bandeng-form-control" id="email">{{ $user->email }}</p>
            </div>
            @if ($user->email == null)
            <div class="col">
                <a style="color: rgba(99, 240, 250, 0.81); cursor: pointer;" data-bs-toggle="modal" data-bs-target="#updateEmailModal" data-id="">Tambah</a>
            </div>
            @else
            <div class="col">
                <a style="color: rgba(99, 240, 250, 0.81); cursor: pointer;" data-bs-toggle="modal" data-bs-target="#updateEmailModal" data-id="">Ubah</a>
            </div>
            @endif
        </div>

        <div class="row mb-3 align-items-center">
            <div class="col-md-3">
                <label for="phone" class="bandeng-form-label">Nomor HP</label>
            </div>
            <div class="col-md-5">
                @if ($user->phone != null)
                <p type="tel" class="form-control bandeng-form-control" id="phone" name="phone">0{{ $user->phone }}</p>
                @else
                <p type="tel" class="form-control bandeng-form-control" id="phone" name="phone">-</p>
                @endif
            </div>

            @if ($user->phone == null)
            <div class="col">
                <a style="color: rgba(99, 240, 250, 0.81); cursor: pointer;"
                    data-bs-toggle="modal"
                    data-bs-target="#addPhoneModal"
                    data-id-user-phone="{{ $user->id }}">
                    Tambah</a>
            </div>
            @else
            <div class="col">
                <a style="color: rgba(99, 240, 250, 0.81); cursor: pointer;"
                    data-bs-toggle="modal"
                    data-bs-target="#updatePhoneModal"
                    data-id-user-phone="{{ $user->id }}">
                    Ubah</a>
            </div>
            @endif
        </div>
    </form>
</div>