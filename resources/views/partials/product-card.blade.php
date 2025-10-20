{{-- resources/views/partials/product-card.blade.php --}}
@props(['product', 'hargaDiskon'])

<div class="card shadow-sm flex-fill d-flex flex-column product-card position-relative h-100">

    {{-- Link ke detail produk (hanya bagian atas card) --}}
    <a href="{{ route('menu-products.show', $product->id) }}" class="text-decoration-none text-dark flex-grow-1 d-flex flex-column">
        {{-- Badge diskon --}}
        @if(isset($product->discount_percent) && $product->discount_percent > 0)
            <span class="badge bg-danger position-absolute top-0 end-0 m-3 p-2 discount-badge">
                -{{ $product->discount_percent }}%
            </span>
        @endif

        {{-- Gambar --}}
        <div class="card-img-container">
            @if(!empty($product->image))
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="img-top">
            @else
                <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No image" class="card-img-top">
            @endif
        </div>

        {{-- Isi card --}}
        <div class="card-body d-flex flex-column">
            <h5 class="card-title text-center text-uppercase fw-bold mb-2">
                {{ $product->name }}
            </h5>

            @php
                $hargaAsli = $product->price ?? 0;
                $hargaDiskon = $hargaDiskon ?? $hargaAsli;
            @endphp

            @if(!empty($product->discount_percent))
                <p class="text-muted text-decoration-line-through mb-1 text-center">
                    Rp {{ number_format($hargaAsli,0,',','.') }}
                </p>
            @endif

            <p class="fw-bold text-danger mb-1 text-center">
                Rp {{ number_format($hargaDiskon,0,',','.') }}
            </p>

            <small class="text-muted mb-1 text-center">Stok: {{ $product->stock ?? '-' }}</small>
            <small class="text-center fw-semibold mb-3" style="color: #ff9800;">Terjual: {{ $product->sold ?? 0 }}</small>
        </div>
    </a>

    {{-- Tombol beli di luar link --}}
    <div class="p-3 pt-0 mt-auto">
        <button type="button"
                class="btn btn-warning w-100"
                data-bs-toggle="modal"
                data-bs-target="#buyModal{{ $product->id }}">
            <i class="bi bi-cart-plus me-1"></i> Beli
        </button>
    </div>
</div>
