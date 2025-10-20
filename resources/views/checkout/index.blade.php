@extends('category.layout')

@section('content')
<div class="container mt-4">
    <h2>Checkout</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf

        <!-- Produk yang dibeli -->
        <h5 class="mt-3">Produk yang dibeli</h5>
        <table class="table table-bordered">
            <thead class="table-warning">
                <tr>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $menu->name ?? ($items[0]['name'] ?? '') }}</td>
                    <td>Rp {{ number_format($harga ?? ($items[0]['price'] ?? 0),0,',','.') }}</td>
                    <td>{{ $quantity ?? ($items[0]['quantity'] ?? 1) }}</td>
                    <td>Rp {{ number_format(($harga ?? ($items[0]['price'] ?? 0)) * ($quantity ?? ($items[0]['quantity'] ?? 1)),0,',','.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Hidden fields -->
        @if(isset($menu))
            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
            <input type="hidden" name="quantity" value="{{ $quantity }}">
            <input type="hidden" name="total_amount" value="{{ $harga * $quantity }}">
        @else
            <input type="hidden" name="items" value='@json($items)'>
            <input type="hidden" name="total_amount" value="{{ $total_amount }}">
        @endif

        <!-- Alamat Pengiriman -->
        <h5 class="mt-4">Alamat Pengiriman</h5>
        <div class="mb-3">
            <label for="address">Alamat Lengkap</label>
            <textarea name="address" id="address" class="form-control" placeholder="Alamat lengkap" required>{{ old('address', auth()->user()->address ?? '') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="city">Kota</label>
            <input type="text" name="city" id="city" class="form-control" placeholder="Kota" required value="{{ old('city', auth()->user()->city ?? '') }}">
        </div>
        <div class="mb-3">
            <label for="postal_code">Kode Pos</label>
            <input type="text" name="postal_code" id="postal_code" class="form-control" placeholder="Kode Pos" required value="{{ old('postal_code', auth()->user()->postal_code ?? '') }}">
        </div>

        <!-- Kurir -->
        <h5>Pilih Kurir</h5>
        <select name="courier" class="form-control mb-3" required>
            <option value="">-- Pilih Kurir --</option>
            <option value="JNE" {{ old('courier') == 'JNE' ? 'selected' : '' }}>JNE</option>
            <option value="J&T" {{ old('courier') == 'J&T' ? 'selected' : '' }}>J&T</option>
            <option value="POS" {{ old('courier') == 'POS' ? 'selected' : '' }}>POS Indonesia</option>
        </select>

        <!-- Metode Pembayaran -->
        <h5>Metode Pembayaran</h5>
        <select name="payment_method" class="form-control mb-3" required>
            <option value="">-- Pilih Metode --</option>
            <option value="Bank BCA" {{ old('payment_method') == 'Bank BCA' ? 'selected' : '' }}>Bank BCA</option>
            <option value="Bank Mandiri" {{ old('payment_method') == 'Bank Mandiri' ? 'selected' : '' }}>Bank Mandiri</option>
            <option value="COD" {{ old('payment_method') == 'COD' ? 'selected' : '' }}>COD</option>
        </select>

        <button type="submit" class="btn btn-success w-100">Konfirmasi & Bayar</button>
    </form>
</div>
@endsection
