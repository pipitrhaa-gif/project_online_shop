<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - Toko Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">OnlineShop</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <li class="nav-item me-3">
                            <span class="navbar-text">Halo, <strong>{{ Auth::user()->name }}</strong></span>
                        </li>
                        <li class="nav-item me-3">
                            <a class="nav-link text-secondary btn btn-link btn-sm text-decoration-none" href="{{ route('orders.index') }}">Pesanan Saya</a>
                        </li>
                        @if(Auth::user()->role === 'admin')
                            <li class="nav-item me-3">
                                <a class="btn btn-warning btn-sm" href="{{ route('admin.dashboard') }}">Ke Admin Panel</a>
                            </li>
                        @endif
                        <li class="nav-item me-3">
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('cart.index') }}">Keranjang</a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item me-2">
                            <a class="btn btn-outline-secondary btn-sm" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="p-4 mb-5 bg-primary text-white rounded-3 text-center shadow-sm">
            <h1>Selamat Belanja di OnlineShop!</h1>
            <p class="mb-0">Temukan produk-produk terbaik dengan harga terjangkau dan kualitas terjamin.</p>
        </div>

        <h3 class="mb-4 text-secondary fw-bold">Katalog Produk</h3>
        <div class="row">
            @forelse ($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">No Image</div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-dark mb-1">{{ $product->name }}</h5>
                            <p class="text-primary fw-semibold mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <p class="card-text text-muted small mb-3">{{ Str::limit($product->description, 60) }}</p>
                            <p class="card-text small mb-3">Stok: <span class="badge bg-info text-dark">{{ $product->stock }}</span></p>
                            <a href="{{ route('cart.add', $product->id) }}" class="btn btn-primary mt-auto w-100">Tambah ke Keranjang</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-md-12 text-center py-5 border rounded bg-white shadow-sm">
                    <p class="text-muted mb-0">Belum ada produk yang tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>