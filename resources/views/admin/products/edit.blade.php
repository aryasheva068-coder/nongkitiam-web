@extends('admin.layouts.app')

@section('content')
    <h2>Edit Produk</h2>
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="mt-3 bg-white p-4 rounded shadow-sm">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="{{ $product->nama_produk }}" required>
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control" value="{{ $product->kategori }}" required>
        </div>
        <div class="mb-3">
            <label>Harga (Angka)</label>
            <input type="number" name="harga" class="form-control" value="{{ $product->harga }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ $product->deskripsi }}</textarea>
        </div>
        <div class="mb-3">
            <label>Gambar (Biarkan kosong jika tidak diganti)</label>
            <input type="file" name="gambar" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection