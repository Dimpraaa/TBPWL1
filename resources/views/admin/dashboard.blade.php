@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Dashboard Admin</h2>
        <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white p-3 border-0 shadow-sm rounded-4">
            <h4>{{ $totalProducts }}</h4>
            <span>Total Menu</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white p-3 border-0 shadow-sm rounded-4">
            <h4>{{ $totalOrders }}</h4>
            <span>Total Pesanan</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white p-3 border-0 shadow-sm rounded-4">
            <h4>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
            <span>Pendapatan</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white p-3 border-0 shadow-sm rounded-4">
            <h4>{{ $totalUsers }}</h4>
            <span>Pelanggan</span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Aksi Cepat</h5>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary rounded-pill me-2">
                    <i class="fas fa-utensils"></i> Kelola Menu
                </a>
                <button class="btn btn-outline-secondary rounded-pill" disabled>
                    <i class="fas fa-list"></i> Kelola Pesanan (Segera)
                </button>
            </div>
        </div>
    </div>
</div>
@endsection