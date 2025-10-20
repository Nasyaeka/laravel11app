@extends('category.layout')

@section('content')
<div class="container mt-4">
    <h2>Riwayat Transaksi</h2>

    @if($transactions->count())
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Total</th>
                    <th>Kurir</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $t)
                    <tr>
                        <td>{{ $t->invoice }}</td>
                        <td>Rp {{ number_format($t->total_amount,0,',','.') }}</td>
                        <td>{{ $t->courier }}</td>
                        <td>{{ $t->payment_method }}</td>
                        <td>{{ $t->payment_status }}</td>
                        <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('transactions.show', $t->id) }}" class="btn btn-sm btn-info">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- 🔽 Pagination Bootstrap 5 --}}
        <div class="d-flex justify-content-center">
            {{ $transactions->links('pagination::bootstrap-5') }}
        </div>
    @else
        <p>Belum ada transaksi.</p>
    @endif
</div>
@endsection
