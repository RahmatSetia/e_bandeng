<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.head')
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Flash Message -->
    <div class="modal fade" id="flashMessageModal" tabindex="-1" aria-labelledby="flashMessageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bandeng-modal-content">
                <div class="modal-header bandeng-modal-header">
                    <h5 class="modal-title bandeng-modal-title" id="flashMessageModalLabel">
                    </h5>
                    <button type="button" class="btn-close bandeng-btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bandeng-modal-body">
                    <p id="flashMessageText">
                    </p>
                </div>
                <div class="modal-footer bandeng-modal-footer">
                    <button type="button" class="btn bandeng-modal-btn-close" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="header">
                <h2>Selamat Datang</h2>
                <p>Masuk ke akun Anda</p>
            </div>

            <form class="login-form" id="loginForm" novalidate method="post" action="{{ route('login.store') }}">
                @csrf
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="username" id="username" name="username" required autocomplete="username">
                        <label for="username">Username</label>
                        <span class="focus-border"></span>
                    </div>
                    <span class="error-message" id="usernameError"></span>
                </div>

                <div class="form-group">
                    <div class="input-wrapper password-wrapper">
                        <input type="password" id="password" name="password" required autocomplete="current-password">
                        <label for="password">Password</label>
                        <span class="focus-border"></span>
                    </div>
                    <span class="error-message" id="passwordError"></span>
                </div>

                <button type="submit" class="login-btn btn">
                    <span class="btn-text">Sign In</span>
                    <span class="btn-loader"></span>
                </button>
            </form>

            <div class="divider">
                <span></span>
            </div>

            <div class="signup-link">
                <p>Belum mempunyai akun ? <a href="{{ route('register.store') }}">Daftar</a></p>
            </div>

            <div class="success-message" id="successMessage">
                <div class="success-icon">✓</div>
                <h3>Login Successful!</h3>
                <p>Redirecting to your dashboard...</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil nilai flash message dari sesi Laravel
            const successMessage = "{{ session('success') }}";
            const errorMessage = "{{ session('error') }}";
            const modalElement = document.getElementById('flashMessageModal');
            const modalTitle = document.getElementById('flashMessageModalLabel');
            const modalText = document.getElementById('flashMessageText');

            if (modalElement) {

                if (successMessage) {
                    modalTitle.textContent = 'Sukses!';
                    modalText.textContent = successMessage;
                    modalElement.querySelector('.modal-header').style.backgroundColor = 'rgba(76, 102, 255, 0.6)';

                    // Tampilkan Modal
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                    setTimeout(() => modal.hide(), 3000)
                }

                if (errorMessage) {
                    modalTitle.textContent = 'Terjadi Kesalahan';
                    modalText.textContent = errorMessage;
                    modalElement.querySelector('.modal-header').style.backgroundColor = 'rgba(220, 53, 69, 0.6)';

                    // Tampilkan Modal
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                    setTimeout(() => modal.hide(), 2000)
                }
            }
        });
    </script>
</body>

</html>