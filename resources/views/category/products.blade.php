@extends('category.layout')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-warning">Product Category : {{ $category }}</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <a href="{{ url('/category-ingco') }}" class="btn btn-secondary mb-4">← Back to Category</a>

    <div class="row">
        @forelse($products as $product)
            <div class="col-md-4 col-sm-6 mb-4 d-flex">
                <div class="card shadow-sm flex-fill d-flex flex-column">

                    <!-- Label Diskon -->
                    @if($product->discount_percent && $product->discount_percent > 0)
                        <span class="badge bg-danger position-absolute top-0 end-0 m-3 p-2"
                              style="font-size:1rem; font-weight:bold; border-radius:0.5rem; z-index:10;">
                            -{{ $product->discount_percent }}%
                        </span>
                    @endif

                    <!-- Gambar Produk -->
                    <div class="text-center p-3">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" 
                                 class="img-fluid" 
                                 alt="{{ $product->name }}" 
                                 style="height:180px; object-fit:contain;">
                        @else
                            <img src="https://via.placeholder.com/300x200?text=No+Image" 
                                 class="img-fluid" 
                                 alt="No Image" 
                                 style="height:180px; object-fit:contain;">
                        @endif
                    </div>

                    <!-- Isi Card -->
                    <div class="card-body d-flex flex-column h-100">
                        <h5 class="card-title text-warning text-uppercase fw-bold mb-2" style="min-height:48px;">
                            {{ $product->name }}
                        </h5>

                        @php
                            $hargaAsli = $product->price;
                            $hargaDiskon = $product->discount_percent
                                ? $hargaAsli - ($product->discount_percent / 100 * $hargaAsli)
                                : $hargaAsli;
                        @endphp

                        @if($product->discount_percent)
                            <p class="text-muted text-decoration-line-through mb-1">
                                Rp {{ number_format($hargaAsli,0,',','.') }}
                            </p>
                        @endif
                        <p class="fw-bold text-danger mb-1">
                            Rp {{ number_format($hargaDiskon,0,',','.') }}
                        </p>

                        <small class="text-muted mb-3">Stok: {{ $product->stock }}</small>

                        <div class="mt-auto">

                            <!-- Tombol Beli Sekarang -->
                            <button class="btn btn-warning w-100 mb-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#buyModal{{ $product->id }}">
                                <i class="bi bi-cart-plus me-1"></i> Beli
                            </button>

                            <!-- Tombol Add to Cart -->
                            <button class="btn btn-light w-100 border mb-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#cartModal{{ $product->id }}">
                                <i class="bi bi-bag-plus me-1"></i> Add to Cart
                            </button>

                            <!-- Tombol Detail, Edit, Delete -->
                            <div class="d-flex gap-2">
                            <a href="{{ route('menu-products.show', $product->id) }}" class="btn btn-primary flex-fill">
                                <i class="bi bi-eye me-1"></i> Detail
                            </a>

                            <a href="{{ route('menu-products.edit', ['menu_product' => $product->id, 'from' => request()->path()]) }}"
                            class="btn btn-warning flex-fill">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </a>

                            <form action="{{ route('menu-products.destroy', $product->id) }}" method="POST" class="flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100"
                                        onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    <i class="bi bi-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                        </div>
                    </div>
                </div>
            </div>

           <!-- Modal Beli Sekarang -->
            <div class="modal fade" id="buyModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('transactions.checkout') }}" method="GET">
                            @csrf
                            <input type="hidden" name="menu_id" value="{{ $product->id }}">
                            <div class="modal-header bg-warning text-dark">
                                <h5 class="modal-title fw-bold">Beli Produk: {{ $product->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="text-center mb-3">
                                    @if($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid" style="max-height:150px;">
                                    @endif
                                </div>

                                <p>Harga Satuan:
                                    <span class="fw-bold text-danger">
                                        Rp {{ number_format($hargaDiskon,0,',','.') }}
                                    </span>
                                </p>
                                <p>Stok tersedia: {{ $product->stock }}</p>

                                <div class="mb-3">
                                    <label for="quantity_buy_{{ $product->id }}" class="form-label">Jumlah</label>
                                    <input type="number" name="quantity" id="quantity_buy_{{ $product->id }}"
                                           class="form-control" value="1" min="1" max="{{ $product->stock }}">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Beli Sekarang</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Add to Cart -->
            <div class="modal fade" id="cartModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $product->id }}">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">{{ $product->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="quantity_cart_{{ $product->id }}" class="form-label">Jumlah</label>
                                    <input type="number" name="quantity" id="quantity_cart_{{ $product->id }}"
                                           class="form-control" value="1" min="1" max="{{ $product->stock }}">
                                    <small class="text-muted">Stok tersedia: {{ $product->stock }}</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Tambahkan ke Keranjang</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        @empty
            <p class="text-center text-muted">Belum ada produk di kategori ini.</p>
        @endforelse
    </div>
</div>
@endsection
