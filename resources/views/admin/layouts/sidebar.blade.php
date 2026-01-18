<div class="sidebar d-flex flex-column flex-shrink-0 p-3" style="width: 250px;">
    <a href="#"
        class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none sidebar-brand">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Semira" height="40">
        <span>SEMIRA</span>
    </a>
    <hr>
   <ul class="nav nav-pills flex-column mb-auto">
    
    <li class="nav-item">
        <a href="{{ route('dashboard') }}" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : 'text-white' }}">
            <i class="bi bi-speedometer2 me-2"></i>
            Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('orders.index') }}" class="nav-link {{ Request::is('admin/orders*') ? 'active' : 'text-white' }} d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-cart-fill me-2"></i> Pesanan
            </span>
            
            @if(isset($pendingOrdersCount) && $pendingOrdersCount > 0)
                <span class="badge bg-danger rounded-pill">{{ $pendingOrdersCount }}</span>
            @endif
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('products.index') }}" class="nav-link {{ Request::is('admin/products*') ? 'active' : 'text-white' }}">
            <i class="bi bi-box-seam me-2"></i>
            Produk
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('categories.index') }}" class="nav-link {{ Request::is('admin/categories*') ? 'active' : 'text-white' }}">
            <i class="bi bi-tags-fill me-2"></i>
            Kategori
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('reports.index') }}" class="nav-link {{ Request::is('admin/laporan*') ? 'active' : 'text-white' }}">
            <i class="bi bi-file-earmark-bar-graph me-2"></i>
            Laporan
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('users.index') }}" class="nav-link {{ Request::is('admin/users*') ? 'active' : 'text-white' }}">
            <i class="bi bi-people-fill me-2"></i>
            Pelanggan
        </a>
    </li>

</ul>

    <hr>

    <div class="dropdown">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100 text-start">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </div>
</div>
