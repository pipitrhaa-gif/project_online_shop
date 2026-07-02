<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Toko Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <h3 class="mb-4 fw-bold">Keranjang Belanja Anda</h3>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-body p-0">
                        <table class="table table-align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cart as $id => $details)
                                    <tr>
                                        <td>{{ $details['name'] }}</td>
                                        <td>Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                        <td>{{ $details['quantity'] }} pcs</td>
                                        <td>Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</td>
                                        <td>
                                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Keranjang Anda masih kosong. <a href="{{ route('home') }}">Belanja Sekarang</a></td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if(!empty($cart))
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white"><h5 class="mb-0">Ringkasan Belanja</h5></div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3 fs-5">
                            <strong>Total Harga:</strong>
                            <span class="text-primary fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <form action="{{ route('cart.checkout') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Alamat Pengiriman</label>
                                <textarea name="address" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor Telepon/HP</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 btn-lg">Proses Checkout</button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>
        <div class="mt-3">
            <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Katalog</a>
        </div>
    </div>
</body>
</html>