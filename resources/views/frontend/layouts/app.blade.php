<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semira Onshop - Toko Sembako & Minuman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --semira-dark: #14452F;
            /* Hijau Tua Semira */
            --semira-accent: #E8F5E9;
        }

        body {
            background-color: #f8f9fa;
        }

        /* Navbar Styling */
        .navbar-semira {
            background-color: var(--semira-dark);
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #ddd !important;
        }

        .navbar-brand {
            font-weight: bold;
            color: white !important;
            letter-spacing: 1px;
        }

        /* Footer */
        footer {
            background-color: var(--semira-dark);
            color: white;
            margin-top: 50px;
            padding: 20px 0;
        }
    </style>
    @yield('css')
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-semira sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Semira" height="40">SEMIRA
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Kategori
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item fw-bold" href="{{ route('home') }}">
                                    Semua Produk
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            @foreach ($globalCategories as $category)
                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('home', ['category' => $category->name]) }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    <li class="nav-item me-3">
                        <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3 fs-5"></i>

                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="font-size: 0.6rem;">
                                @auth
                                    {{ \App\Models\Cart::where('user_id', auth()->id())->count() }}
                                @else
                                    0
                                @endauth
                            </span>
                        </a>
                    </li>

                    @auth

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                Hai, {{auth()->user()?->name ?? 'User' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if (auth()->user()?->role === 'admin')
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard Admin</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('front.profile') }}">Profil Saya</a></li>
                                    <li><a class="dropdown-item" href="{{ route('orders') }}">Pesanan Saya</a></li>
                                @endif
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}"
                                class="btn btn-light btn-sm text-success fw-bold ms-2 px-3 rounded-pill">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div style="min-height: 80vh;">
        @yield('content')
    </div>

    <footer class="text-center">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Semira Onshop. Sembako & Minuman Rasa Online Shop.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        // Cek jika ada session 'success' (Sukses masuk keranjang)
        @if (session('success'))
            swal({
                title: "Berhasil!",
                text: "{{ session('success') }}",
                icon: "success",
                buttons: false, // Hilangkan tombol
                timer: 1500, // Otomatis hilang dalam 1.5 detik (1500 ms)
            });
        @endif

        // Cek jika ada session 'error' (Stok habis / Belum login)
        @if (session('error'))
            swal({
                title: "Gagal!",
                text: "{{ session('error') }}",
                icon: "error",
                button: "OK",
            });
        @endif
    </script>
    @yield('js')

    <a href="https://wa.me/6283117360600?text=Halo%20Admin%20Semira%20Onshop,%20saya%20mau%20tanya%20produk..." 
   target="_blank"
   class="btn-whatsapp-floating shadow-lg"
   title="Chat dengan kami">
    <i class="bi bi-whatsapp"></i>
</a>

<style>
    /* CSS Tombol Melayang */
    .btn-whatsapp-floating {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background-color: #25d366; /* Warna Hijau WA */
        color: white;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 30px;
        z-index: 1000; /* Pastikan selalu di atas elemen lain */
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    /* Efek Hover (Saat kursor diarahkan) */
    .btn-whatsapp-floating:hover {
        background-color: #128c7e;
        transform: scale(1.1); /* Sedikit membesar */
        color: white;
    }

    /* Animasi Denyut (Biar menarik perhatian) */
    @keyframes pulse-green {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(37, 211, 102, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
    }
    
    .btn-whatsapp-floating {
        animation: pulse-green 2s infinite;
    }
</style>
</body>

</html>
