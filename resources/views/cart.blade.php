@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<h2 class="fw-bold mb-4"><i class="fas fa-shopping-cart text-warning me-2"></i> Keranjang Saya</h2>

@if(session('cart') && count(session('cart')) > 0)
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="p-3">Produk</th>
                            <th class="p-3">Harga</th>
                            <th class="p-3 text-center">Jumlah</th>
                            <th class="p-3 text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach(session('cart') as $id => $details)
                        @php $total += $details['price'] * $details['quantity']; @endphp
                        <tr>
                            <td class="p-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset($product->image) }}" width="60" height="60" class="rounded-3 object-fit-cover">
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $details['name'] }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                            <td class="p-3 text-center">
                                <span class="badge bg-light text-dark border px-3 py-2">{{ $details['quantity'] }}</span>
                            </td>
                            <td class="p-3 text-end fw-bold">
                                Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Total Item</span>
                <span class="fw-bold">{{ count(session('cart')) }} item</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-4">
                <span class="h5 fw-bold">Total Bayar</span>
                <span class="h5 fw-bold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <a href="{{ route('checkout.page') }}" class="btn btn-primary-custom w-100 py-3 rounded-pill fw-bold shadow-sm">
                LANJUT KE PEMBAYARAN <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</div>
@else
<div class="text-center py-5">
    <div class="mb-4">
        <i class="fas fa-shopping-basket fa-4x text-muted opacity-25"></i>
    </div>
    <h4 class="text-muted">Keranjang masih kosong</h4>
    <a href="{{ route('menu') }}" class="btn btn-primary-custom rounded-pill mt-3 px-4">Mulai Pesan</a>
</div>
@endif
@endsection