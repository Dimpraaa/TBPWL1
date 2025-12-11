@extends('layouts.app')

@section('title', 'Our Menu')

@section('content')
<div class="text-center mb-5">
    <h5 class="text-muted text-uppercase tracking-wide small ls-2">Daily Fresh Brews</h5>
    <h1 class="display-4 fw-bold" style="color: var(--coffee-dark);">Temukan Rasa Favoritmu</h1>
    <div class="mx-auto mt-3" style="width: 60px; height: 3px; background-color: var(--coffee-primary);"></div>
</div>

@if(session('success'))
<div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 text-center">
    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
</div>
@endif

<div class="row g-4">
    @forelse($products as $product)
    <div class="col-md-3 col-6">
        <div class="card card-product h-100">
            <div class="position-relative">
                <div style="height: 220px; overflow: hidden;">
                    <img src="{{ asset($product->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $product->name }}">
                </div>
                <span class="position-absolute top-0 end-0 bg-white px-3 py-1 m-2 rounded-pill small fw-bold shadow-sm" style="color: var(--coffee-primary);">
                    {{ $product->category }}
                </span>
            </div>

            <div class="card-body text-center p-4 d-flex flex-column">
                <h5 class="card-title fw-bold mb-1">{{ $product->name }}</h5>
                <p class="text-muted small flex-grow-1">{{ Str::limit($product->description, 50) }}</p>

                <div class="mt-3">
                    <div class="d-block mb-2 price-tag">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-custom w-100 rounded-pill py-2 small fw-bold">
                            <i class="fas fa-plus me-1"></i> Add to Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <div class="text-muted opacity-50 mb-3">
            <i class="fas fa-mug-hot fa-4x"></i>
        </div>
        <h4 class="text-muted">Menu belum tersedia. Barista sedang bersiap!</h4>
    </div>
    @endforelse
</div>
@endsection