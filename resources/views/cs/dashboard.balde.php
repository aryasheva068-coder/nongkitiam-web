<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard CS - Nongkitiam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <a class="navbar-brand" href="#">Nongkitiam CS Panel</a>
        <div>
            <span class="text-white me-3">Halo, {{ Auth::user()->name }}</span>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="alert alert-info shadow-sm">
            <h4>Selamat Datang di Dashboard Customer Service!</h4>
            <p class="mb-0">Halaman ini khusus untuk CS memantau pesanan masuk dari pelanggan.</p>
        </div>
        
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-white fw-bold">Daftar Pesanan Masuk</div>
            <div class="card-body">
                <p class="text-muted">Belum ada pesanan yang masuk hari ini. (Tempatkan data pesanan di sini).</p>
            </div>
        </div>
    </div>

</body>
</html>