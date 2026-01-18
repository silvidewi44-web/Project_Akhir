@extends('frontend.layouts.app')

@section('content')
    <div class="container py-5">
        <h3 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i> Keranjang Belanja</h3>

        <div class="row">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        @if ($carts->isEmpty())
                            <div class="text-center py-5">
                                <h5 class="text-muted">Keranjang masih kosong.</h5>
                                <a href="{{ route('home') }}" class="btn btn-success mt-3">Belanja Sekarang</a>
                            </div>
                        @else
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($carts as $cart)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ asset('images/products/' . $cart->product->image) }}"
                                                        width="50" class="rounded me-3">
                                                    <div>
                                                        <h6 class="mb-0 fw-bold">{{ $cart->product->name }}</h6>
                                                        <small
                                                            class="text-muted">{{ $cart->product->category->name }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>Rp {{ number_format($cart->product->selling_price, 0, ',', '.') }}</td>
                                            <td>{{ $cart->quantity }}</td>
                                            <td class="fw-bold text-success">
                                                Rp
                                                {{ number_format($cart->product->selling_price * $cart->quantity, 0, ',', '.') }}
                                            </td>
                                            <td>
                                                <form action="{{ route('cart.destroy', $cart->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light text-danger"
                                                        onclick="return confirm('Hapus barang ini?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4 mt-4 mt-md-0">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Ringkasan Belanja</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Harga</span>
                            <span class="fw-bold fs-5">Rp {{ number_format($total_bayar, 0, ',', '.') }}</span>
                        </div>
                        <hr>

                        @if (!$carts->isEmpty())
                            <button type="button" class="btn btn-success w-100 py-2 fw-bold mb-2" data-bs-toggle="modal"
                                data-bs-target="#checkoutModal">
                                Checkout Sekarang
                            </button>
                        @endif

                        <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100 py-2 fw-bold">
                            <i class="bi bi-arrow-left me-2"></i> Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="checkoutModalLabel">Konfirmasi Pesanan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form action="{{ route('cart.checkout') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Penerima</label>
                            <input type="text" class="form-control" value="{{ Auth::user()?->name ?? '' }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text" class="form-control" name="phone"
                                value="{{ Auth::user()?->phone ?? '' }}" required placeholder="Contoh: 08123456789">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Pengiriman</label>
                            <textarea class="form-control" name="address" rows="3" required placeholder="Alamat lengkap...">{{ Auth::user()?->address ?? '' }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select class="form-select" name="payment_method" required>
                                <option value="cash_on_delivery">COD (Bayar di Tempat)</option>
                                <option value="bank_transfer">Transfer Bank</option>
                                <option value="e_wallet">E-Wallet (Dana/OVO)</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between fw-bold mt-4">
                            <span>Total Bayar:</span>
                            <span class="text-success">Rp {{ number_format($total_bayar, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Buat Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    // Cek apakah ada sinyal 'checkout_now' dari controller?
    @if(session('checkout_now'))
        // Tunggu halaman siap, lalu buka modal otomatis
        document.addEventListener("DOMContentLoaded", function(){
            var myModal = new bootstrap.Modal(document.getElementById('checkoutModal'));
            myModal.show();
        });
    @endif
</script>
@endsection