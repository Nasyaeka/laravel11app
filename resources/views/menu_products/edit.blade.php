@extends('category.layout')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Menu Produk
                        <a href="{{ request('from') ? url(request('from')) : route('menu-products.index') }}" 
                        class="btn btn-danger float-end">
                        ← Back
                        </a>

                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('menu-products.update', $menu_product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="from" value="{{ request('from') }}">

                        <div class="mb-3">
                            <label>Nama Menu</label>
                            <input type="text" name="name" class="form-control" 
                                value="{{ old('name', $menu_product->name) }}" required />
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description', $menu_product->description) }}</textarea>
                            @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label>Harga</label>
                            <input type="number" name="price" class="form-control" 
                                value="{{ old('price', $menu_product->price) }}" required />
                            @error('price') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Diskon pakai persentase -->
                        <div class="mb-3">
                            <label>Diskon (%)</label>
                            <input type="number" name="discount_percent" class="form-control" 
                                value="{{ old('discount_percent', $menu_product->discount_percent) }}" 
                                placeholder="Masukkan persen diskon (0-100)" min="0" max="100">
                            @error('discount_percent') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label>Stok</label>
                            <input type="number" name="stock" class="form-control" 
                                value="{{ old('stock', $menu_product->stock) }}" required />
                            @error('stock') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Dropdown Kategori -->
                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="category" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Power Tools" {{ old('category', $menu_product->category) == 'Power Tools' ? 'selected' : '' }}>Power Tools</option>
                                <option value="Hand Tools" {{ old('category', $menu_product->category) == 'Hand Tools' ? 'selected' : '' }}>Hand Tools</option>
                                <option value="Air Tools" {{ old('category', $menu_product->category) == 'Air Tools' ? 'selected' : '' }}>Air Tools</option>
                            </select>
                            @error('category') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>                       

                        <div class="mb-3">
                            <label>Gambar</label>
                            <input type="file" name="image" class="form-control" />
                            @if($menu_product->image)
                                <img src="{{ asset('storage/'.$menu_product->image) }}" class="img-thumbnail mt-2" width="150" />
                            @endif
                            @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-success">Update</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
