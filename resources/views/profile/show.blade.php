@extends('category.layout')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar dengan Foto Profil dan Nama Profile -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm text-start p-3">
                <div class="d-flex flex-column align-items-center mb-3">
                    <!-- Foto Profil atau Initial -->
                    <div class="position-relative mb-2">
                        @if($user->profile_photo)
                            <img src="{{ asset('storage/'.$user->profile_photo) }}" 
                                 class="rounded-circle" 
                                 style="width:60px;height:60px;object-fit:cover; border:2px solid #ffc107;">
                        @else
                            <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width:60px;height:60px;font-weight:bold;color:white; border:2px solid #ffc107;">
                                {{ strtoupper(substr($user->name,0,2)) }}
                            </div>
                        @endif

                        <!-- Tombol ubah foto (route khusus updatePhoto) -->
                        <form action="{{ route('profile.updatePhoto') }}" method="POST" enctype="multipart/form-data" 
                              class="position-absolute bottom-0 end-0">
                            @csrf
                            <label for="profile_photo" class="btn btn-sm btn-light p-1" 
                                   style="font-size:10px; cursor:pointer; border-radius:50%; color:#000;">
                                ✎
                            </label>
                            <input type="file" name="profile_photo" id="profile_photo" class="d-none">
                            <button type="submit" class="d-none" id="submitProfilePhoto"></button>
                        </form>

                        <script>
                        document.getElementById('profile_photo').addEventListener('change', function(){
                            document.getElementById('submitProfilePhoto').click();
                        });
                        </script>
                    </div>
                    
                    <!-- Nama user di bawah Profile -->
                    <div class="fw-bold text-warning" style="font-size:14px;">{{ $user->name }}</div>
                    <div class="fw-bold fs-5 text-dark">Profile</div>
                </div>

                <!-- Menu Sidebar -->
                <ul class="list-group list-group-flush text-start">
                    <li class="list-group-item">
                        <a href="#akunSaya" class="text-decoration-none text-dark fw-semibold d-block tab-link active" 
                           data-bs-toggle="tab">Akun Saya</a>
                    </li>
                    <li class="list-group-item">
                        <a href="#alamatSaya" class="text-decoration-none text-dark fw-semibold d-block tab-link" 
                           data-bs-toggle="tab">Alamat Saya</a>
                    </li>
                    <li class="list-group-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Konten -->
        <div class="col-md-9">
            <div class="tab-content">
                <!-- Akun Saya -->
                <div class="tab-pane fade show active" id="akunSaya">
                    <div class="card shadow-sm p-4">
                        <h4 class="mb-4">Identitas Member</h4>
                        <form action="{{ route('profile.updateIdentity') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="gender" class="form-control">
                                    <option value="">-- Pilih --</option>
                                    <option value="Pria" {{ $user->gender=='Pria'?'selected':'' }}>Pria</option>
                                    <option value="Wanita" {{ $user->gender=='Wanita'?'selected':'' }}>Wanita</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="{{ $user->email }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor HP</label>
                                <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="birthdate" class="form-control" 
                                       value="{{ $user->birthdate ? $user->birthdate->format('Y-m-d') : '' }}">
                            </div>
                            <button type="submit" class="btn btn-warning text-white">Simpan</button>
                        </form>
                    </div>
                </div>

                <!-- Alamat Saya -->
                <div class="tab-pane fade" id="alamatSaya">
                    <div class="card shadow-sm p-4">
                        <h4 class="mb-4">Alamat Saya</h4>
                        <form action="{{ route('profile.updateAddress') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="address" class="form-control" rows="3">{{ $user->address }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kota</label>
                                <input type="text" name="city" class="form-control" value="{{ $user->city }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="postal_code" class="form-control" value="{{ $user->postal_code }}">
                            </div>
                            <button type="submit" class="btn btn-warning text-white">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.tab-link {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 12px;
    border-radius: 5px;
    color: #000;
    transition: all 0.3s;
}
.tab-link.active {
    color: #ffc107;
    font-weight: 600;
}
.tab-link.active::after {
    content: '•';
    color: #ffc107;
    font-size: 20px;
    margin-left: auto;
}
</style>

<script>
var triggerTabList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tab"]'))
triggerTabList.forEach(function (triggerEl) {
    triggerEl.addEventListener('click', function () {
        var tab = new bootstrap.Tab(triggerEl)
        tab.show()
    });
});
</script>
@endsection
