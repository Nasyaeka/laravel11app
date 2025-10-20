@extends('category.layout')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>
                Detail Menu Produk
                <a href="{{ url()->previous() }}" class="btn btn-danger float-end">
                    ← Back
                </a>
            </h4>
        </div>

        <div class="card-body">
            <!-- Nama Menu -->
            <div class="mb-3">
                <strong>Nama Menu:</strong>
                <p>{{ $menu_product->name }}</p>
            </div>

            <!-- Deskripsi -->
            <div class="mb-3">
                <strong>Deskripsi:</strong>
                <p>{{ $menu_product->description ?? '-' }}</p>
            </div>

            <!-- Harga -->
            <div class="mb-3">
                <strong>Harga:</strong>
                @if($menu_product->discount_percent > 0)
                    @php
                        $hargaAsli   = $menu_product->price;
                        $potongan    = ($menu_product->discount_percent / 100) * $hargaAsli;
                        $hargaDiskon = $hargaAsli - $potongan;
                    @endphp

                    <p class="text-muted text-decoration-line-through">
                        Rp {{ number_format($hargaAsli, 0, ',', '.') }}
                    </p>
                    <p class="fw-bold text-danger">
                        Rp {{ number_format($hargaDiskon, 0, ',', '.') }}
                    </p>
                    <span class="badge bg-success">
                        Diskon {{ $menu_product->discount_percent }}%
                    </span>
                @else
                    <p>
                        Rp {{ number_format($menu_product->price, 0, ',', '.') }}
                    </p>
                @endif
            </div>

            <!-- Stok -->
            <div class="mb-3">
                <strong>Stok:</strong>
                <p>{{ $menu_product->stock }}</p>
            </div>

            <!-- Gambar -->
            <div class="mb-3">
                <strong>Gambar:</strong><br>
                @if($menu_product->image)
                    <img src="{{ asset('storage/' . $menu_product->image) }}" width="200" alt="Gambar Menu">
                @else
                    <p class="text-muted">Tidak ada gambar</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
