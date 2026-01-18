@extends('admin.layouts.app')
@section('title', 'Laporan Keuangan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Laporan Laba Rugi</h3>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm no-print">
            <i class="bi bi-printer"></i> Cetak PDF
        </button>
    </div>

    <div class="card mb-4 shadow-sm border-0 no-print">
        <div class="card-body">
            <form action="{{ route('reports.index') }}" method="GET" class="row align-items-end g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-filter"></i> Tampilkan</button>
                        <a href="{{ route('reports.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 opacity-75">Total Omset (Penjualan)</p>
                            <h3 class="fw-bold">Rp {{ number_format($totalOmset, 0, ',', '.') }}</h3>
                        </div>
                        <i class="bi bi-wallet2 fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning text-dark h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 fw-bold opacity-75">Total Modal (HPP)</p>
                            <h3 class="fw-bold">Rp {{ number_format($totalModal, 0, ',', '.') }}</h3>
                        </div>
                        <i class="bi bi-box-seam fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-primary text-white h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 opacity-75">Laba Bersih</p>
                            <h3 class="fw-bold">Rp {{ number_format($totalProfit, 0, ',', '.') }}</h3>
                        </div>
                        <i class="bi bi-graph-up-arrow fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-bold py-3">Rincian Transaksi</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0 align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pembeli</th>
                            <th>Jml Barang</th>
                            <th>Omset</th>
                            <th>Estimasi Modal</th>
                            <th>Untung</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        @php
                            // Hitung modal per baris untuk ditampilkan di tabel
                            $rowModal = 0;
                            foreach($order->orderItems as $item) {
                                if($item->product) {
                                    $rowModal += ($item->product->price * $item->quantity);
                                }
                            }
                            $rowProfit = $order->total_amount - $rowModal;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                <strong>{{ $order->user->name }}</strong><br>
                                <small class="text-muted">#{{ $order->id }}</small>
                            </td>
                            <td class="text-center">{{ $order->orderItems->sum('quantity') }}</td>
                            
                            <td class="text-end fw-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="text-end text-danger">Rp {{ number_format($rowModal, 0, ',', '.') }}</td>
                            <td class="text-end text-primary fw-bold">Rp {{ number_format($rowProfit, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Tidak ada data penjualan (Delivered) pada periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        .card { border: 1px solid #ddd !important; }
        .bg-success, .bg-warning, .bg-primary { 
            background-color: white !important; 
            color: black !important; 
            border: 1px solid #000 !important;
        }
    }
</style>
@endsection