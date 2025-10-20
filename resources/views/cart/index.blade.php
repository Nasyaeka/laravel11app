@extends('category.layout')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Keranjang Belanja</h3>

     <!-- Pesan Flash -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('cart') && count(session('cart')) > 0)
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-warning">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalAll = 0; @endphp
                    @foreach(session('cart') as $id => $item)
                        @php $totalItem = $item['price'] * $item['quantity']; @endphp
                        @php $totalAll += $totalItem; @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item['name'] }}</td>
                            <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
                            <td style="width:120px;">
                                <input type="number" min="1" value="{{ $item['quantity'] }}" 
                                    class="form-control form-control-sm text-center update-qty" 
                                    data-id="{{ $id }}">
                            </td>
                            <td>Rp {{ number_format($totalItem,0,',','.') }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus produk dari keranjang?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    <tr class="table-light fw-bold">
                        <td colspan="4" class="text-end">Total Belanja:</td>
                        <td colspan="2">Rp {{ number_format($totalAll,0,',','.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ url('/') }}" class="btn btn-secondary">Lanjut Belanja</a>

            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-bag-check me-1"></i> Checkout
                </button>
            </form>
        </div>
    @else
        <div class="alert alert-info">
            Keranjang belanja kosong. <a href="{{ url('/') }}">Belanja sekarang!</a>
        </div>
    @endif
</div>

@push('scripts')
<script>
$(document).ready(function(){
    // simpan nilai awal setiap input
    $('.update-qty').each(function(){
        $(this).data('old', $(this).val());
    });

    $('.update-qty').on('change', function(){
        let input = $(this);
        let id = input.data('id');
        let qty = parseInt(input.val()) || 1;

        $.ajax({
            url: '/cart/update/' + id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                quantity: qty
            },
            success: function(response){
                if(response.success){
                    // update berhasil -> reload untuk update subtotal/total
                    location.reload();
                } else {
                    // tampilkan pesan error (bisa diganti dengan alert area UI jika mau)
                    alert(response.message || 'Gagal memperbarui jumlah!');
                    // kembalikan nilai lama
                    input.val(input.data('old'));
                }
            },
            error: function(xhr){
                let msg = 'Terjadi kesalahan pada server!';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                alert(msg);
                input.val(input.data('old'));
            }
        });
    });
});
</script>
@endpush

@endsection
