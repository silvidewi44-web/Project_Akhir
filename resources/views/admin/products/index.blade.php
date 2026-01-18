@extends('admin.layouts.app')
@section('title', 'Kelola Produk')
@section('style')
    <style>
        /* Tombol Bulat Keren */
        .btn-circle {
            width: 35px; height: 35px; padding: 0; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            transition: all 0.3s; box-shadow: 0 3px 5px rgba(25, 135, 84, 0.2);
        }
        .btn-circle:hover { transform: scale(1.15) rotate(90deg); background-color: #157347 !important; }

        /* Input Stok Besar */
        .input-stock-large {
            font-size: 2rem; font-weight: bold; color: #198754;
            border: 2px solid #e9ecef; background-color: #f8f9fa;
        }

        /* Toggle Switch Keren */
        .form-check-input { cursor: pointer; width: 3em; height: 1.5em; }
        .form-check-input:checked { background-color: #dc3545; border-color: #dc3545; } /* Merah saat promo aktif */
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <h3 class="fw-bold text-dark mb-0">Daftar Produk</h3>
            <div class="d-flex gap-2">
                <form action="{{ route('products.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari..." value="{{ request('search') }}">
                        @if(request('search'))
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                        @endif
                        <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
                <a href="{{ route('products.create') }}" class="btn btn-primary text-nowrap"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th style="min-width: 150px;">Harga Jual</th> <th class="text-center">Promo?</th> <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if ($product->image)
                                                <img src="{{ asset('images/products/' . $product->image) }}" width="40" class="rounded me-2 border">
                                            @else
                                                <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center border" style="width:40px; height:40px;"><i class="bi bi-image text-muted"></i></div>
                                            @endif
                                            <span class="fw-bold text-truncate" style="max-width: 150px;">{{ $product->name }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $product->category->name }}</span></td>
                                    
                                    <td>
                                        @if($product->discount_price > 0 && $product->discount_price < $product->selling_price)
                                            <small class="text-decoration-line-through text-muted d-block">
                                                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                            </small>
                                            <span class="text-danger fw-bold fs-6">
                                                Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-dark fw-bold">
                                                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" 
                                                id="promoSwitch{{ $product->id }}"
                                                {{ ($product->discount_price > 0) ? 'checked' : '' }}
                                                data-bs-toggle="modal" 
                                                data-bs-target="#promoModal{{ $product->id }}">
                                        </div>

                                        <div class="modal fade" id="promoModal{{ $product->id }}" tabindex="-1" data-bs-backdrop="static">
                                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header {{ ($product->discount_price > 0) ? 'bg-danger' : 'bg-primary' }} text-white py-2">
                                                        <h6 class="modal-title fw-bold">
                                                            {{ ($product->discount_price > 0) ? 'Edit / Hapus Promo' : 'Aktifkan Promo' }}
                                                        </h6>
                                                        <button type="button" class="btn-close btn-close-white" 
                                                            data-bs-dismiss="modal" 
                                                            onclick="resetSwitch({{ $product->id }}, {{ $product->discount_price > 0 ? 1 : 0 }})"></button>
                                                    </div>
                                                    <form action="{{ route('products.updateDiscount', $product->id) }}" method="POST">
                                                        @csrf @method('PUT')
                                                        <div class="modal-body text-center">
                                                            <p class="small text-muted mb-2">Harga Asli: <strong>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</strong></p>
                                                            <div class="form-group mb-3">
                                                                <label class="fw-bold small mb-1">Set Harga Promo</label>
                                                                <div class="input-group">
                                                                    <span class="input-group-text border-0 bg-light">Rp</span>
                                                                    <input type="number" name="discount_price" 
                                                                        class="form-control text-center fw-bold text-danger" 
                                                                        value="{{ $product->discount_price > 0 ? $product->discount_price : '' }}" 
                                                                        placeholder="0" required>
                                                                </div>
                                                                <small class="text-muted" style="font-size: 0.7rem;">Masukkan harga setelah didiskon</small>
                                                            </div>
                                                            @if($product->discount_price > 0)
                                                                <button type="submit" name="remove_discount" value="1" class="btn btn-outline-secondary btn-sm w-100 mb-2">
                                                                    <i class="bi bi-x-circle"></i> Matikan Promo
                                                                </button>
                                                            @endif
                                                        </div>
                                                        <div class="modal-footer justify-content-center py-2 bg-light">
                                                            <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Simpan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="align-middle">
                                        <div class="d-flex align-items-center justify-content-between" style="min-width: 90px;">
                                            <span class="fw-bold {{ $product->stock <= 5 ? 'text-danger' : 'text-dark' }}">{{ $product->stock }}</span>
                                            
                                            <button type="button" class="btn btn-success btn-circle ms-2"
                                                data-bs-toggle="modal" data-bs-target="#addStockModal{{ $product->id }}"
                                                title="Tambah Stok">
                                                <i class="bi bi-plus-lg fs-6"></i>
                                            </button>
                                        </div>

                                        <div class="modal fade" id="addStockModal{{ $product->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-sm modal-dialog-centered">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <div class="modal-header bg-success text-white py-2 border-0">
                                                        <h6 class="modal-title fw-bold small"><i class="bi bi-box-seam me-1"></i> Tambah Stok</h6>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('products.addStock', $product->id) }}" method="POST">
                                                        @csrf @method('PUT')
                                                        <div class="modal-body text-center pt-4">
                                                            <p class="text-muted small mb-1 text-uppercase fw-bold">Stok Saat Ini</p>
                                                            <h2 class="fw-bold text-dark mb-3">{{ $product->stock }}</h2>
                                                            <div class="d-flex align-items-center justify-content-center text-success mb-2">
                                                                <i class="bi bi-arrow-down-circle-fill fs-4"></i>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="small text-muted mb-1">Masukkan Jumlah Baru</label>
                                                                <input type="number" name="stock_in" class="form-control form-control-lg text-center input-stock-large rounded-pill" placeholder="0" min="1" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-0 justify-content-center pb-4">
                                                            <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                                                                <i class="bi bi-save me-1"></i> Simpan
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning text-white"><i class="bi bi-pencil-square"></i></a>
                                            <form id="deleteForm{{ $product->id }}" action="{{ route('products.destroy', $product->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $product->id }})"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center py-5">Tidak ada produk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function resetSwitch(id, originalState) {
            const switchEl = document.getElementById('promoSwitch' + id);
            switchEl.checked = originalState == 1;
        }

        function confirmDelete(id) {
            swal({ title: "Yakin hapus?", text: "Data hilang permanen!", icon: "warning", buttons: true, dangerMode: true })
            .then((willDelete) => { if (willDelete) document.getElementById('deleteForm' + id).submit(); });
        }
    </script>
@endsection