<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Makanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4>Form Pemesanan</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Makanan</label>
                        <input type="text" name="nama_makanan" class="form-control" required placeholder="Contoh: Nasi Goreng">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" required placeholder="Contoh: 2">
                    </div>

                    <!-- INPUT KETERANGAN DITAMBAHKAN DI SINI -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan Pesanan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Pedas, Tanpa Bawang, dll"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Lihat Daftar Pesanan</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>