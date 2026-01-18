<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Semira Onshop - @yield('title', 'Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --semira-dark: #14452F;
            /* Hijau Tua sesuai Mockup */
            --semira-light: #E8F5E9;
            /* Hijau Muda untuk background */
            --semira-accent: #C8E6C9;
        }

        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        /* --- BAGIAN INI YANG DIUBAH (SIDEBAR FIXED) --- */
        .sidebar {
            background-color: var(--semira-dark);
            color: white;
            
            /* Logika Fixed Sidebar */
            height: 100vh;          /* Tinggi pas 1 layar penuh */
            position: sticky;       /* Menempel (Sticky) */
            top: 0;                 /* Nempel di paling atas */
            overflow-y: auto;       /* Scroll sidebar-nya saja kalau menunya panjang */
            min-width: 250px;       /* Lebar minimal biar gak gepeng */
            flex-shrink: 0;         /* Mencegah sidebar mengecil didesak konten */
        }
        /* --------------------------------------------- */

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 5px;
            border-radius: 5px;
            padding: 10px 15px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            font-weight: 600;
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Main Content */
        .main-content {
            padding: 20px;
        }

        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border-radius: 10px;
        }
    </style>
    @yield('css')
</head>

<body>

    <div class="d-flex">
        @include('admin.layouts.sidebar')

        <div class="flex-grow-1">
            @include('admin.layouts.header')

            <div class="main-content">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
        // Cek apakah ada session 'status' dari Controller
        @if (session('status'))
            // Simpan tipe status (success, error, warning) ke variabel JS
            var type = "{{ session('status') }}";

            swal({
                title: "{{ session('title') }}",
                text: "{{ session('message') }}",
                icon: type,
                // Logika Ternary: 
                // Jika type == 'success', tombol HILANG (false). Selain itu MUNCUL (true).
                buttons: type === 'success' ? false : true,
                // Jika type == 'success', pasang Timer 1500ms. Selain itu matikan timer (null).
                timer: type === 'success' ? 1500 : null
            });
        @endif
    </script>

    @yield('js')
</body>

</html>