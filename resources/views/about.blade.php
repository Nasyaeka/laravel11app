@extends('category.layout')

@section('content')
<div class="container mt-4">
    <h1 class="text-warning mb-4">Tentang INGCO APP</h1>
    <p>INGCO APP adalah aplikasi CRUD berbasis Laravel 11 & Bootstrap 5 untuk mengelola produk Ingco. 
       Aplikasi ini memudahkan pengguna untuk:</p>

    <ul>
        <li>Melihat dan mengelola kategori produk</li>
        <li>Menambah, mengedit, dan menghapus menu produk</li>
        <li>Mengunggah gambar produk</li>
        <li>Memfilter produk berdasarkan kategori</li>
    </ul>

    <p>Aplikasi ini dibuat sebagai contoh pengelolaan inventaris produk 
       dengan antarmuka yang sederhana, responsive, dan user-friendly.</p>

    <!-- Tombol Back ke Home -->
    <div class="mt-4">
        <a href="{{ route('home') }}" class="btn btn-secondary">
            ← Kembali ke Home
        </a>
    </div>
</div>
@endsection
