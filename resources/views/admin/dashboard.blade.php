<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Toko Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Panel</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="p-5 mb-4 bg-light rounded-3 border">
                    <div class="container-fluid py-5">
                        <h1 class="display-5 fw-bold">Selamat Datang, Admin!</h1>
                        <p class="col-md-8 fs-4">Melalui halaman ini, Anda dapat mengelola data produk, melihat pesanan dari pembeli, dan mengontrol performa toko online Anda.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Kelola Produk (CRUD)</a>
                        <a href="{{ route('admin.orders.index') }}" class="btn bg-dark text-white btn-lg ms-2">Lihat Pesanan Masuk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>