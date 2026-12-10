<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Nongkitiam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdf5e6; font-family: 'Georgia', serif; }
        .harga-text { color: #8b0000; font-weight: bold; }
        .btn-checkout { background-color: #25D366; color: white; font-weight: bold; border: none; }
        .btn-checkout:hover { background-color: #1ebe57; color: white; }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold m-0" style="color: #8b0000;">Keranjang Belanja</h2>
            <a href="{{ url('/') }}" class="btn btn-outline-dark btn-sm">Kembali ke Menu</a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0 @endphp
                        @forelse($cart as $id => $details)
                            @php $total += $details['harga'] * $details['quantity'] @endphp
                            <tr>
                                <td><img src="{{ asset('products/' . $details['gambar']) }}" width="80" class="img-thumbnail"></td>
                                <td class="fw-bold">{{ $details['nama_produk'] }}</td>
                                <td>Rp {{ number_format($details['harga'], 0, ',', '.') }}</td>
                                <td>{{ $details['quantity'] }}</td>
                                <td class="harga-text">Rp {{ number_format($details['harga'] * $details['quantity'], 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Hapus</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Keranjang kamu masih kosong. Yuk pilih menu dulu!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if(count($cart) > 0)
                <div class="d-flex justify-content-between align-items-center mt-4 border-top pt-3">
                    <h4>Total: <span class="harga-text">Rp {{ number_format($total, 0, ',', '.') }}</span></h4>
                    <div>
                        <a href="{{ url('/') }}" class="btn btn-secondary me-2">Lanjut Belanja</a>
                        <!-- Tombol Checkout -->
                        <button onclick="checkoutCart()" class="btn btn-checkout btn-lg rounded-pill px-4">
                            Checkout via WhatsApp
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- SCRIPT UNTUK KIRIM KE WHATSAPP -->
    <script>
        function checkoutCart() {
            // Ambil semua item dari keranjang (yang dirender oleh Blade)
            let items = [];
            @foreach($cart as $details)
                items.push("- {{ $details['nama_produk'] }} ({{ $details['quantity'] }}x)");
            @endforeach
            
            let totalHarga = "{{ number_format($total, 0, ',', '.') }}";
            
            // Susun pesan WhatsApp
            let pesan = "Halo Nongkitiam Bintaro, saya ingin memesan menu berikut:\n";
            pesan += items.join("\n");
            pesan += "\n\nTotal Harga: Rp " + totalHarga;
            pesan += "\n\nApakah pesanan ini bisa diproses?";
            
            // Buka WhatsApp
            let url = "https://wa.me/62895615803986?text=" + encodeURIComponent(pesan);
            window.open(url, '_blank');
        }
    </script>

</body>
</html>