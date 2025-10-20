@extends('category.layout')

@section('content')
<!-- Background Full -->
<div class="login-background"></div>

<!-- Konten Login Card -->
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow border-0 p-4"
         style="width: 440px; border-radius: 14px; backdrop-filter: blur(10px); background: rgba(255,255,255,0.85); z-index: 2;">
        
        <!-- Judul -->
        <div class="text-center mb-4">
            <h1 class="fw-bold text-uppercase login-title">
                <span>Peralatan Perkakas</span><br>
                <span>Terbaik</span><br>
                <span>Tersedia di Sini</span>
            </h1>
            <h3 class="mt-3 fw-semibold text-warning">INGCO TOOLS CENTER</h3>
        </div>

        <h5 class="fw-bold text-start mb-3">Login Disini</h5>

        @if($errors->any())
            <div class="alert alert-danger py-2 text-start">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <!-- Email -->
            <div class="mb-3 text-start">
                <label for="email" class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-warning text-white"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Masukkan Email" required value="{{ old('email') }}">
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3 text-start">
                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="input-group position-relative">
                    <!-- Icon kunci kiri -->
                    <span class="input-group-text bg-warning text-white">
                        <i class="bi bi-lock-fill"></i>
                    </span>

                    <!-- Input password -->
                    <input type="password" name="password" id="password" class="form-control pe-5" placeholder="Masukkan Password" required>

                    <!-- Icon mata kanan -->
                    <span class="position-absolute top-50 end-0 translate-middle-y pe-3" style="z-index: 10;">
                        <i class="bi bi-eye-slash toggle-password" style="cursor: pointer; color: #6c757d;"></i>
                    </span>
                </div>
            </div>

            <!-- Tombol Login -->
            <button type="submit" class="btn w-100 text-white fw-bold btn-login mt-3">
                <i class=></i> Login
            </button>
        </form>

        <!-- Daftar -->
        <div class="text-center mt-3">
            <p class="text-muted small mb-0">
                Tidak punya akun? 
                <a href="{{ route('register') }}" class="text-warning text-decoration-none fw-semibold">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>

<!-- STYLE -->
<style>
    html, body {
        height: 100%;
        margin: 0;
        font-family: 'Nunito', sans-serif;
    }

    /* Background fullscreen */
    .login-background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-image: url('{{ asset("images/background.jfif") }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        z-index: -1;
    }

    .login-background::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.4);
        z-index: -1;
    }

    /* Judul login */
    .login-title span {
        background-color: #ffc107;       
        color: #000;                     
        padding: 2px 6px;                
        display: inline-block;           
        margin: 3px 0;                   
        font-size: 2rem;                 
        font-weight: 700;                
        letter-spacing: 1px;             
    }

    /* Card */
    .card {
        border-radius: 14px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    /* Tombol login */
    .btn-login {
        background-color: #f7a400;
        border-radius: 8px;
        transition: all 0.3s ease;
        padding: 10px 0;
        font-size: 1rem;
    }

    .btn-login:hover {
        background-color: #ffb200 !important;
        transform: scale(1.03);
        box-shadow: 0 5px 12px rgba(247,164,0,0.4);
    }

    .input-group-text {
        border: none;
        font-size: 1.1rem;
    }

    .form-control:focus {
        border-color: #ffc107;
        box-shadow: 0 0 5px rgba(255,193,7,0.4);
    }
</style>

<!-- SCRIPT SHOW/HIDE PASSWORD -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const togglePassword = document.querySelector('.toggle-password');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
        if(password.type === 'password'){
            password.type = 'text';
            togglePassword.classList.replace('bi-eye-slash', 'bi-eye');
        } else {
            password.type = 'password';
            togglePassword.classList.replace('bi-eye', 'bi-eye-slash');
        }
    });
});
</script>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
