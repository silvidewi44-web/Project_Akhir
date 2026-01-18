<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Semira Onshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card-register {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
        }
        .header-register {
            background-color: #14452F;
            padding: 25px;
            text-align: center;
            color: white;
        }
        .btn-semira {
            background-color: #14452F;
            border-color: #14452F;
            color: white;
            font-weight: bold;
            padding: 10px;
        }
        .btn-semira:hover {
            background-color: #0f3624;
            border-color: #0f3624;
            color: white;
        }
        .cursor-pointer { cursor: pointer; }
    </style>
</head>
<body>

    <div class="card card-register bg-white">
        <div class="header-register">
            <h4 class="fw-bold mb-1">Buat Akun Baru</h4>
            <p class="mb-0 opacity-75 small">Isi data diri untuk mulai belanja</p>
        </div>

        <div class="card-body p-4 p-md-5">
            @if ($errors->any())
                <div class="alert alert-danger p-2 mb-3">
                    <ul class="mb-0 small ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Cth: Budi Santoso" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Alamat Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@contoh.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Nomor WhatsApp / HP</label>
                    <input type="number" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="0812xxxxxxxx" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Alamat Lengkap</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Jl. Mawar No. 12, Kecamatan..." required>{{ old('address') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold text-muted">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="reg-pass" class="form-control border-end-0" placeholder="Min. 8 Karakter" required>
                            <span class="input-group-text bg-white border-start-0 cursor-pointer" onclick="togglePassword('reg-pass', 'icon-reg-pass')">
                                <i class="bi bi-eye-slash" id="icon-reg-pass"></i>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-muted">Ulangi Password</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="reg-conf" class="form-control border-end-0" placeholder="Ketik ulang..." required>
                            <span class="input-group-text bg-white border-start-0 cursor-pointer" onclick="togglePassword('reg-conf', 'icon-reg-conf')">
                                <i class="bi bi-eye-slash" id="icon-reg-conf"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-semira rounded-pill">DAFTAR SEKARANG</button>
                </div>

                <div class="text-center">
                    <small class="text-muted">Sudah punya akun?</small> 
                    <a href="{{ route('login') }}" class="fw-bold text-decoration-none text-success">Masuk disini</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            var passwordInput = document.getElementById(inputId);
            var icon = document.getElementById(iconId);

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            } else {
                passwordInput.type = "password";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            }
        }
    </script>

</body>
</html>