<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Nongkitiam Bintaro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { width: 250px; background-color: #343a40; min-height: 100vh; position: fixed; top: 0; left: 0; color: white; }
        .sidebar h4 { text-align: center; padding: 20px 0; border-bottom: 1px solid #4b545c; margin: 0; }
        .sidebar a { display: block; color: #c2c7d0; padding: 15px 20px; text-decoration: none; border-bottom: 1px solid #4b545c; }
        .sidebar a:hover { background-color: #494e53; color: white; }
        .main-content { margin-left: 250px; padding: 20px; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Nongkitiam</h4>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('products.index') }}">Data Produk</a>
        <a href="#">Data Artikel</a>
        <a href="#">Profil Perusahaan</a>
        
        <!-- Tombol Lihat Website -->
        <div class="px-3 mt-3">
            <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-light w-100 mb-2">Lihat Website</a>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST" class="mt-3 px-3">
            @csrf
            <button type="submit" class="btn btn-danger w-100">Logout</button>
        </form>
    </div>

    <!-- Konten Utama -->
    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>