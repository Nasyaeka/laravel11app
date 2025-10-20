@extends('category.layout')

@section('content')
<!-- Background kuning full layar -->
<div class="full-yellow-bg"></div>

<!-- Konten register -->
<div class="register-content d-flex align-items-center justify-content-center min-vh-100">
    <div class="register-box p-5 shadow-lg rounded-4 text-center">

        <h4 class="fw-bold mb-2 text-dark">Daftar Akun Baru</h4>
        <p class="text-muted mb-4 small">Isi data lengkapmu untuk membuat akun.</p>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="text-start">
            @csrf

            <!-- Nama -->
            <div class="form-floating mb-3">
                <input type="text" name="name" class="form-control" id="name" required value="{{ old('name') }}">
                <label for="name"><i class="bi bi-person-fill me-2 text-warning"></i>Nama Lengkap</label>
            </div>

            <!-- Tanggal Lahir -->
            <div class="form-floating mb-3">
                <input 
                    type="date" 
                    name="birthdate" 
                    class="form-control" 
                    id="birthdate" 
                    required 
                    value="{{ old('birthdate') }}"
                >
                <label for="birthdate"><i class="bi bi-calendar-heart-fill me-2 text-warning"></i>Tanggal Lahir</label>
            </div>

            <!-- Email -->
            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" id="email" required value="{{ old('email') }}">
                <label for="email"><i class="bi bi-envelope-fill me-2 text-warning"></i>Email</label>
            </div>

            <!-- Password -->
            <div class="form-floating mb-3 position-relative">
                <input type="password" name="password" class="form-control" id="password" required>
                <label for="password"><i class="bi bi-lock-fill me-2 text-warning"></i>Password</label>
                <i class="bi bi-eye-slash toggle-password" data-target="password" 
                   style="position:absolute; top:50%; right:15px; transform:translateY(-50%); cursor:pointer;"></i>
            </div>

            <!-- Konfirmasi Password -->
            <div class="form-floating mb-3 position-relative">
                <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" required>
                <label for="password_confirmation"><i class="bi bi-lock-fill me-2 text-warning"></i>Konfirmasi Password</label>
                <i class="bi bi-eye-slash toggle-password" data-target="password_confirmation" 
                   style="position:absolute; top:50%; right:15px; transform:translateY(-50%); cursor:pointer;"></i>
            </div>

            <!-- Nomor Handphone -->
            <div class="form-floating mb-4">
                <input type="text" name="phone" class="form-control" id="phone" required value="{{ old('phone') }}">
                <label for="phone"><i class="bi bi-telephone-fill me-2 text-warning"></i>Nomor Handphone</label>
            </div>

            <button type="submit" class="btn btn-warning w-100 fw-bold text-white py-2 btn-hover">
                <i class="bi bi-person-plus-fill me-1"></i> Daftar Sekarang
            </button>
        </form>

        <p class="mt-4 mb-0 text-muted small">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-warning fw-semibold text-decoration-none">Login di sini</a>
        </p>
    </div>
</div>

<!-- STYLE -->
<style>
    /* 🔶 Background kuning full layar di belakang semua elemen */
    .full-yellow-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: #fff3cd; /* kuning lembut */
        z-index: -1; /* biar di belakang navbar & footer */
    }

    .register-content {
        position: relative;
        z-index: 1; /* pastikan form di atas background */
    }

    .register-box {
        width: 100%;
        max-width: 420px;
        background: #ffffff;
        border-radius: 25px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        transition: all 0.4s ease;
    }

    .register-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }

    .form-control {
        border-radius: 12px;
        border: 1px solid #ddd;
        background-color: #fafafa;
        transition: all 0.25s ease;
    }

    .form-control:focus {
        border-color: #f5a623;
        box-shadow: 0 0 0 0.15rem rgba(245,166,35,0.25);
        background-color: #fff;
    }

    .btn-hover {
        background-color: #ffc107;
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .btn-hover:hover {
        background-color: #ffb300 !important;
        transform: scale(1.03);
        box-shadow: 0 5px 10px rgba(255,179,0,0.4);
    }

    label i {
        color: #ffb300;
    }

    input[type="date"] {
        color: #000;
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<script>
document.querySelectorAll('.toggle-password').forEach(function(icon){
    icon.addEventListener('click', function(){
        const target = document.getElementById(this.dataset.target);
        if(target.type === 'password'){
            target.type = 'text';
            this.classList.remove('bi-eye-slash');
            this.classList.add('bi-eye');
        } else {
            target.type = 'password';
            this.classList.remove('bi-eye');
            this.classList.add('bi-eye-slash');
        }
    });
});
</script>
@endsection
