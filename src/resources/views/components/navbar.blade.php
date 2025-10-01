<nav class="navbar sticky-top navbar-expand-lg bg-light shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Bandeng Bu Darmono</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href={{ route('home') }}>Home</a></li>
                <li class="nav-item"><a class="nav-link" href={{ route('products') }}>Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
                <li class="nav-item"><a class="btn btn-custom ms-2" href={{ route('login') }}>Login / Daftar</a></li>
            </ul>
        </div>
    </div>
</nav>