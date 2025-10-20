@extends('category.layout')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-warning">Category Product Ingco</h1>

    <div class="row">
        <!-- Power Tools -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                
                <div class="card-body text-center">
                    <h5 class="card-title text-danger">Power Tools</h5>
                    <p class="card-text">Bor, Sander, Gerinda, Palu Bor,<br> dll. </p>
                    <a href="{{ url('/category-ingco/power-tools') }}" class="btn btn-danger text-white">Lihat Produk</a>
                </div>
            </div>
        </div>

        <!-- Hand Tools -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                
                <div class="card-body text-center">
                    <h5 class="card-title text-success">Hand Tools</h5>
                    <p class="card-text">Kunci pas, obeng, palu tangan, <br> dll. </p>
                    <a href="{{ url('/category-ingco/hand-tools') }}" class="btn btn-success text-white">Lihat Produk</a>
                </div>
            </div>
        </div>

        <!-- Air Tools -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">Air Tools</h5>
                    <p class="card-text">Peralatan pneumatic untuk bengkel & industri.</p>
                    <a href="{{ url('/category-ingco/air-tools') }}" class="btn btn-primary text-white">Lihat Produk</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
