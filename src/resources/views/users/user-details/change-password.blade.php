<div class="tab-pane fade" id="nav-changePass" role="tabpanel" aria-labelledby="nav-changePass-tab">
    <h2 class="bandeng-profile-title mb-4"><i class="fas fa-lock me-2"></i> Ubah Password</h2>
    <form method="POST" action="{{ route('user.updatePassword') }}">
        @csrf
        <div class="row mb-3 align-items-center">
            <div class="col-md-4">
                <label for="current_password" class="bandeng-form-label pt-2">Password Saat Ini</label>
            </div>
            <div class="col-md-8">
                <input type="password" class="form-control bandeng-form-control" id="current_password" name="current_password">
            </div>
        </div>

        <div class="row mb-3 align-items-center">
            <div class="col-md-4">
                <label for="new_password" class="bandeng-form-label pt-2">Password Baru</label>
            </div>
            <div class="col-md-8">
                <input type="password" class="form-control bandeng-form-control" id="new_password" name="new_password">
            </div>
        </div>

        <div class="row mb-4 align-items-center">
            <div class="col-md-4">
                <label for="confirm_password" class="bandeng-form-label pt-2">Konfirmasi Password</label>
            </div>
            <div class="col-md-8">
                <input type="password" class="form-control bandeng-form-control" id="confirm_password" name="new_password_confirmation">
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-beli-sekarang">Ubah Password</button>
        </div>
    </form>
</div>