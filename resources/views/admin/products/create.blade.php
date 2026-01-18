@extends('admin.layouts.app')
@section('title', 'Tambah Produk')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold">Tambah Produk</h5></div>
        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Harga Beli (Modal)</label>
                        <input type="number" class="form-control" name="price" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" class="form-control" name="selling_price" required>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-danger">Harga Promo (Opsional)</label>
                        <input type="number" class="form-control" name="discount_price" placeholder="0">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" name="stock" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Gambar Produk</label>
                        <input type="file" class="form-control" name="image">
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection