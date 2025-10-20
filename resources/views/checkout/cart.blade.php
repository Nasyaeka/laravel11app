@extends('category.layout')

@section('content')
<div class="container mt-4">
    <h2>Checkout</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @php
        // Gunakan items jika datang dari Beli Sekarang, atau cart jika dari keranjang
        $products = $items ?? $cart ?? [];
    @endphp

    @if(!empty($products))
        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <!-- Daftar Produk -->
            <h5>Daftar Produk</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total_amount = 0; @endphp
                    @foreach($products as $item)
                        @php
                            // Aman: pakai null coalescing
                            $id = is_array($item) ? ($item['id'] ?? null) : ($item->id ?? null);
                            $name = is_array($item) ? ($item['name'] ?? '-') : ($item->name ?? '-');
                            $price = is_array($item) ? ($item['price'] ?? 0) : ($item->price ?? 0);
                            $quantity = is_array($item) ? ($item['quantity'] ?? 1) : ($item->quantity ?? 1);
                            $subtotal = $price * $quantity;
                            $total_amount += $subtotal;
                        @endphp

                        <tr>
                            <td>{{ $name }}</td>
                            <td>Rp {{ number_format($price, 0, ',', '.') }}</td>
                            <td>
                                @if($id)
                                    <input type="number" 
                                           name="items[{{ $id }}][quantity]" 
                                           value="{{ $quantity }}" min="1" 
                                           class="form-control" style="width:80px;">
                                @else
                                    <span class="text-danger">ID tidak tersedia</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>

                            @if($id)
                                <!-- Hidden input -->
                                <input type="hidden" name="items[{{ $id }}][id]" value="{{ $id }}">
                                <input type="hidden" name="items[{{ $id }}][price]" value="{{ $price }}">
                            @endif
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total Belanja:</strong></td>
                        <td><strong>Rp {{ number_format($total_amount, 0, ',', '.') }}</strong></td>
                    </tr>
                </tbody>
            </table>
            <!-- Alamat Pengiriman -->
            <h5>Alamat Pengiriman</h5>
            <textarea name="address" class="form-control mb-3" placeholder="Alamat lengkap" required>{{ old('address', auth()->user()->address ?? '') }}</textarea>

            <!-- Pilih Kurir -->
            <h5>Pilih Kurir</h5>
            <select name="courier" class="form-control mb-3" required>
                <option value="JNE">JNE</option>
                <option value="J&T">J&T</option>
                <option value="POS">POS Indonesia</option>
            </select>

            <!-- Metode Pembayaran -->
            <h5>Metode Pembayaran</h5>
            <select name="payment_method" class="form-control mb-3" required>
                <option value="Bank BCA">Bank BCA</option>
                <option value="Bank Mandiri">Bank Mandiri</option>
                <option value="COD">COD</option>
            </select>

            <input type="hidden" name="total_amount" value="{{ $total_amount }}">

            <div class="mt-3">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-bag-check me-1"></i> Konfirmasi & Bayar
                </button>
                <a href="{{ route('cart.index') }}" class="btn btn-secondary">Kembali ke Keranjang</a>
            </div>
        </form>
    @else
        <div class="alert alert-info">
            Keranjang kosong. <a href="{{ url('/') }}">Belanja sekarang!</a>
        </div>
    @endif
</div>
@endsection
