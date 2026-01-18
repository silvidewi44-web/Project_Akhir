<div class="modal fade" id="productModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-5">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                            style="height: 300px; overflow: hidden;">
                            @if ($product->image)
                                <img src="{{ asset('images/products/' . $product->image) }}" class="img-fluid"
                                    alt="{{ $product->name }}" style="object-fit: contain; max-height: 100%;">
                            @else
                                <i class="bi bi-image text-muted fs-1"></i>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6 d-flex flex-column" style="max-height: 500px;">
                        <div>
                            <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
                            <h3 class="fw-bold text-dark mb-1">{{ $product->name }}</h3>

                            @php
                                $avgRating = $product->reviews->avg('rating');
                                $totalReviews = $product->reviews->count();
                            @endphp
                            <div class="mb-2 text-warning small">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= round($avgRating) ? '-fill' : '' }}"></i>
                                @endfor
                                <span class="text-muted ms-1">({{ $totalReviews }} Ulasan)</span>
                            </div>

                            <div class="mb-3">
                                @if($product->discount_price > 0 && $product->discount_price < $product->selling_price)
                                    <span class="text-decoration-line-through text-muted fs-5">
                                        Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                    </span>
                                    <br>
                                    <span class="text-danger fw-bold display-6">
                                        Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                                    </span>
                                @else
                                    <h2 class="text-success fw-bold">
                                        Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                    </h2>
                                @endif
                            </div>

                            <p class="text-muted mb-4">
                                {{ $product->description ?? 'Tidak ada deskripsi untuk produk ini.' }}
                            </p>
                        </div>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-4">
                            @csrf
                            <div class="d-flex align-items-end gap-3">
                                <div style="width: 80px;">
                                    <label class="form-label small fw-bold text-muted">Jumlah</label>
                                    <input type="number" name="quantity" class="form-control text-center fw-bold"
                                        value="1" min="1" max="{{ $product->stock }}">
                                </div>
                                <div class="flex-grow-1 d-flex gap-2">
                                    <button type="submit" name="action" value="add_cart"
                                        class="btn btn-outline-success flex-grow-1 fw-bold"
                                        {{ $product->stock < 1 ? 'disabled' : '' }}>
                                        <i class="bi bi-cart-plus"></i> +Keranjang
                                    </button>
                                    <button type="submit" name="action" value="buy_now"
                                        class="btn btn-success flex-grow-1 fw-bold"
                                        {{ $product->stock < 1 ? 'disabled' : '' }}>
                                        Beli Langsung
                                    </button>
                                </div>
                            </div>
                            <div class="mt-2">
                                @if ($product->stock > 10)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                        <i class="bi bi-check-circle-fill me-1"></i> Stok Aman: {{ $product->stock }}
                                    </span>
                                @elseif($product->stock > 0)
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                        <i class="bi bi-exclamation-circle-fill me-1"></i> Stok Menipis: Sisa
                                        {{ $product->stock }}!
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                        <i class="bi bi-x-circle-fill me-1"></i> Stok Habis
                                    </span>
                                @endif
                            </div>
                        </form>

                        <hr>

                        <div class="flex-grow-1 overflow-auto pe-2" style="max-height: 200px;">
                            <h6 class="fw-bold mb-3"><i class="bi bi-chat-left-text me-2"></i>Ulasan Pembeli</h6>
                            @forelse($product->reviews as $review)
                                <div class="card border-0 bg-light mb-2">
                                    <div class="card-body p-2">
                                        <div class="d-flex justify-content-between">
                                            <small class="fw-bold">{{ $review->user->name }}</small>
                                            <small class="text-muted" style="font-size: 0.7rem;">{{ $review->created_at->diffForHumans() }}</small>
                                        </div>
                                        <div class="text-warning small mb-1" style="font-size: 0.7rem;">
                                            @for ($j = 1; $j <= 5; $j++)
                                                <i class="bi bi-star{{ $j <= $review->rating ? '-fill' : '' }}"></i>
                                            @endfor
                                        </div>
                                        <p class="mb-0 small text-secondary">{{ $review->comment }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-3">
                                    <small class="text-muted">Belum ada ulasan.</small>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>