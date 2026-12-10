@extends('admin.layouts.app')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard Admin</h1>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Produk</h5>
                    <h2 class="display-5">{{ \App\Models\Product::count() }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-4">
        <h4>Selamat Datang, Administrator!</h4>
        <p>Gunakan menu di sebelah kiri untuk mengelola website Nongkitiam Bintaro.</p>
    </div>
@endsection