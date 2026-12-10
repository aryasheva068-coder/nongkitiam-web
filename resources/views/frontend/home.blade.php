<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nongkitiam Bintaro - Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdf5e6; font-family: 'Georgia', serif; }
        html { scroll-behavior: smooth; }
        .hero-section { background-color: #8b0000; color: #fdf5e6; padding: 80px 0; text-align: center; border-bottom: 5px solid #ffd700; }
        .hero-section h1 { font-weight: bold; letter-spacing: 2px; }
        .card-menu { border: 1px solid #d3c4b1; border-radius: 15px; overflow: hidden; transition: transform 0.3s; box-shadow: 0 4px 10px rgba(0,0,0,0.1); background-color: white; }
        .card-menu:hover { transform: translateY(-8px); }
        .card-img-top { height: 250px; object-fit: cover; }
        .harga-text { color: #8b0000; font-weight: bold; font-size: 1.3rem; font-family: 'Arial', sans-serif;}
        .kategori-badge { background-color: #8b0000; color: #fdf5e6; border-radius: 20px; padding: 5px 15px; font-size: 0.8rem; }
        footer { background-color: #5a0000; color: #fdf5e6; padding: 20px 0; text-align: center; margin-top: 50px; }
        .filter-btn.active { background-color: #8b0000 !important; color: white !important; }
    </style>
</head>
<body>

    <!-- Tombol Keranjang di Atas -->
    <div class="container mt-3 text-end">
        <a href="{{ route('cart.view') }}" class="btn btn-dark shadow-sm">
            🛒 Keranjang (<span id="cart-count">{{ $cart_count ?? 0 }}</span>)
        </a>
    </div>

    <!-- Hero Section -->
    <div class="hero-section">
        <h1 class="display-3">NONGKITIAM</h1>
        <p class="lead">Bakmi • Roti • Kopi</p>
        <span class="badge bg-warning text-dark fs-6 mt-2">Bintaro</span>
    </div>

    <!-- Katalog Menu -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #8b0000;">Menu Favorit Kami</h2>
            <p class="text-muted">Pilih menu kesukaanmu dan rasakan sensasi rasanya</p>
            
            <div class="row justify-content-center mb-4 mt-4">
                <div class="col-md-8 text-center">
                    <input type="text" id="searchFront" class="form-control mb-3 shadow-sm" placeholder="Cari nama menu...">
                    <div class="btn-group shadow-sm" role="group">
                        <button class="btn btn-outline-danger filter-btn active" onclick="filterKategori('all', this)">Semua</button>
                        <button class="btn btn-outline-danger filter-btn" onclick="filterKategori('Makanan', this)">Makanan</button>
                        <button class="btn btn-outline-danger filter-btn" onclick="filterKategori('Minuman', this)">Minuman</button>
                        <button class="btn btn-outline-danger filter-btn" onclick="filterKategori('Dessert', this)">Dessert</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            @forelse($products as $product)
            <div class="col-md-6 col-lg-4 product-card" data-kategori="{{ $product->kategori }}">
                <div class="card card-menu h-100">
                    @if($product->gambar)
                        <img src="{{ asset('products/' . $product->gambar) }}" class="card-img-top" alt="{{ $product->nama_produk }}">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 250px;">Gambar tidak tersedia</div>
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-bold text-dark">{{ $product->nama_produk }}</h5>
                            <span class="kategori-badge">{{ $product->kategori }}</span>
                        </div>
                        <p class="card-text text-muted flex-grow-1">{{ $product->deskripsi }}</p>
                        
                        <!-- TOMBOL KERANJANG & PESAN -->
                        <div class="d-flex justify-content-between align-items-center mt-3 border-top pt-3">
                            <span class="harga-text">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                            <div>
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">+ Keranjang</button>
                                </form>
                                <a href="{{ route('checkout', $product->id) }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">Pesan</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted fs-4">Belum ada menu yang ditambahkan oleh Admin.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- SECTION TENTANG KAMI -->
    <div id="tentang-kami" class="container py-5 mb-5" style="background-color: white; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h2 class="fw-bold mb-3" style="color: #8b0000;">Tentang Nongkitiam</h2>
                <p class="text-muted" style="text-align: justify; font-size: 1.1rem; line-height: 1.8;">
                    Nongkitiam Bintaro hadir sebagai destinasi kuliner yang menggabungkan cita rasa otentik dengan suasana hangat. 
                    Kami menyajikan aneka Bakmi, Roti, dan Kopi pilihan yang diracik khusus untuk memanjakan lidah Anda.
                </p>
                <ul class="list-unstyled text-muted mt-4" style="font-size: 1.1rem;">
                    <li class="mb-2"><strong>📍 Lokasi:</strong> Bintaro</li>
                    <li><strong>⏰ Jam Buka:</strong> 07.00 - 22.00 WIB</li>
                </ul>
            </div>
            <div class="col-md-5 text-center">
                <img src="{{ asset('images/nongkitiam-foto.jpg') }}" alt="Nongkitiam" class="img-fluid rounded shadow" style="object-fit: cover; height: 300px; width: 100%;">
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p class="mb-0">&copy; 2026 Nongkitiam Bintaro. All rights reserved.</p>
    </footer>

    <!-- SCRIPT JAVASCRIPT -->
    <script>
        document.getElementById('searchFront').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let cards = document.querySelectorAll('.product-card');
            cards.forEach(card => {
                let text = card.textContent.toLowerCase();
                card.style.display = text.includes(filter) ? '' : 'none';
            });
        });

        function filterKategori(kategori, btn) {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            let cards = document.querySelectorAll('.product-card');
            cards.forEach(card => {
                let dataKategori = card.getAttribute('data-kategori');
                card.style.display = (kategori === 'all' || dataKategori === kategori) ? '' : 'none';
            });
        }
    </script>
</body>
</html>