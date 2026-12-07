@extends('layouts.sellerSidebar')

@section('title', 'Riwayat Pesanan')
@section('main_class', 'main-content-riwayat')
@section('main_class', 'main-content-orange')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/menuSeller.css') }}">
@endpush

@section('content')
    <div class="riwayat-pesanan-container">
        <h1 class="riwayat-pesanan-title">Bukti Pembayaran</h1>
        <p class="riwayat-pesanan-subtitle">Berikut adalah bukti pembayaran yang telah dikirimkan oleh pembeli.</p>

        <div class="riwayat-pesanan-card">
            <div class="riwayat-pesanan-card-header">
                <span class="riwayat-pesanan-status riwayat-pesanan-status-pending">Menunggu Konfirmasi</span>
                <h2 class="riwayat-pesanan-store-title">{{ $q->toko->nama_toko ?? 'Fooder Merchant' }}</h2>
                <p class="riwayat-pesanan-order-code">Kode Pesanan: <strong>{{ $q->kode_pesanan }}</strong></p>
            </div>

            <div class="riwayat-pesanan-card-body">
                <p class="riwayat-pesanan-label">Bukti Pembayaran</p>

                @if ($bukti->buktiPembayaran)
                    <img src="{{ str_starts_with($pesanan->buktiPembayaran->gambar, 'http') ? $pesanan->buktiPembayaran->gambar : asset('storage/' . $pesanan->buktiPembayaran->gambar) }}" alt="Bukti Pembayaran" style="width:100%;height:100%;object-fit:cover">
                @else
                    <p>Belum ada bukti pembayaran yang dikirimkan.</p>
                @endif
            </div>

            <div class="riwayat-pesanan-actions">
                @if ($pesanan->status == 'pending')
                    <form action="{{ route('seller.pesanan.konfirmasi', $pesanan->id) }}" method="POST" class="riwayat-pesanan-action-form">
                        @csrf
                        <button type="submit" class="market-button riwayat-pesanan-btn-confirm">
                            <i class="fa-solid fa-check"></i> Konfirmasi
                        </button>
                    </form>

                    <form action="{{ route('seller.pesanan.tolak', $pesanan->id) }}" method="POST" class="riwayat-pesanan-action-form" onsubmit="return confirm('Tolak bukti pembayaran dan batalkan pesanan ini?');">
                        @csrf
                        <button type="submit" class="market-button riwayat-pesanan-btn-reject">
                            <i class="fa-solid fa-xmark"></i> Tolak
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
