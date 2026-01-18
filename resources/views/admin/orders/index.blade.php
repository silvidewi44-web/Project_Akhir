@extends('admin.layouts.app')
@section('title', 'Kelola Pesanan')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h3 class="fw-bold text-dark mb-0">Daftar Pesanan Masuk</h3>

        <form action="{{ route('orders.index') }}" method="GET" style="min-width: 300px;">
            <div class="input-group">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari No. Order / Nama Pembeli..." 
                       value="{{ request('search') }}">
                
                @if(request('search'))
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
                
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Pembeli</th>
                            <th>Total</th>
                            <th>Metode Bayar</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark border">#{{ $order->id }}</span>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $order->user->name }}</div>
                                <small class="text-muted"><i class="bi bi-telephone"></i> {{ $order->phone }}</small>
                            </td>
                            <td class="fw-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @if($order->payment_method == 'cash_on_delivery') 
                                    <span class="badge bg-secondary">COD</span>
                                @elseif($order->payment_method == 'bank_transfer') 
                                    <span class="badge bg-primary">Transfer</span>
                                @else 
                                    <span class="badge bg-info">E-Wallet</span>
                                @endif
                            </td>
                            <td>
                                @if($order->status == 'pending') <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($order->status == 'processing') <span class="badge bg-info">Diproses</span>
                                @elseif($order->status == 'shipped') <span class="badge bg-primary">Dikirim</span>
                                @elseif($order->status == 'delivered') <span class="badge bg-success">Selesai</span>
                                @else <span class="badge bg-danger">Batal</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                @if(request('search'))
                                    <h5>Pesanan "{{ request('search') }}" tidak ditemukan.</h5>
                                    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Reset Pencarian</a>
                                @else
                                    <h5>Belum ada pesanan masuk.</h5>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection