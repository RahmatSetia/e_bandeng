@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold mb-3">Hubungi Kami</h1>
        <p class="lead text-muted">Kami senang mendengar dari Anda! Temukan kami melalui saluran-saluran berikut.</p>
    </div>

    <div class="row justify-content-center g-4">

        <!-- KOLOM KIRI: Detail Kontak Utama -->
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 h-100 rounded-4">
                <div class="card-body p-5">

                    <h2 class="fw-bold mb-4 text-custom">Informasi Kontak</h2>

                    <!-- Alamat Fisik -->
                    <div class="d-flex align-items-start mb-4">
                        <i class="bi bi-geo-alt-fill fs-3 me-3 text-custom"></i>
                        <div>
                            <h5 class="fw-bold mb-0">Alamat Toko Pusat</h5>
                            <p class="mb-1">Jl. Purwosari IV No. 17 Tambakrejo, Semarang, Indonesia</p>
                            <a href="https://maps.app.goo.gl/iZYPncVvYSwfYrxeA" target="_blank" class="text-decoration-none text-muted small">Lihat di Google Maps <i class="bi bi-box-arrow-up-right"></i></a>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="d-flex align-items-start mb-4">
                        <i class="bi bi-envelope-fill fs-3 me-3 text-custom"></i>
                        <div>
                            <h5 class="fw-bold mb-0">Email Layanan Pelanggan</h5>
                            <p class="mb-0">minamakmurid@gmail.com</p>
                            <a href="mailto:minamakmurid@gmail.com" class="text-decoration-none text-muted small">Kirim Email</a>
                        </div>
                    </div>

                    <!-- Telepon/WhatsApp -->
                    <div class="d-flex align-items-start mb-4">
                        <i class="bi bi-whatsapp fs-3 me-3 text-custom"></i>
                        <div>
                            <h5 class="fw-bold mb-0">WhatsApp / Hotline</h5>
                            <p class="mb-0">+62 812-2842-048 (Layanan 24 Jam)</p>
                            <a href="https://wa.me/628122842048" target="_blank" class="text-decoration-none text-muted small">Chat via WhatsApp <i class="bi bi-box-arrow-up-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: Media Sosial & Linktree -->
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 h-100 rounded-4">
                <div class="card-body p-5">
                    <h2 class="fw-bold mb-4">Ikuti Kami</h2>
                    <p class="text-muted mb-4">Jangan lewatkan promo terbaru dan cerita di balik dapur kami!</p>

                    <!-- Link Sosial Media -->
                    <div class="list-group list-group-flush mb-4">

                        <!-- Instagram -->
                        <a href="https://www.instagram.com/minamakmurid/" target="_blank" class="list-group-item list-group-item-action py-3 rounded-3 mb-2 shadow-sm">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-instagram fs-4 me-3 text-pink-500" style="color: #E1306C;"></i>
                                <span class="fw-bold text-dark">Instagram (@BandengBuDarmono)</span>
                            </div>
                        </a>
                    </div>

                    <!-- Linktree / Tautan Serbaguna -->
                    <h5 class="fw-bold mt-4 mb-3">Tautan Serbaguna (Linktree)</h5>
                    <a href="https://linktr.ee/minamakmur?utm_source=ig&utm_medium=social&utm_content=link_in_bio&fbclid=PAZXh0bgNhZW0CMTEAc3J0YwZhcHBfaWQMMjU2MjgxMDQwNTU4AAGnoPnrjcH7P6bkNLwB8xcyMGlfII195BJHklvnYylVMS0djgTpNvrrMC_9wiE_aem_k8APtXuTCB2v84umX-s-iQ" target="_blank" class="btn btn-custom btn-lg w-100 shadow-sm">
                        <i class="bi bi-link-45deg me-2"></i> Akses Semua Link Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Menambahkan warna branding Anda */
    .text-custom {
        color: #C75B7A !important;
    }

    .btn-custom {
        background-color: #C75B7A;
        color: white;
        border: none;
    }

    .btn-custom:hover {
        background-color: #a34862;
        color: white;
    }

    .list-group-item-action {
        border: 1px solid #eee;
    }

    .list-group-item-action:hover {
        background-color: #f8f9fa;
        border-color: #C75B7A;
        transform: translateY(-2px);
        transition: all 0.2s ease;
    }
</style>
@endsection