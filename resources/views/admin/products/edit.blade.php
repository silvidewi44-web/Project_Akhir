@extends('admin.layouts.app')
@section('title', 'Edit Produk')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold">Edit Produk</h5></div>
        <div class="card-body">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" name="name" value="{{ $product->name }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category_id" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Harga Beli</label>
                        <input type="number" class="form-control" name="price" value="{{ $product->price }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" class="form-control" name="selling_price" value="{{ $product->selling_price }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label text-danger">Harga Promo (Opsional)</label>
                        <input type="number" class="form-control" name="discount_price" value="{{ $product->discount_price }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" name="stock" value="{{ $product->stock }}" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" rows="3">{{ $product->description }}</textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Gambar (Kosongkan jika tidak diganti)</label>
                        @if($product->image)
                            <div class="mb-2"><img src="{{ asset('images/products/'.$product->image) }}" width="80" class="rounded"></div>
                        @endif
                        <input type="file" class="form-control" name="image">
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection