@extends('category.layout')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Tambah Menu Produk
                            <a href="{{ url('menu-products') }}" class="btn btn-danger float-end">Back</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('menu-products.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf 

                            <div class="mb-3">
                                <label>Nama Menu</label>
                                <input type="text" name="name" class="form-control" required />
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label>Deskripsi</label>
                                <textarea name="description" rows="3" class="form-control"></textarea>
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label>Harga</label>
                                <input type="number" name="price" class="form-control" required />
                                @error('price') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-3">
                                <label>Diskon (%)</label>
                                <input type="number" name="discount_percent" class="form-control" value="{{ old('discount_percent') }}" placeholder="Masukkan persen diskon (0-100)">
                                @error('discount_percent') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label>Stok</label>
                                <input type="number" name="stock" class="form-control" required />
                                @error('stock') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-3">
                                <label>Kategori</label>
                                <select name="category" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Power Tools">Power Tools</option>
                                    <option value="Hand Tools">Hand Tools</option>
                                    <option value="Air Tools">Air Tools</option>
                                </select>
                                @error('category') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label>Gambar</label>
                                <input type="file" name="image" class="form-control" />
                                @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <button type="submit" class="btn btn-success">Simpan</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
