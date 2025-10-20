@extends('category.layout') <!-- atau layout yang kamu pakai -->

@section('content')
<div class="container mt-5">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <h2 class="mb-4">Detail Transaksi</h2>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Invoice:</strong> {{ $transaction->invoice }}</p>
            <p><strong>Status Pembayaran:</strong> {{ $transaction->payment_status }}</p>
            <p><strong>Status Pengiriman:</strong> {{ $transaction->shipping_status }}</p>
            <p><strong>Alamat Pengiriman:</strong> {{ $transaction->address }}</p>
            <p><strong>Metode Pembayaran:</strong> {{ $transaction->payment_method }}</p>
            <p><strong>Kurir:</strong> {{ $transaction->courier }}</p>
            <p><strong>Status Pengiriman:</strong> {{ $transaction->shipping_status ?? '-' }}</p>
        </div>
    </div>

    <h4>Daftar Item</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->items as $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3" class="text-end"><strong>Ongkir:</strong></td>
                <td>Rp {{ number_format($transaction->shipping_cost,0,',','.') }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                <td>Rp {{ number_format($transaction->total_amount,0,',','.') }}</td>
            </tr>
        </tbody>
    </table>

    @if($transaction->payment_status !== 'Lunas')
        <form action="{{ route('transactions.confirm', $transaction->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success">Konfirmasi Pembayaran</button>
        </form>
    @else
        <div class="alert alert-success mt-3">
            Pembayaran sudah diterima.
        </div>
    @endif

    <a href="{{ route('transactions.history') }}" class="btn btn-secondary mt-3">Kembali ke Riwayat</a>

</div>
@endsection
