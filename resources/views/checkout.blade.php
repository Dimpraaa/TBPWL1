@extends('layouts.app')

@section('title', 'Checkout Pengiriman')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-white py-4 border-0 text-center">
                <h4 class="mb-0 fw-bold" style="color: var(--coffee-dark);">Informasi Pengiriman 🛵</h4>
            </div>
            <div class="card-body p-5">

                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted">Nama Penerima</label>
                        <input type="text" class="form-control bg-light" value="{{ Auth::user()->name }}" readonly>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" placeholder="0812xxxxxxxx" required>
                        <div class="form-text">Kurir akan menghubungi nomor ini.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Nama Jalan, No. Rumah, Patokan..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Catatan Pesanan (Opsional)</label>
                        <textarea name="note" class="form-control bg-light" rows="2" placeholder="Contoh: Jangan terlalu manis, sambal dipisah..."></textarea>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('cart.show') }}" class="text-decoration-none text-muted fw-bold">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-5 py-3 fw-bold shadow">
                            BUAT PESANAN <i class="fas fa-paper-plane ms-2"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection