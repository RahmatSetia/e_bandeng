<div class="tab-pane fade show active" id="nav-bio" role="tabpanel" aria-labelledby="nav-bio-tab">
    <h2 class="bandeng-profile-title mb-4"><i class="fas fa-address-card me-2"></i> Ubah Biodata Diri</h2>
    <form method="POST" action="{URL_UPDATE_BIODATA}">
        @csrf
        <div class="row mb-3 align-items-center">
            <div class="col-md-3">
                <label for="username" class="bandeng-form-label pt-2">Username</label>
            </div>
            <div class="col-md-9">
                <input type="text" class="form-control bandeng-form-control" id="username" value="{{ $user->username }}" disabled>
                <small class="text-white-50">Username tidak bisa diubah.</small>
            </div>
        </div>

        <div class="row mb-3 align-items-center">
            <div class="col-md-3">
                <label for="fullname" class="bandeng-form-label pt-2">Nama Lengkap</label>
            </div>
            <div class="col-md-9">
                <input type="text" class="form-control bandeng-form-control" id="fullname" name="full_name" value="{{ $user->full_name }}">
            </div>
        </div>

        <div class="row mb-3 align-items-center">
            <div class="col-md-3">
                <label for="email" class="bandeng-form-label pt-2">Email</label>
            </div>
            <div class="col-md-9">
                <input type="email" class="form-control bandeng-form-control" id="email" value="{{ $user->email }}" disabled>
            </div>
        </div>

        <div class="row mb-3 align-items-center">
            <div class="col-md-3">
                <label for="phone" class="bandeng-form-label pt-2">Nomor HP</label>
            </div>
            <div class="col-md-9">
                <input type="tel" class="form-control bandeng-form-control" id="phone" name="phone" value="{{ $user->phone }}">
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-9 offset-md-3">
                <button type="submit" class="btn btn-beli-sekarang">Simpan Perubahan</button>
            </div>
        </div>
    </form>
</div>