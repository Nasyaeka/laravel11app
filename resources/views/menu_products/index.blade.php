@extends('category.layout')

@section('content')

<!-- Flash message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Filter Kategori -->
<div class="mb-3">
    <h5>Filter Kategori:</h5>
    <a href="{{ route('menu-products.index') }}" 
       class="btn btn-sm {{ request('category') == null ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
    <a href="{{ route('menu-products.index', ['category' => 'Hand Tools']) }}" 
       class="btn btn-sm {{ request('category') == 'Hand Tools' ? 'btn-primary' : 'btn-outline-primary' }}">Hand Tools</a>
    <a href="{{ route('menu-products.index', ['category' => 'Power Tools']) }}" 
       class="btn btn-sm {{ request('category') == 'Power Tools' ? 'btn-primary' : 'btn-outline-primary' }}">Power Tools</a>
    <a href="{{ route('menu-products.index', ['category' => 'Air Tools']) }}" 
       class="btn btn-sm {{ request('category') == 'Air Tools' ? 'btn-primary' : 'btn-outline-primary' }}">Air Tools</a>
</div>

<!-- Filter Harga & Diskon -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('menu-products.index') }}" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="category" value="{{ request('category') }}">
            <div class="col-md-3">
                <label for="min_price" class="form-label">Harga Minimum</label>
                <input type="number" name="min_price" id="min_price" class="form-control" 
                       value="{{ request('min_price') }}" placeholder="Rp 0">
            </div>

            <div class="col-md-3">
                <label for="max_price" class="form-label">Harga Maksimum</label>
                <input type="number" name="max_price" id="max_price" class="form-control" 
                       value="{{ request('max_price') }}" placeholder="Rp 10.000.000">
            </div>

            <div class="col-md-3">
                <label for="discount" class="form-label">Penawaran</label>
                <select name="discount" id="discount" class="form-control">
                    <option value="">Semua Produk</option>
                    <option value="1" {{ request('discount') == '1' ? 'selected' : '' }}>Produk Diskon</option>
                    <option value="0" {{ request('discount') == '0' ? 'selected' : '' }}>Tanpa Diskon</option>
                </select>
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Daftar Menu Produk</h4>
                <a href="{{ route('menu-products.create') }}" class="btn btn-dark">Add Menu</a>
            </div>

            <div class="row g-4">
                @foreach($menus as $menu)
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm position-relative d-flex flex-column">

                            <!-- Badge Diskon -->
                            @if($menu->discount_percent && $menu->discount_percent > 0)
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2 p-2"
                                      style="font-size:1rem; font-weight:bold; border-radius:0.5rem; z-index:10;">
                                    -{{ $menu->discount_percent }}%
                                </span>
                            @endif

                            <!-- Gambar Produk -->
                            @if($menu->image)
                                <img src="{{ asset('storage/'.$menu->image) }}" 
                                     class="card-img-top" alt="{{ $menu->name }}" 
                                     style="height:200px; object-fit:contain;">
                            @else
                                <img src="https://via.placeholder.com/300x200?text=No+Image" 
                                     class="card-img-top" alt="No Image">
                            @endif

                            <div class="card-body d-flex flex-column mt-2">
                                <h6 class="card-title text-uppercase fw-bold">{{ $menu->name }}</h6>
                                <p class="text-warning fst-italic mb-2">{{ $menu->category }}</p>

                                @php
                                    $hargaAsli = $menu->price;
                                    $hargaDiskon = $menu->discount_percent ? $hargaAsli * (1 - $menu->discount_percent/100) : $hargaAsli;
                                @endphp

                                @if($menu->discount_percent && $menu->discount_percent > 0)
                                    <p class="text-muted text-decoration-line-through mb-1">Rp {{ number_format($hargaAsli,0,',','.') }}</p>
                                    <p class="fw-bold text-danger mb-1">Rp {{ number_format($hargaDiskon,0,',','.') }}</p>
                                @else
                                    <p class="fw-bold text-danger mb-1">Rp {{ number_format($hargaAsli,0,',','.') }}</p>
                                @endif

                                <small class="text-muted">Stok: {{ $menu->stock }}</small>
                                <div class="mt-auto"></div>

                                <!-- Tombol Beli -->
                                <div class="d-grid mt-2">
                                    <button type="button" class="btn btn-sm btn-warning" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#buyModal{{ $menu->id }}">
                                        <i class="bi bi-cart-plus me-1"></i> Beli
                                    </button>
                                </div>

                                <!-- Tombol Add to Cart -->
                                <button type="button" class="btn btn-sm btn-light w-100 mt-2 add-to-cart-btn"
                                    data-id="{{ $menu->id }}"
                                    data-name="{{ $menu->name }}"
                                    data-price="{{ $hargaDiskon }}"
                                    data-stock="{{ $menu->stock }}">
                                    <i class="bi bi-bag-plus me-1"></i> Add to Cart
                                </button>
                            </div>

                            <!-- Footer Card -->
                            <div class="card-footer d-flex justify-content-between">
                                <a href="{{ route('menu-products.show',$menu->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                                <a href="{{ route('menu-products.edit',$menu->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                                <form action="{{ route('menu-products.destroy', $menu->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Apakah yakin ingin menghapus produk ini?')">
                                        <i class="bi bi-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Beli -->
                    <div class="modal fade" id="buyModal{{ $menu->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('transactions.checkout') }}" method="GET">
                                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Beli Produk: {{ $menu->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Harga Satuan: 
                                            <span class="fw-bold text-danger">
                                                Rp {{ number_format($hargaDiskon,0,',','.') }}
                                            </span>
                                        </p>
                                        <div class="mb-3">
                                            <label for="quantity{{ $menu->id }}" class="form-label">Jumlah</label>
                                            <input type="number" name="quantity" id="quantity{{ $menu->id }}" 
                                                class="form-control" value="1" min="1" max="{{ $menu->stock }}">
                                            <small class="text-muted">Stok tersedia: {{ $menu->stock }}</small>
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
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $menus->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>

<!-- Modal Add to Cart -->
<div class="modal fade" id="addToCartModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="addToCartForm">
                @csrf
                <input type="hidden" name="id" id="modalProductId">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalProductName">Tambah ke Keranjang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modalQuantity" class="form-label">Jumlah</label>
                        <input type="number" name="quantity" id="modalQuantity" class="form-control" value="1" min="1">
                        <small class="text-muted">Stok tersedia: <span id="modalProductStock">0</span></small>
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

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    // Cek status login dari Blade
    var isLoggedIn = @json(auth()->check());

    // Buka modal Add to Cart → tidak peduli login atau tidak
    $('.add-to-cart-btn').click(function(){
        let id = $(this).data('id');
        let name = $(this).data('name');
        let stock = $(this).data('stock');

        $('#modalProductId').val(id);
        $('#modalProductName').text(name);
        $('#modalProductStock').text(stock);
        $('#modalQuantity').val(1);
        $('#modalQuantity').attr('max', stock);

        $('#addToCartModal').modal('show');
    });

    // Submit form modal Add to Cart
    $('#addToCartForm').submit(function(e){
        e.preventDefault();

        let id = $('#modalProductId').val();
        let quantity = parseInt($('#modalQuantity').val());

        if(isNaN(quantity) || quantity < 1){
            alert('Jumlah tidak valid!');
            return;
        }

        if(!isLoggedIn){
            // Kalau belum login → redirect ke login
            window.location.href = "{{ route('login') }}";
            return;
        }

        // Kalau sudah login → kirim Ajax ke cart.add
        $.ajax({
            url: "{{ route('cart.add') }}",
            type: "POST",
            data: {
                id: id,
                quantity: quantity,
                _token: "{{ csrf_token() }}"
            },
            success: function(response){
                $('#cart-count').text(response.count);
                $('#addToCartModal').modal('hide');

                let alertHtml = `<div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                    Produk berhasil ditambahkan ke keranjang!
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                 </div>`;
                $('.container.mt-4:first').before(alertHtml);
            },
            error: function(xhr){
                if(xhr.status === 401){
                    // Safety check, kalau server mengembalikan unauthorized
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                let alertHtml = `<div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                                    Gagal menambahkan produk ke keranjang!
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                 </div>`;
                $('.container.mt-4:first').before(alertHtml);
            }
        });
    });

});
</script>


@endpush
