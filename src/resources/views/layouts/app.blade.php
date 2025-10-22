<!DOCTYPE html>
<html lang="id">

<head>
    @include('components.head')
</head>

<body>
    <!-- Navbar -->
    @include('components.navbar')

    <!-- Main Content -->
    <main>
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

        <!-- content -->
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')

    <!-- Bootstrap JS -->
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
                    modalElement.querySelector('.modal-header').style.backgroundColor = 'rgba(76, 102, 255, 0.6)'; // Biru Success

                    // Tampilkan Modal
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                    setTimeout(() => modal.hide(), 3000)
                }

                if (errorMessage) {
                    modalTitle.textContent = 'Terjadi Kesalahan';
                    modalText.textContent = errorMessage;
                    modalElement.querySelector('.modal-header').style.backgroundColor = 'rgba(220, 53, 69, 0.6)'; // Merah Error

                    // Tampilkan Modal
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                    setTimeout(() => modal.hide(), 3000)
                }
            }
        });
    </script>

</body>

</html>