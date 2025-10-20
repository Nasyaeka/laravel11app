<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>INGCO TOOLS CENTER</title>

    <!-- Fonts & CSS -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        a.btn {
            transition: all 0.3s ease;
        }
        a.btn:hover {
            transform: scale(1.07);
            box-shadow: 0 8px 20px rgba(255,193,7,0.4);
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-warning shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">INGCO TOOLS CENTER</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">

                
                <!-- Menu lainnya -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('category-ingco') ? 'active' : '' }}" href="{{ url('category-ingco') }}">Category</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('menu-products*') ? 'active' : '' }}" href="{{ url('menu-products') }}">Menu Product</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('transactions.history') ? 'active' : '' }}" href="{{ route('transactions.history') }}">Riwayat Transaksi</a>
                </li>

                

                <!-- Icon Keranjang -->
                <li class="nav-item position-relative">
                    <a class="nav-link" href="{{ route('cart.index') }}">
                        <i class="bi bi-cart3" style="font-size: 1.3rem;"></i>
                        @php $cart_count = collect(session('cart', []))->sum('quantity'); @endphp
                        <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $cart_count }}
                        </span>
                    </a>
                </li>

                <!-- Jika belum login -->
                @guest
                    <li class="nav-item me-2">
                        <a href="{{ route('login') }}" class="nav-link">
                            <i class="bi bi-person"></i> Login / Register
                        </a>
                    </li>
                @endguest


                @auth
                <li class="nav-item me-0.9">
                    <a href="{{ route('profile.show') }}" class="nav-link position-relative">
                        @if(auth()->user()->profile_photo)
                            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" 
                                alt="Profile" 
                                class="rounded-circle border" 
                                style="width:28px; height:28px; object-fit:cover;">
                        @else
                            <i class="bi bi-person-circle" style="font-size: 1.3rem; color: inherit;"></i>
                        @endif
                    </a>
                </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>


    <!-- Main Content -->
    <div class="container-fluid mt-4 px-4">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-3 mt-5 border-top">
        <p class="mb-0">&copy; {{ date('Y') }} INGCO TOOLS CENTER - Laravel CRUD</p>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Add to Cart AJAX -->
    <script>
        $(document).ready(function(){
            $(document).on('submit', '.add-to-cart', function(e){
                e.preventDefault();
                let form = $(this);
                let id = form.data('id');
                let token = form.find('input[name="_token"]').val();

                $.ajax({
                    url: "{{ route('cart.add') }}",
                    type: "POST",
                    data: { id: id, _token: token },
                    success: function(response){
                        $('#cart-count').text(response.count);
                        if($('#cart-alert').length == 0){
                            $('body').prepend('<div id="cart-alert" class="alert alert-success position-fixed top-0 start-50 translate-middle-x mt-3 z-index-1050" role="alert" style="display:none;">Produk berhasil ditambahkan ke keranjang!</div>');
                        }
                        $('#cart-alert').fadeIn().delay(1500).fadeOut();
                    },
                    error: function(xhr){
                        alert('Gagal menambahkan ke keranjang!');
                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>