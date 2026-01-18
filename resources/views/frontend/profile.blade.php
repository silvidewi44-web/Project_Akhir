@extends('frontend.layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="bg-success p-4 text-center text-white"
                        style="background: linear-gradient(to bottom right, #14452F, #198754);">
                        <div class="mb-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=fff&color=14452F&size=128"
                                class="rounded-circle border border-4 border-white shadow-sm" width="100" height="100"
                                alt="Avatar">
                        </div>
                        <h4 class="fw-bold mb-0">{{ $user->name }}</h4>
                        <p class="mb-0 opacity-75 small">{{ $user->email }}</p>
                        <span class="badge bg-white text-success rounded-pill mt-2 px-3">
                            {{ $user->role == 'admin' ? 'Administrator' : 'Pelanggan Setia' }}
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <h6 class="fw-bold text-muted mb-3 text-uppercase small"><i
                                class="bi bi-person-lines-fill me-2"></i>Informasi Kontak</h6>

                        <div class="mb-3 border-bottom pb-2">
                            <small class="text-muted d-block">Nomor WhatsApp / HP</small>
                            <span class="fw-bold fs-5 text-dark">{{ $user->phone ?? '-' }}</span>
                        </div>

                        <div class="mb-4 border-bottom pb-2">
                            <small class="text-muted d-block">Alamat Pengiriman</small>
                            <span class="fw-bold text-dark">{{ $user->address ?? 'Belum diatur' }}</span>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-success fw-bold py-2 rounded-pill"
                                data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                <i class="bi bi-pencil-square me-2"></i> Edit Profil & Password
                            </button>

                            <a href="{{ route('orders') }}" class="btn btn-success fw-bold py-2 rounded-pill">
                                <i class="bi bi-bag-check me-2"></i> Riwayat Pesanan Saya
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="d-grid mt-2">
                                @csrf
                                <button type="submit" class="btn btn-danger fw-bold py-2 rounded-pill">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar / Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Profil</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('front.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Email (Tidak dapat diubah)</label>
                            <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">No. Handphone</label>
                            <input type="number" name="phone" class="form-control" value="{{ $user->phone }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Alamat Lengkap</label>
                            <textarea name="address" class="form-control" rows="3" required>{{ $user->address }}</textarea>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold text-danger mb-3"><i class="bi bi-lock me-1"></i> Ganti Password (Opsional)</h6>
                        <p class="small text-muted mb-3">Kosongkan jika tidak ingin mengganti password.</p>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password" id="new-pass" class="form-control border-end-0"
                                    placeholder="Minimal 8 karakter">
                                <span class="input-group-text bg-white border-start-0 cursor-pointer"
                                    onclick="togglePassword('new-pass')">
                                    <i class="bi bi-eye-slash text-muted"></i>
                                </span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Ulangi Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="conf-pass"
                                    class="form-control border-end-0" placeholder="Ketik ulang password baru">
                                <span class="input-group-text bg-white border-start-0 cursor-pointer"
                                    onclick="togglePassword('conf-pass')">
                                    <i class="bi bi-eye-slash text-muted"></i>
                                </span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success fw-bold py-2 rounded-pill">Simpan
                                Perubahan</button>
                            <button type="button" class="btn btn-secondary fw-bold py-2 rounded-pill"
                                data-bs-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.nextElementSibling.querySelector('i');

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = "password";
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
    </script>
@endsection
