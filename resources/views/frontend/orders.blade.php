@extends('frontend.layouts.app')

@section('css')
    <style>
        /* CSS Stepper */
        .stepper-wrapper { display: flex; justify-content: space-between; margin-bottom: 20px; margin-top: 10px; }
        .stepper-item { position: relative; display: flex; flex-direction: column; align-items: center; flex: 1; }
        .stepper-item::before { position: absolute; content: ""; border-bottom: 2px solid #ccc; width: 100%; top: 15px; left: -50%; z-index: 2; }
        .stepper-item::after { position: absolute; content: ""; border-bottom: 2px solid #ccc; width: 100%; top: 15px; left: 50%; z-index: 2; }
        .stepper-item .step-counter { position: relative; z-index: 5; display: flex; justify-content: center; align-items: center; width: 30px; height: 30px; border-radius: 50%; background: #ccc; color: #fff; margin-bottom: 6px; font-weight: bold; }
        .stepper-item.active .step-counter { background-color: #198754; }
        .stepper-item.completed .step-counter { background-color: #198754; }
        .stepper-item.completed::after, .stepper-item.completed::before { border-bottom: 2px solid #198754; }
        .stepper-item:first-child::before { content: none; }
        .stepper-item:last-child::after { content: none; }
        .step-name { font-size: 0.8rem; color: #666; font-weight: 600; text-align: center; }
        .stepper-item.active .step-name { color: #198754; font-weight: bold; }
    </style>
@endsection

@section('content')
    <div class="container py-5">
        
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <h3 class="fw-bold mb-0"><i class="bi bi-box-seam me-2"></i> Lacak Pesanan Saya</h3>
            
            <form action="{{ route('orders') }}" method="GET" class="d-flex gap-2 align-items-center bg-white p-2 rounded shadow-sm">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-calendar"></i></span>
                    <input type="date" name="start_date" class="form-control border-0 bg-light" 
                           value="{{ request('start_date') }}" placeholder="Dari" required>
                </div>
                <span class="fw-bold text-muted">-</span>
                <div class="input-group input-group-sm">
                    <input type="date" name="end_date" class="form-control border-0 bg-light" 
                           value="{{ request('end_date') }}" placeholder="Sampai" required>
                </div>
                <button type="submit" class="btn btn-success btn-sm fw-bold px-3">Filter</button>
                @if(request('start_date'))
                    <a href="{{ route('orders') }}" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </form>
        </div>

        @if ($orders->isEmpty())
            <div class="text-center py-5 bg-white rounded shadow-sm">
                <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" width="80" class="mb-3 opacity-50">
                @if(request('start_date'))
                    <h5 class="text-muted">Tidak ada pesanan pada tanggal tersebut.</h5>
                    <a href="{{ route('orders') }}" class="btn btn-outline-secondary mt-2">Lihat Semua Pesanan</a>
                @else
                    <h5 class="text-muted">Kamu belum pernah belanja.</h5>
                    <a href="{{ route('home') }}" class="btn btn-success mt-2">Mulai Belanja</a>
                @endif
            </div>
        @else
            <div class="row">
                @foreach ($orders as $order)
                    <div class="col-12 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <span class="fw-bold">No. Order: #{{ $order->id }}</span>
                                    <br>
                                    <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    @if ($order->status == 'cancelled')
                                        <span class="badge bg-danger">DIBATALKAN</span>
                                    @else
                                        <span class="badge bg-light text-dark border">{{ strtoupper($order->status) }}</span>
                                    @endif

                                    @if ($order->status == 'pending')
                                        <form action="{{ route('front.cancel_order', $order->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');">
                                            @csrf @method('PUT')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                                <i class="bi bi-x-circle me-1"></i> Batalkan
                                            </button>
                                        </form>
                                    @endif

                                    @if ($order->status == 'pending' && !$order->payment_proof && $order->payment_method != 'cash_on_delivery')
                                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3"
                                            data-bs-toggle="modal" data-bs-target="#uploadModal{{ $order->id }}">
                                            <i class="bi bi-upload me-1"></i> Upload Bukti
                                        </button>
                                    @elseif($order->status == 'pending' && $order->payment_method == 'cash_on_delivery')
                                        <span class="badge bg-secondary rounded-pill px-3 py-2">
                                            <i class="bi bi-cash-stack me-1"></i> Bayar di Tempat
                                        </span>
                                    @elseif($order->payment_proof)
                                        <a href="{{ asset('images/payments/' . $order->payment_proof) }}" target="_blank"
                                            class="btn btn-outline-info btn-sm rounded-pill px-3">
                                            <i class="bi bi-eye me-1"></i> Lihat Bukti
                                        </a>
                                    @endif

                                    <div class="modal fade" id="uploadModal{{ $order->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Upload Bukti Pembayaran #{{ $order->id }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="{{ route('front.upload_proof', $order->id) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <p class="text-center text-muted small mb-3">Silakan transfer ke:</p>
                                                        <div class="list-group mb-4">
                                                            <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                                                                <div class="d-flex align-items-center">
                                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" width="50" class="me-3" alt="BCA">
                                                                    <div style="line-height: 1.2;">
                                                                        <small class="d-block text-muted" style="font-size: 0.75rem;">Bank BCA</small>
                                                                        <span class="fw-bold fs-5 text-dark">123-456-7890</span>
                                                                    </div>
                                                                </div>
                                                                <span class="badge bg-light text-dark border rounded-pill">a.n Semira</span>
                                                            </div>
                                                        </div>
                                                        <div class="p-3 bg-light rounded border border-dashed text-center">
                                                            <label class="form-label fw-bold text-secondary mb-2">Upload Bukti Transfer</label>
                                                            <input type="file" name="payment_proof" class="form-control form-control-sm" required accept="image/*">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary">Kirim Bukti</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                @if ($order->status != 'cancelled')
                                    @php
                                        $step = 0;
                                        if ($order->status == 'pending') $step = 1;
                                        elseif ($order->status == 'processing') $step = 2;
                                        elseif ($order->status == 'shipped') $step = 3;
                                        elseif ($order->status == 'delivered') $step = 4;
                                    @endphp
                                    <div class="stepper-wrapper">
                                        <div class="stepper-item {{ $step >= 1 ? 'completed active' : '' }}">
                                            <div class="step-counter"><i class="bi bi-clock"></i></div>
                                            <div class="step-name">Menunggu</div>
                                        </div>
                                        <div class="stepper-item {{ $step >= 2 ? 'completed active' : '' }}">
                                            <div class="step-counter"><i class="bi bi-gear"></i></div>
                                            <div class="step-name">Diproses</div>
                                        </div>
                                        <div class="stepper-item {{ $step >= 3 ? 'completed active' : '' }}">
                                            <div class="step-counter"><i class="bi bi-truck"></i></div>
                                            <div class="step-name">Dikirim</div>
                                        </div>
                                        <div class="stepper-item {{ $step >= 4 ? 'completed active' : '' }}">
                                            <div class="step-counter"><i class="bi bi-check-lg"></i></div>
                                            <div class="step-name">Selesai</div>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-danger d-flex align-items-center">
                                        <i class="bi bi-x-circle-fill me-2 fs-4"></i>
                                        <div>
                                            <strong>Pesanan Dibatalkan</strong>
                                            <p class="mb-0 small">Silakan hubungi admin jika ini kesalahan.</p>
                                        </div>
                                    </div>
                                @endif

                                <hr>

                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h6 class="fw-bold mb-2">Produk dibeli:</h6>
                                        <ul class="list-unstyled mb-0">
                                            @foreach ($order->orderItems as $item)
                                                <li class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                                    <div class="d-flex align-items-center">
                                                        @if ($item->product->image)
                                                            <img src="{{ asset('images/products/' . $item->product->image) }}" width="50" class="rounded me-2 border">
                                                        @endif
                                                        <div>
                                                            <span class="fw-bold">{{ $item->product->name }}</span>
                                                            <span class="text-muted small">x{{ $item->quantity }}</span>
                                                        </div>
                                                    </div>

                                                    @if ($order->status == 'delivered')
                                                        @php
                                                            $isReviewed = \App\Models\Review::where('user_id', Auth::id())
                                                                ->where('order_id', $order->id)
                                                                ->where('product_id', $item->product_id)
                                                                ->exists();
                                                        @endphp

                                                        @if (!$isReviewed)
                                                            <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#reviewModal{{ $item->id }}">
                                                                <i class="bi bi-star"></i> Nilai
                                                            </button>

                                                            <div class="modal fade" id="reviewModal{{ $item->id }}" tabindex="-1">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title">Ulas {{ $item->product->name }}</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                        </div>
                                                                        <form action="{{ route('front.review.store') }}" method="POST">
                                                                            @csrf
                                                                            <div class="modal-body">
                                                                                <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                                                                <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                                                
                                                                                <div class="mb-3 text-center">
                                                                                    <label class="form-label d-block">Berikan Bintang</label>
                                                                                    <select name="rating" class="form-select w-50 mx-auto text-center" required>
                                                                                        <option value="5">⭐⭐⭐⭐⭐ (Sempurna)</option>
                                                                                        <option value="4">⭐⭐⭐⭐ (Bagus)</option>
                                                                                        <option value="3">⭐⭐⭐ (Biasa)</option>
                                                                                        <option value="2">⭐⭐ (Kurang)</option>
                                                                                        <option value="1">⭐ (Buruk)</option>
                                                                                    </select>
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label class="form-label">Komentar</label>
                                                                                    <textarea name="comment" class="form-control" rows="3" placeholder="Bagaimana kualitas produknya?"></textarea>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @else
                                                            <span class="badge bg-success"><i class="bi bi-check"></i> Dinilai</span>
                                                        @endif
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                        <small class="text-muted d-block">Total Belanja</small>
                                        <h5 class="fw-bold text-success">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection