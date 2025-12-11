@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<h2 class="fw-bold mb-4">Riwayat Pesanan</h2>

@if(session('success'))
<div class="alert alert-success rounded-3 mb-4">
    {{ session('success') }}
</div>
@endif

<div class="row">
    @forelse($orders as $order)
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">ID Pesanan: #{{ $order->id }}</span>
                    <br>
                    <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                </div>
                <div>
                    @if($order->status == 'pending')
                    <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                    @elseif($order->status == 'paid')
                    <span class="badge bg-info">Dibayar</span>
                    @elseif($order->status == 'completed')
                    <span class="badge bg-success">Selesai</span>
                    @else
                    <span class="badge bg-danger">Dibatalkan</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush mb-3">
                    @foreach($order->items as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div class="d-flex align-items-center">
                            @if($item->product)
                            <img src="{{ asset('storage/' . $item->product->image) }}" width="50" class="rounded me-3">
                            <div>
                                <h6 class="mb-0">{{ $item->product->name }}</h6>
                                <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
                            </div>
                            @else
                            <span class="text-danger">Produk dihapus</span>
                            @endif
                        </div>
                        <span class="fw-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                    </li>
                    @endforeach
                </ul>
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <span class="fw-bold">Total Total</span>
                    <span class="h5 fw-bold text-primary mb-0">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
            @if($order->status == 'pending')
            <div class="card-footer bg-white border-0 py-3">
                <button class="btn btn-outline-success w-100 rounded-pill">Konfirmasi Pembayaran (WA)</button>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <h4 class="text-muted">Belum ada riwayat pesanan</h4>
        <a href="{{ route('menu') }}" class="btn btn-primary-custom rounded-pill mt-3 px-4">Pesan Sekarang</a>
    </div>
    @endforelse
</div>
@endsection