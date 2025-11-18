@extends('layouts.app')

@section('content')

<div class="container shadow-lg p-4 mt-4 rounded-4 frosted-detail-card">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold mb-3">Bandeng Bu Darmono 🐟</h1>
        <p class="lead text-muted">Mewariskan Cita Rasa Legendaris dari Semarang.</p>
    </div>

    <div class="row">
        <div class="col">
            <div class="col-lg p-3 rounded" style="border-right: 1px solid #ffffff9c ;">
                <img src="{{ asset('images/about_history.jpg') }}" class="img-fluid rounded shadow-lg" alt="Sejarah Bandeng Bu Darmono">
            </div>

            <div class="col-lg">
                <h2 class="fw-bold text-custom mb-3">🎯 Visi dan Nilai Kami</h2>
                <p>Visi kami adalah menjadikan Bandeng Bu Darmono sebagai **oleh-oleh nomor satu** dari Semarang yang mudah diakses oleh seluruh Indonesia.</p>

                <ul class="list-unstyled">
                    <li class="d-flex align-items-start mb-2">
                        <i class="bi bi-star-fill text-custom me-2" style="color: #C75B7A;"></i>
                        <div>
                            <strong class="text-dark">Kualitas Tanpa Kompromi:</strong> Hanya menggunakan bahan baku ikan bandeng segar terbaik.
                        </div>
                    </li>
                    <li class="d-flex align-items-start mb-2">
                        <i class="bi bi-award-fill text-custom me-2" style="color: #C75B7A;"></i>
                        <div>
                            <strong class="text-dark">Inovasi Rasa:</strong> Meskipun tradisional, kami terus berinovasi untuk varian rasa (original, pedas, duri lunak).
                        </div>
                    </li>
                    <li class="d-flex align-items-start">
                        <i class="bi bi-heart-fill text-custom me-2" style="color: #C75B7A;"></i>
                        <div>
                            <strong class="text-dark">Kepuasan Pelanggan:</strong> Pelayanan terbaik untuk pengalaman berbelanja oleh-oleh yang mudah dan cepat.
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <div class="col">
            <div class="row align-items-center mb-5">
                <div class="col-lg">
                    <h2 class="fw-bold text-custom mb-3">✨ Sejarah & Tradisi</h2>
                    <p><strong>Bandeng Bu Darmono</strong> bukan sekadar makanan, melainkan warisan kuliner yang telah berdiri tegak di Semarang selama **lebih dari tiga dekade**. Dimulai dari resep keluarga sederhana, kami mendedikasikan diri untuk menyajikan Bandeng Presto dengan kualitas terbaik.</p>
                    <p>Setiap Bandeng diproses secara tradisional menggunakan teknik **Presto** untuk melunakkan durinya secara sempurna, memastikan kelezatan dan kenyamanan saat menyantap tanpa khawatir tulang. Kami menjamin keaslian rasa khas Semarang yang otentik.</p>
                </div>
            </div>

            <div class="col-lg p-3 rounded" style="border-left: 1px solid #ffffff9c ;">
                <img src="{{ asset('images/about_vision.jpg') }}" class="img-fluid rounded shadow-lg" alt="Sejarah Bandeng Bu Darmono">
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
    }

    /* Memastikan ikon Bootstrap muncul, jika menggunakan Bootstrap Icons */
    .bi-star-fill,
    .bi-award-fill,
    .bi-heart-fill {
        margin-top: 4px;
    }
</style>
@endsection