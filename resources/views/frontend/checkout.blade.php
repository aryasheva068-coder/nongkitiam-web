<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pemesanan - Nongkitiam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdf5e6; font-family: 'Georgia', serif; }
        .checkout-card { background-color: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 30px; }
        .harga-text { color: #8b0000; font-weight: bold; font-size: 1.3rem; }
        .btn-kirim { background-color: #25D366; color: white; font-weight: bold; border: none; }
        .btn-kirim:hover { background-color: #1ebe57; color: white; }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="text-center mb-4">
            <h1 class="fw-bold" style="color: #8b0000;">Halaman Pemesanan</h1>
            <p class="text-muted">Lengkapi data diri Anda untuk melanjutkan pemesanan.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="checkout-card">
                    
                    <!-- Ringkasan Pesanan -->
                    <h4 class="mb-3 border-bottom pb-2">Ringkasan Pesanan</h4>
                    <div class="d-flex align-items-center mb-4">
                        @if($product->gambar)
                            <img src="{{ asset('products/' . $product->gambar) }}" width="120" class="img-thumbnail me-3">
                        @endif
                        <div>
                            <h5 class="fw-bold mb-1">{{ $product->nama_produk }}</h5>
                            <p class="text-muted mb-1">{{ $product->kategori }}</p>
                            <span class="harga-text">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Form Data Pemesan -->
                    <h4 class="mb-3 border-bottom pb-2">Data Pemesan</h4>
                    
                    <form id="formPesanan" action="https://wa.me/62895615803986" method="GET" target="_blank">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_pemesan" name="nama_pemesan" required placeholder="Masukkan nama Anda">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor WhatsApp</label>
                            <input type="text" class="form-control" id="no_hp" name="no_hp" required placeholder="Contoh: 08123456789">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Pengiriman</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Contoh: Kirim ke Bintaro sektor 9."></textarea>
                        </div>

                        <!-- INPUT KETERANGAN -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan Pesanan (Opsional)</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="2" placeholder="Contoh: Pedas, tanpa sayur, dll."></textarea>
                        </div>

                        <!-- INPUT HIDDEN UNTUK PESAN WA -->
                        <input type="hidden" name="text" id="wa_text">

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-kirim btn-lg rounded-pill" onclick="kirimWA(event)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-whatsapp me-2" viewBox="0 0 16 16">
                                    <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
                                </svg>
                                Kirim Pesanan via WhatsApp
                            </button>
                            <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-pill">Batal & Kembali ke Menu</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        function kirimWA(event) {
            event.preventDefault(); // Mencegah form langsung terkirim

            // Ambil nilai dari input
            let nama = document.getElementById('nama_pemesan').value;
            let hp = document.getElementById('no_hp').value;
            let alamat = document.getElementById('alamat').value;
            let keterangan = document.getElementById('keterangan').value;

            // Susun pesan WhatsApp
            let pesan = "Halo Nongkitiam Bintaro, saya ingin memesan menu *{{ $product->nama_produk }}* (Rp {{ number_format($product->harga, 0, ',', '.') }}).\n\n";
            pesan += "Berikut data pemesan saya:\n";
            pesan += "Nama: " + nama + "\n";
            pesan += "No HP: " + hp + "\n";
            pesan += "Alamat: " + alamat + "\n";
            
            if (keterangan !== "") {
                pesan += "Keterangan: " + keterangan + "\n";
            }

            // Masukkan pesan ke input hidden
            document.getElementById('wa_text').value = pesan;

            // Lanjutkan submit form
            document.getElementById('formPesanan').submit();
        }
    </script>

</body>
</html>