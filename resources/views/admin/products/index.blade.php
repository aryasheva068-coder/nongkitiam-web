@extends('admin.layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Data Produk</h2>
        <div>
            <a href="{{ route('products.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
            <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Produk</a>
        </div>
    </div>

    <!-- FITUR PENCARIAN -->
    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="Cari nama produk atau kategori...">
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle" id="productTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $index => $product)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if($product->gambar)
                                <img src="{{ asset('products/' . $product->gambar) }}" width="80" class="img-thumbnail">
                            @endif
                        </td>
                        <td>{{ $product->nama_produk }}</td>
                        <td>{{ $product->kategori }}</td>
                        <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- SCRIPT JAVASCRIPT PENCARIAN -->
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#productTable tbody tr');

            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                if (text.includes(filter)) {
                    row.style.display = ''; // Tampilkan
                } else {
                    row.style.display = 'none'; // Sembunyikan
                }
            });
        });
    </script>
@endsection