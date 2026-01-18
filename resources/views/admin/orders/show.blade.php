@extends('admin.layouts.app')
@section('title', 'Detail Pesanan')

@section('content')
    <div class="container-fluid">
        <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <a href="{{ route('orders.print', $order->id) }}" target="_blank" class="btn btn-primary fw-bold">
            <i class="bi bi-printer-fill me-2"></i> Cetak Nota
        </a>
    </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-header bg-white fw-bold">Info Pengiriman</div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Nama:</strong> {{ $order->user->name }}</p>
                        <p class="mb-1"><strong>No HP:</strong> {{ $order->phone }}</p>
                        <p class="mb-1"><strong>Alamat:</strong> {{ $order->address }}</p>
                        <hr>

                        @if ($order->status == 'cancelled')
                            <div class="alert alert-danger d-flex align-items-center mb-0">
                                <i class="bi bi-lock-fill fs-4 me-3"></i>
                                <div>
                                    <strong class="d-block">Pesanan Dibatalkan</strong>
                                    <small>Status terkunci & tidak dapat diubah.</small>
                                </div>
                            </div>
                        @else
                            <form action="{{ route('orders.update', $order->id) }}" method="POST">
                                @csrf @method('PUT')
                                <label class="form-label fw-bold">Update Status:</label>
                                <div class="input-group">
                                    <select name="status" class="form-select">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                            Diproses</option>
                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim
                                        </option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                            Selesai
                                        </option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                            Batal
                                        </option>
                                    </select>
                                    <button type="submit" class="btn btn-success">Simpan</button>
                                </div>
                            </form>
                        @endif
                    </div>

                    @if ($order->payment_method != 'cash_on_delivery')
                        <div class="card mb-4 shadow-sm border-0 mt-3">
                            <div class="card-header bg-white fw-bold">Bukti Pembayaran</div>
                            <div class="card-body text-center">
                                @if ($order->payment_proof)
                                    <img src="{{ asset('images/payments/' . $order->payment_proof) }}"
                                        class="img-fluid rounded border mb-2" style="max-height: 300px;">
                                    <br>
                                    <a href="{{ asset('images/payments/' . $order->payment_proof) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary mt-2">
                                        <i class="bi bi-zoom-in"></i> Perbesar
                                    </a>

                                    @if ($order->status == 'pending')
                                        <div class="mt-3 border-top pt-3">
                                            <form action="{{ route('orders.update', $order->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="processing">
                                                <button type="submit" class="btn btn-success w-100">
                                                    <i class="bi bi-check-circle"></i> Validasi Bukti & Proses
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @else
                                    <div class="text-muted py-4">
                                        <i class="bi bi-image fs-1 d-block mb-2 opacity-25"></i>
                                        <small>User belum upload bukti transfer.</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="card mb-4 border-warning shadow-sm mt-3" style="background-color: #fffbf0;">
                            <div class="card-body text-center py-4">
                                <i class="bi bi-cash-stack fs-1 text-warning mb-2"></i>
                                <h6 class="fw-bold text-dark">Metode Pembayaran: COD</h6>
                                <p class="small text-muted mb-0">
                                    Jangan lupa tagih pembayaran tunai sebesar
                                    <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                                    saat barang diserahkan.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold">Barang Dipesan</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->orderItems as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($item->product->image)
                                                    <img src="{{ asset('images/products/'.$item->product->image) }}" width="40" class="rounded me-2 border">
                                                    @endif
                                                    {{ $item->product->name }}
                                                </div>
                                            </td>
                                            <td>Rp {{ number_format($item->product->selling_price, 0, ',', '.') }}</td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="fw-bold text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                    <tr class="table-light">
                                        <td colspan="3" class="text-end fw-bold">TOTAL BAYAR</td>
                                        <td class="fw-bold text-success text-end fs-5">Rp
                                            {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection