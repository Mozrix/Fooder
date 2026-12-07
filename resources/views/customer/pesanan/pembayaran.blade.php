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

            @if ($pesanan->toko?->qr?->gambar)
                <img src="{{ str_starts_with($pesanan->toko->qr->gambar, 'http') ? $pesanan->toko->qr->gambar : asset('storage/' . $pesanan->toko->qr->gambar) }}" alt="{{ $pesanan->toko->nama_toko }}" style="width:100%;max-width:260px;height:auto;object-fit:contain;border-radius:12px;">
            @else
                <p class="cust-muted">QRIS toko belum tersedia.</p>
            @endif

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
        </div>

        @if ($pesanan->bukti_pembayaran)
            <div class="qris-items-box" style="margin-top: 12px;">
                <strong>Bukti Pembayaran Terkirim (Menunggu Konfirmasi Penjual):</strong>
                <div style="margin-top: 8px;">
                    <img src="{{ str_starts_with($pesanan->bukti_pembayaran, 'http') ? $pesanan->bukti_pembayaran : asset('storage/' . $pesanan->bukti_pembayaran) }}" alt="Bukti Pembayaran" style="max-width: 220px; border-radius: 12px; border: 1px solid var(--border-subtle);">
                </div>
            </div>
        @endif

        <div class="qris-actions" style="flex-direction: column; gap: 12px;">
            <form action="{{ route('customer.pesanan.bayar', $pesanan->id) }}" method="POST" enctype="multipart/form-data" class="qris-action-form" style="width: 100%; display: flex; flex-direction: column; gap: 12px;">
                @csrf
                <div>
                    <label class="form-label-modal" for="bukti_pembayaran" style="display:block; margin-bottom:6px; font-weight:600;">
                        {{ $pesanan->bukti_pembayaran ? 'Ganti Bukti Pembayaran' : 'Upload Bukti Pembayaran' }}
                    </label>
                    <input class="form-input-modal" id="bukti_pembayaran" name="bukti_pembayaran" type="file" accept="image/jpeg,image/png,image/webp" required>
                    <div class="cust-muted" style="font-size: 12px; margin-top: 4px;">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                </div>
                <button type="submit" class="market-button qris-btn-full">
                    <i class="fa-solid fa-check"></i> Kirim Bukti Pembayaran
                </button>
            </form>

            <form action="{{ route('customer.pesanan.batalkan', $pesanan->id) }}" method="POST" class="qris-action-form" style="width: 100%;" onsubmit="return confirm('Batalkan pembayaran QRIS dan batalkan pesanan ini?');">
                @csrf
                <button type="submit" class="market-button market-button-outline qris-btn-full qris-btn-cancel">
                    <i class="fa-solid fa-xmark"></i> Batalkan
                </button>
            </form>
        </div>
    </div>
@endsection