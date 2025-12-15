<nav class="navbar sticky-top navbar-expand-lg navbar-frosted">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Bandeng Bu Darmono</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                @role('admin', 'superadmin')
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                @endrole
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Kontak</a></li>

                @auth
                <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}">Keranjang</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown"
                        role="button" data-bs-toggle="dropdown">
                        <span class="user-icon" style="font-size: 1rem; margin-right: 5px;">&#128100;</span>
                        {{ Auth::user()->username ?? 'User' }}
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a href="{{ route('user.profile')}}" class="dropdown-item">Profile</a></li>
                        <li><a href="{{ route('orders.index')}}" class="dropdown-item">Pesanan Saya</a></li>

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                {{-- Jika belum login: --}}
                <li class="nav-item">
                    <a class="btn btn-custom ms-2" href="{{ route('login') }}">Login / Daftar</a>
                </li>
                @endauth

            </ul>
        </div>

    </div>
</nav>