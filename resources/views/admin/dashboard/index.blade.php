@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Dashboard</h3>
            <p class="text-muted small mb-0">Ringkasan performa toko hari ini.</p>
        </div>
        <div class="text-end">
            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                <i class="bi bi-calendar-event me-1"></i> {{ now()->format('d M Y') }}
            </span>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden text-white" style="background: linear-gradient(135deg, #14452F, #198754);">
                <div class="card-body position-relative">
                    <h6 class="text-uppercase opacity-75 mb-1" style="font-size: 0.75rem; letter-spacing: 1px;">Total Pendapatan</h6>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                    <i class="bi bi-wallet2 position-absolute top-50 end-0 translate-middle-y me-3 opacity-25" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100 bg-warning text-dark overflow-hidden">
                <div class="card-body position-relative">
                    <h6 class="text-uppercase fw-bold opacity-75 mb-1" style="font-size: 0.75rem; letter-spacing: 1px;">Pesanan Baru</h6>
                    <h3 class="fw-bold mb-0">{{ $pendingOrders }}</h3>
                    <small class="d-block mt-1 fw-bold">Butuh Diproses!</small>
                    <i class="bi bi-bag-dash position-absolute top-50 end-0 translate-middle-y me-3 opacity-25" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100 bg-primary text-white overflow-hidden">
                <div class="card-body position-relative">
                    <h6 class="text-uppercase opacity-75 mb-1" style="font-size: 0.75rem; letter-spacing: 1px;">Total Produk</h6>
                    <h3 class="fw-bold mb-0">{{ $totalProducts }}</h3>
                    <small class="opacity-75">Item Aktif</small>
                    <i class="bi bi-box-seam position-absolute top-50 end-0 translate-middle-y me-3 opacity-25" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm h-100 bg-info text-white overflow-hidden">
                <div class="card-body position-relative">
                    <h6 class="text-uppercase opacity-75 mb-1" style="font-size: 0.75rem; letter-spacing: 1px;">Pelanggan</h6>
                    <h3 class="fw-bold mb-0">{{ $totalCustomers }}</h3>
                    <small class="opacity-75">Orang Terdaftar</small>
                    <i class="bi bi-people position-absolute top-50 end-0 translate-middle-y me-3 opacity-25" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Terbaru</h5>
            <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No Order</th>
                            <th>Tanggal</th>
                            <th>Pembeli</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="ps-4 fw-bold text-primary">#{{ $order->id }}</td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="fw-bold d-block">{{ $order->user->name }}</span>
                                </td>
                                <td class="fw-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->status == 'pending') 
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($order->status == 'processing') 
                                        <span class="badge bg-info">Diproses</span>
                                    @elseif($order->status == 'shipped') 
                                        <span class="badge bg-primary">Dikirim</span>
                                    @elseif($order->status == 'delivered') 
                                        <span class="badge bg-success">Selesai</span>
                                    @else 
                                        <span class="badge bg-danger">Batal</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-light border text-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection