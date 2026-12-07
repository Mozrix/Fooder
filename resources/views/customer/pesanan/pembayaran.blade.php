@extends('customer.layouts.app')

@section('title', 'Pembayaran QRIS')

@section('content')
    <nav class="market-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('customer.home') }}">Beranda</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('customer.pesanan.index') }}">Pesanan</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span>Pembayaran QRIS</span>
    </nav>

    <section class="market-page-heading">
        <div>
            <span class="market-section-kicker">Pembayaran</span>
            <h1>Pembayaran QRIS</h1>
            <p>Selesaikan pembayaran agar pesanan segera diteruskan ke <strong>{{ $pesanan->toko->nama_toko ?? 'Penjual' }}</strong>.</p>
        </div>
    </section>

    <div class="cust-card qris-card">
        <div class="qris-header">
            <span class="cust-badge cust-badge-amber">Menunggu Pembayaran (Pending)</span>
            <h2 class="qris-store-title">{{ $pesanan->toko->nama_toko ?? 'Fooder Merchant' }}</h2>
            <p class="qris-order-code">Kode Pesanan: <strong>{{ $pesanan->kode_pesanan }}</strong></p>
        </div>

        <div class="qris-body">
            <p class="qris-label">QRIS</p>

            <img src="{{ str_starts_with($pesanan->toko->qr->gambar, 'http') ? $pesanan->toko->qr->gambar : asset('storage/' . $pesanan->toko->qr->gambar) }}" alt="{{ $pesanan->toko->nama_toko }}" style="width:100%;height:100%;object-fit:cover">


            <div class="qris-total-wrap">
                <span class="qris-total-label">Total Tagihan</span>
                <strong class="cust-price qris-total-amount">
                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                </strong>
            </div>
        </div>

        <div class="qris-items-box">
            <strong>Rincian Menu:</strong>
            <ul class="qris-items-list">
                @foreach ($pesanan->detailPesanan as $detail)
                    <li>{{ $detail->produk->nama_produk ?? '-' }} ({{ $detail->jumlah }}x) — Rp {{ number_format($detail->total_harga, 0, ',', '.') }}</li>
                @endforeach
            </ul>
            <label class="form-label-modal" for="gambar">Foto / Logo Toko</label>
            <input class="form-input-modal" id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp">
        </div>

        <div class="qris-actions">
            <form action="{{ route('customer.pesanan.bayar', $pesanan->id) }}" method="POST" class="qris-action-form">
                @csrf
                <button type="submit" class="market-button qris-btn-full">
                    <i class="fa-solid fa-check"></i> Kirim Bukti Pembayaran
                </button>
            </form>

            <form action="{{ route('customer.pesanan.batalkan', $pesanan->id) }}" method="POST" class="qris-action-form" onsubmit="return confirm('Batalkan pembayaran QRIS dan batalkan pesanan ini?');">
                @csrf
                <button type="submit" class="market-button market-button-outline qris-btn-full qris-btn-cancel">
                    <i class="fa-solid fa-xmark"></i> Batalkan
                </button>
            </form>
        </div>
    </div>
@endsection