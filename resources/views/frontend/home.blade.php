@extends('frontend.layouts.app')

@section('content')
    <div class="bg-light py-5 mb-5">
        <div class="container text-center">
            <h1 class="display-4 fw-bold" style="color: #14452F;">Belanja Sembako Hemat</h1>
            <p class="lead text-muted">Lengkap, Murah, dan Terpercaya.</p>
            <div class="row justify-content-center mt-4">
                <div class="col-md-6">
                    <form action="{{ route('home') }}" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control form-control-lg border-end-0"
                                placeholder="Cari produk apa hari ini?" value="{{ request('search') }}">

                            @if (request('search'))
                                <a href="{{ route('home') }}"
                                    class="btn btn-light border border-start-0 d-flex align-items-center text-muted"
                                    title="Hapus Pencarian">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            @endif

                            <button class="btn btn-success" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row justify-content-center mt-3">
                <div class="col-md-8 text-center">
                    <a href="{{ route('home') }}"
                        class="badge rounded-pill text-decoration-none px-3 py-2 me-1 mb-2 {{ !request('category') ? 'bg-success' : 'bg-secondary' }}">
                        Semua
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('home', ['category' => $cat->name]) }}"
                            class="badge rounded-pill text-decoration-none px-3 py-2 me-1 mb-2 {{ request('category') == $cat->name ? 'bg-success' : 'bg-secondary' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>
            </div>
    </div>

    @if (!empty($promoProducts) && $promoProducts->count() > 0)
        <div class="container mb-5">
            <div class="d-flex align-items-center mb-3">
                <h4 class="fw-bold mb-0 text-danger"><i class="bi bi-fire me-2"></i>Promo Hari Ini</h4>
                <div class="ms-auto border-bottom flex-grow-1 ms-3"></div>
            </div>

            <div class="row">
                @foreach ($promoProducts as $product)
                    <div class="col-md-3 col-6 mb-4">
                        <div class="card h-100 border-danger shadow-sm">
                            <div class="position-absolute top-0 start-0 bg-danger text-white px-2 py-1 small fw-bold rounded-end"
                                style="z-index: 10;">
                                Promo
                            </div>
                            
                            <div style="height: 180px; overflow: hidden;"
                                class="bg-light d-flex align-items-center justify-content-center">
                                <img src="{{ $product->image ? asset('images/products/' . $product->image) : 'https://via.placeholder.com/150' }}"
                                    class="img-fluid" style="max-height: 100%;">
                            </div>
                            
                            <div class="card-body text-center">
                                <h6 class="card-title fw-bold text-truncate">{{ $product->name }}</h6>
                                <small class="text-decoration-line-through text-muted">Rp
                                    {{ number_format($product->selling_price, 0, ',', '.') }}</small>
                                <br>
                                <span class="text-danger fw-bold fs-5">Rp
                                    {{ number_format($product->discount_price, 0, ',', '.') }}</span>

                                <div class="d-grid mt-2">
                                    <button type="button" class="btn btn-sm btn-danger rounded-pill" data-bs-toggle="modal"
                                        data-bs-target="#productModal{{ $product->id }}">
                                        Lihat Promo
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @include('frontend.partials.product_modal', ['product' => $product])
                @endforeach
            </div>
        </div>
    @endif

    @if (!empty($bestSellers) && $bestSellers->count() > 0)
        <div class="container mb-5">
            <div class="d-flex align-items-center mb-3">
                <h4 class="fw-bold mb-0 text-success"><i class="bi bi-trophy-fill me-2"></i>Paling Sering Dibeli</h4>
                <div class="ms-auto border-bottom flex-grow-1 ms-3"></div>
            </div>

            <div class="row">
                @foreach ($bestSellers as $product)
                    <div class="col-md-3 col-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm"
                            style="background: linear-gradient(to bottom right, #f8fff9, #fff);">
                            <div style="height: 180px; overflow: hidden;"
                                class="d-flex align-items-center justify-content-center">
                                <img src="{{ $product->image ? asset('images/products/' . $product->image) : 'https://via.placeholder.com/150' }}"
                                    class="img-fluid" style="max-height: 100%;">
                            </div>
                            <div class="card-body text-center">
                                <h6 class="card-title fw-bold text-truncate">{{ $product->name }}</h6>
                                <span class="badge bg-warning text-dark mb-2">Terjual
                                    {{ $product->order_items_sum_quantity ?? 0 }}x</span>
                                <br>
                                
                                @if($product->discount_price > 0 && $product->discount_price < $product->selling_price)
                                    <small class="text-decoration-line-through text-muted">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</small>
                                    <br>
                                    <span class="text-danger fw-bold">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-success fw-bold">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</span>
                                @endif

                                <div class="d-grid mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill"
                                        data-bs-toggle="modal" data-bs-target="#productModal{{ $product->id }}">
                                        Beli
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @include('frontend.partials.product_modal', ['product' => $product])
                @endforeach
            </div>
        </div>
    @endif

    <div class="container mb-3">
        <h4 class="fw-bold">Semua Produk</h4>
    </div>

    <div class="container mb-5">
        <div class="row">
            @forelse($products as $product)
                <div class="col-md-3 col-6 mb-4">
                    <div class="card h-100 shadow-sm border-0 product-card">
                        <div style="height: 200px; overflow: hidden;"
                            class="bg-light d-flex align-items-center justify-content-center rounded-top position-relative">
                            @if ($product->image)
                                <img src="{{ asset('images/products/' . $product->image) }}" class="card-img-top"
                                    alt="{{ $product->name }}" style="object-fit: cover; height: 100%; width: 100%;">
                            @else
                                <i class="bi bi-image text-muted fs-1"></i>
                            @endif

                            <span class="position-absolute top-0 end-0 badge bg-warning text-dark m-2 shadow-sm">
                                Stok: {{ $product->stock }}
                            </span>
                            
                             @if($product->discount_price > 0 && $product->discount_price < $product->selling_price)
                                <span class="position-absolute top-0 start-0 badge bg-danger text-white m-2 shadow-sm">
                                    Promo
                                </span>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column text-center">
                            <a href="{{ route('home', ['category' => $product->category->name]) }}"
                                class="text-decoration-none">
                                <small class="text-muted mb-1 text-uppercase"
                                    style="font-size: 0.7rem; letter-spacing: 1px;">
                                    {{ $product->category->name }}
                                </small>
                            </a>

                            <h5 class="card-title text-dark fw-bold mb-2 text-truncate">{{ $product->name }}</h5>

                            <div class="mb-3">
                                @if($product->discount_price > 0 && $product->discount_price < $product->selling_price)
                                    <small class="text-decoration-line-through text-muted me-2">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</small>
                                    <span class="text-danger fw-bold fs-5">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-success fw-bold fs-5">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</span>
                                @endif
                            </div>

                            <div class="mt-auto d-grid">
                                <button type="button" class="btn btn-outline-success rounded-pill btn-sm fw-bold"
                                    data-bs-toggle="modal" data-bs-target="#productModal{{ $product->id }}">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @include('frontend.partials.product_modal', ['product' => $product])
            @empty
                <div class="col-12 text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" width="100"
                        class="mb-3 opacity-50">
                    <h4 class="text-muted">Belum ada produk yang tersedia.</h4>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@section('js')
@endsection