<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang - Nongkitiam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">

    <div class="container">
        <h2 class="mb-4">🛒 Keranjang Pesanan Anda</h2>
        <a href="{{ url('/') }}" class="btn btn-secondary mb-3">&larr; Lanjut Belanja</a>

        @if(session('cart'))
        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0 @endphp
                @foreach(session('cart') as $id => $details)
                    @php $total += $details['harga'] * $details['quantity'] @endphp
                    <tr>
                        <td>{{ $details['nama_produk'] }}</td>
                        <td>Rp {{ number_format($details['harga'], 0, ',', '.') }}</td>
                        <td>{{ $details['quantity'] }}</td>
                        <td>Rp {{ number_format($details['harga'] * $details['quantity'], 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end fw-bold">Total Bayar:</td>
                    <td colspan="2" class="fw-bold text-danger fs-5">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="text-end">
            <a href="https://wa.me/62895615803986?text=Halo%20Nongkitiam,%20saya%20ingin%20memesan%20menu%20berikut:%20{{ urlencode(collect(session('cart'))->map(fn($item) => $item['nama_produk'].' ('.$item['quantity'].'x)')->implode(', ')) }}%20dengan%20total%20Rp%20{{ number_format($total, 0, ',', '.') }}" target="_blank" class="btn btn-success btn-lg">Pesan Semua via WhatsApp</a>
        </div>

        @else
            <div class="alert alert-warning">Keranjang Anda masih kosong. Silakan pilih menu terlebih dahulu.</div>
        @endif
    </div>

</body>
</html>