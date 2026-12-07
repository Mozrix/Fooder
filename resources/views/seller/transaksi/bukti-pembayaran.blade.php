@extends('layouts.sellerSidebar')

@section('title', 'Bukti Pembayaran QRIS')
@section('main_class', 'main-content-orange')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/menuSeller.css') }}">
@endpush

@section('content')
<div class="seller-orange-container">
    <div class="dashboard-header-card">
        <h1 class="dashboard-header-title">Verifikasi Bukti Pembayaran QRIS</h1>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Menunggu Konfirmasi</span>
                <span class="kpi-icon-circle kpi-icon-orange"><i class="fa-solid fa-hourglass-half"></i></span>
            </div>
            <div class="kpi-value-main">{{ $countPending ?? 0 }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Sudah Dikonfirmasi (Paid)</span>
                <span class="kpi-icon-circle kpi-icon-green"><i class="fa-solid fa-circle-check"></i></span>
            </div>
            <div class="kpi-value-main">{{ $countPaid ?? 0 }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Ditolak / Gagal (Failed)</span>
                <span class="kpi-icon-circle kpi-icon-blue"><i class="fa-solid fa-circle-xmark"></i></span>
            </div>
            <div class="kpi-value-main">{{ $countFailed ?? 0 }}</div>
        </div>
    </div>

    <div class="search-filter-card">
        <form method="get" action="{{ route('seller.riwayat.bukti-pembayaran.index') }}">
            @if(!empty($status))
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="search-bar-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input class="search-bar-input" name="search" type="search" value="{{ request('search') }}" placeholder="Cari kode pesanan atau nama pelanggan..." onchange="this.form.submit()">
            </div>
        </form>
        <div class="filter-pills-row">
            <a class="filter-pill {{ ($status ?? 'pending') === 'pending' ? 'active' : '' }}" href="{{ route('seller.riwayat.bukti-pembayaran.index', ['status' => 'pending']) }}">Menunggu ({{ $countPending ?? 0 }})</a>
            <a class="filter-pill {{ ($status ?? '') === 'paid' ? 'active' : '' }}" href="{{ route('seller.riwayat.bukti-pembayaran.index', ['status' => 'paid']) }}">Dikonfirmasi ({{ $countPaid ?? 0 }})</a>
            <a class="filter-pill {{ ($status ?? '') === 'failed' ? 'active' : '' }}" href="{{ route('seller.riwayat.bukti-pembayaran.index', ['status' => 'failed']) }}">Ditolak ({{ $countFailed ?? 0 }})</a>
            <a class="filter-pill {{ ($status ?? '') === 'semua' ? 'active' : '' }}" href="{{ route('seller.riwayat.bukti-pembayaran.index', ['status' => 'semua']) }}">Semua</a>
        </div>
    </div>

    <div class="queue-section-card">
        <div class="queue-section-header">
            <div class="queue-title-block">
                <div class="queue-icon-badge"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <h2 class="queue-title-text">Daftar Bukti Pembayaran</h2>
            </div>
        </div>

        <div class="queue-table-container">
            <table class="queue-table">
                <thead>
                    <tr>
                        <th>Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Bukti Pembayaran</th>
                        <th>Status Pembayaran</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $items = isset($bukti) ? $bukti : (isset($pesanan) ? collect([$pesanan]) : collect());
                    @endphp
                    @forelse($items as $item)
                        @php
                            $statusBayar = $item->pembayaran->status ?? 'pending';
                        @endphp
                        <tr>
                            <td>
                                <div class="queue-order-id">{{ $item->kode_pesanan }}</div>
                                <div class="queue-customer-name">{{ $item->created_at->format('d M Y H:i') }}</div>
                            </td>
                            <td>
                                <div class="queue-item-name">{{ $item->user->nama ?? '-' }}</div>
                                <div class="queue-customer-name">{{ ucfirst($item->status) }}</div>
                            </td>
                            <td><strong>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong></td>
                            <td>
                                @if($item->bukti_pembayaran)
                                    @php
                                        $buktiSrc = str_starts_with($item->bukti_pembayaran, 'http')
                                            ? $item->bukti_pembayaran
                                            : asset('storage/' . $item->bukti_pembayaran);
                                    @endphp
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <button type="button"
                                                onclick="openBuktiModal('{{ $buktiSrc }}', '{{ e($item->kode_pesanan) }}', '{{ e($item->user->nama ?? '-') }}', 'Rp {{ number_format($item->total_harga, 0, ',', '.') }}')"
                                                style="border:0;background:transparent;padding:0;cursor:pointer;"
                                                title="Klik untuk melihat bukti pembayaran">
                                            <img src="{{ $buktiSrc }}" alt="Bukti {{ $item->kode_pesanan }}" class="stock-thumb-img">
                                        </button>
                                        <button type="button"
                                                class="btn-edit-pill"
                                                onclick="openBuktiModal('{{ $buktiSrc }}', '{{ e($item->kode_pesanan) }}', '{{ e($item->user->nama ?? '-') }}', 'Rp {{ number_format($item->total_harga, 0, ',', '.') }}')">
                                            <i class="fa-regular fa-eye"></i>
                                            <span>Lihat Bukti</span>
                                        </button>
                                    </div>
                                @else
                                    <span class="queue-customer-name">Belum diunggah</span>
                                @endif
                            </td>
                            <td>
                                @if($statusBayar === 'paid')
                                    <span class="status-pill-table status-pill-siap">Paid</span>
                                @elseif($statusBayar === 'failed')
                                    <span class="status-pill-table status-pill-menunggu">Failed</span>
                                @else
                                    <span class="status-pill-table status-pill-dimasak">Pending</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                @if($statusBayar === 'pending')
                                    <form action="{{ route('seller.pesanan.konfirmasi', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-action-confirm">
                                            <i class="fa-solid fa-check"></i> Konfirmasi
                                        </button>
                                    </form>
                                    <form action="{{ route('seller.pesanan.tolak', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Tolak bukti pembayaran dan batalkan pesanan ini?');">
                                        @csrf
                                        <button type="submit" class="btn-action-ready">
                                            <i class="fa-solid fa-xmark"></i> Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="queue-customer-name">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:40px;color:#94a3b8;">Belum ada data bukti pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($bukti) && method_exists($bukti, 'hasPages') && $bukti->hasPages())
            <div style="margin-top:18px">{{ $bukti->links() }}</div>
        @endif
    </div>

    <div id="modalBuktiPembayaran" class="product-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalBuktiTitle">
        <div class="product-modal-card" style="max-width: 560px;">
            <div class="product-modal-header">
                <div>
                    <h3 id="modalBuktiTitle" class="product-modal-title">Bukti Pembayaran</h3>
                    <div id="modalBuktiMeta" class="queue-customer-name" style="margin-top:4px;"></div>
                </div>
                <button type="button" class="product-modal-close" onclick="closeBuktiModal()" aria-label="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div style="text-align:center;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px;">
                <img id="modalBuktiImg" src="" alt="Bukti Pembayaran" style="max-width:100%;max-height:65vh;object-fit:contain;border-radius:8px;">
            </div>

            <div class="product-modal-footer" style="margin-top:18px;justify-content:space-between;">
                <a id="modalBuktiExternal" href="#" target="_blank" rel="noopener" class="btn-modal-cancel" style="text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka di Tab Baru
                </a>
                <button type="button" class="btn-modal-submit" onclick="closeBuktiModal()">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openBuktiModal(src, kode, nama, total) {
        const modal = document.getElementById('modalBuktiPembayaran');
        document.getElementById('modalBuktiImg').src = src;
        document.getElementById('modalBuktiExternal').href = src;
        document.getElementById('modalBuktiMeta').textContent = kode + ' • ' + nama + ' • ' + total;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeBuktiModal() {
        const modal = document.getElementById('modalBuktiPembayaran');
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    window.addEventListener('click', function (e) {
        const modal = document.getElementById('modalBuktiPembayaran');
        if (e.target === modal) {
            closeBuktiModal();
        }
    });

    window.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeBuktiModal();
        }
    });
</script>
@endpush
