<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Berhasil - Toko Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 text-center">
        <div class="card p-5 shadow-sm mx-auto" style="max-width: 600px;">
            <h1 class="text-success mb-3">🎉 Pesanan Berhasil!</h1>
            <p class="fs-5 text-muted">Terima kasih telah berbelanja di Toko Online kami. Pesanan Anda telah dicatat dan sedang diproses oleh tim kami.</p>
            <div class="mt-4 gap-2 d-md-flex justify-content-center">
                <a href="{{ route('home') }}" class="btn btn-primary">Kembali Belanja</a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Lihat Status Pesanan</a>
            </div>
        </div>
    </div>
</body>
</html>