@extends('category.layout')

@section('content')
<div class="text-center py-5">
    <h1 class="mb-3 fw-bold text-dark animate__animated animate__fadeInDown">
        Temukan Produk Terbaik di 
        <span class="text-warning">INGCO TOOLS CENTER</span>
    </h1>
    <p class="lead text-muted mb-4 animate__animated animate__fadeInUp animate__delay-1s">
        Platform belanja perkakas berkualitas tinggi dari <b>INGCO</b>. 
        Mudah, cepat, dan terpercaya untuk kebutuhan proyek Anda!
    </p>
    <a 
        href="{{ route('menu-products.index') }}" 
        class="btn btn-warning btn-lg px-5 py-3 rounded-pill shadow-lg d-inline-flex align-items-center justify-content-center gap-2"
        style="
            font-weight: 600; 
            letter-spacing: 0.5px; 
            background: linear-gradient(90deg, #FFC107, #FFD54F); 
            border: none; 
            transition: all 0.3s ease;
        "
    >
        🛒 Belanja Sekarang
    </a>
</div>

{{-- Produk Terlaris --}}
<div class="container mt-5">
    <h2 class="text-start mb-4">🔥 Produk Terlaris</h2>
    <div id="produk-terlaris" class="owl-carousel owl-theme">
        @foreach($bestProducts as $product)
            @php
                $hargaDiskon = $product->discount_percent
                    ? $product->price * (1 - $product->discount_percent / 100)
                    : $product->price;
            @endphp
            <div class="item">
                @include('partials.product-card', ['product' => $product, 'hargaDiskon' => $hargaDiskon])
            </div>
        @endforeach
    </div>
</div>

{{-- Produk Terbaru --}}
<div class="container mt-5">
    <h2 class="text-start mb-4">🆕 Produk Terbaru</h2>
    <div id="produk-terbaru" class="owl-carousel owl-theme">
        @foreach($newProducts as $product)
            @php
                $hargaDiskon = $product->discount_percent
                    ? $product->price * (1 - $product->discount_percent / 100)
                    : $product->price;
            @endphp
            <div class="item">
                @include('partials.product-card', ['product' => $product, 'hargaDiskon' => $hargaDiskon])
            </div>
        @endforeach
    </div>
</div>

{{-- Produk Diskon --}}
<div class="container mt-5 mb-5">
    <h2 class="text-start mb-4">💸 Produk Diskon</h2>
    <div id="produk-diskon" class="owl-carousel owl-theme">
        @foreach($discountProducts as $product)
            @php
                $hargaDiskon = $product->price * (1 - $product->discount_percent / 100);
            @endphp
            <div class="item">
                @include('partials.product-card', ['product' => $product, 'hargaDiskon' => $hargaDiskon])
            </div>
        @endforeach
    </div>
</div>

{{-- Modal Beli untuk semua produk --}}
@foreach(array_merge($bestProducts->toArray(), $newProducts->toArray(), $discountProducts->toArray()) as $product)
    @php
        $hargaDiskon = isset($product['discount_percent']) && $product['discount_percent'] > 0
            ? $product['price'] * (1 - $product['discount_percent'] / 100)
            : $product['price'];
    @endphp

    <div class="modal fade" id="buyModal{{ $product['id'] }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('transactions.checkout') }}" method="GET">
                    <input type="hidden" name="menu_id" value="{{ $product['id'] }}">
                    <div class="modal-header">
                        <h5 class="modal-title">Beli {{ $product['name'] }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Harga Satuan: <span class="fw-bold text-danger">Rp {{ number_format($hargaDiskon,0,',','.') }}</span></p>
                        <div class="mb-3">
                            <label for="quantity{{ $product['id'] }}" class="form-label">Jumlah</label>
                            <input type="number" name="quantity" id="quantity{{ $product['id'] }}" class="form-control" value="1" min="1" max="{{ $product['stock'] ?? 10 }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success w-100">Beli Sekarang</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection


@push('styles')
<style>
/* ===== PRODUK CARD KECIL, RAPAT, GAMBAR FULL ===== */

/* Item rapat */
.owl-carousel .owl-item {
  display: flex !important;
  justify-content: center;
  align-items: stretch;
  padding: 0 4px; /* jarak antar card kecil */
  box-sizing: border-box;
}

/* Bungkus item */
.owl-carousel .item {
  display: flex !important;
  align-items: stretch !important;
  width: 100%;
  box-sizing: border-box;
}

/* Card produk */
.product-card,
.owl-carousel .item .card {
  display: flex;
  flex-direction: column;
  width: 100%;
  min-height: 200px; /* lebih kecil dari sebelumnya */
  border-radius: 10px;
  overflow: hidden;
  border: 1px solid #eee;
  box-shadow: 0 2px 5px rgba(0,0,0,0.05);
  background: #fff;
}

/* ==== Kontainer gambar ==== */
.card-img-container {
  width: 100%;
  aspect-ratio: 1 / 1; /* bentuk persegi agar proporsional */
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fff;
  overflow: hidden;
  padding: 0;
}

/* ==== Gambar utuh tanpa zoom ==== */
.card-img-container img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  object-position: center;
}

/* ==== Body ==== */
.card-body {
  flex: 1 1 auto;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
  padding: 0.5rem;
}

/* Judul produk */
.card-title {
  font-size: 0.8rem;
  min-height: 32px;
  text-align: center;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  line-height: 1.2;
}

/* Harga */
.card-body p {
  font-size: 0.8rem;
  margin-bottom: 0.25rem;
  text-align: center;
}

/* Tombol tetap di bawah */
.product-card .mt-auto {
  margin-top: auto !important;
}

/* Carousel container */
.owl-carousel {
  display: block !important;
  width: 100%;
  overflow: hidden;
  position: relative;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function(){
  function equalizeCarouselCards(){
    $('.owl-carousel').each(function(){
      var max = 0;
      // reset dulu
      $(this).find('.item .card').css('min-height', '0');
      $(this).find('.item .card').each(function(){
        var h = $(this).outerHeight();
        if(h > max) max = h;
      });
      if(max > 0){
        $(this).find('.item .card').css('min-height', max + 'px');
      }
    });
  }

  // panggil setelah owl selesai inisialisasi
  equalizeCarouselCards();

  // panggil saat window resize dan saat owl ubah slide / di-refresh
  $(window).on('resize', function(){
    equalizeCarouselCards();
  });
  $('.owl-carousel').on('refreshed.owl.carousel changed.owl.carousel initialized.owl.carousel', function(){
    equalizeCarouselCards();
  });
  $('.owl-carousel').owlCarousel({
  loop: false,
  margin: 15,
  dots: true,
  nav: false,
  responsive:{
    0:{ items:1 },
    576:{ items:2 },
    768:{ items:3 },
    992:{ items:4 }
  }
});

});
</script>
@endpush
