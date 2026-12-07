@extends('layouts.sellerSidebar')

@section('title', 'Upload QR Toko')
@section('main_class', 'main-content-orange')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/menuSeller.css') }}">
@endpush

@section('content')
<div class="seller-orange-container">

    <div class="catalog-header">
        <h1 class="catalog-title">Upload QR TOKO</h1>
    </div>

    <div class="queue-section-card" style="max-width:760px">
        <form method="post" action="{{ route('seller.qr.update') }}" enctype="multipart/form-data">
            @csrf
            @method('GET')

            <div style="display:flex;align-items:center;gap:18px;margin-bottom:24px">
                <div style="width:96px;height:96px;border-radius:12px;overflow:hidden;background:#f1f5f9;border:1px solid #e2e8f0">
                    @if($toko->gambar)
                        <img src="{{ str_starts_with($toko->qr->gambar, 'http') ? $toko->qr->gambar : asset('storage/' . $toko->qr->gambar) }}" alt="{{ $toko ->nama_toko }}" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <div style="height:100%;display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:28px">
                            <i class="fa-solid fa-store"></i>
                        </div>
                    @endif
                </div>
                <div>
                    <label class="form-label-modal" for="gambar">Upload QR Toko</label>
                    <input class="form-input-modal" id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" disable>
                    <div class="kpi-subtext">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                </div>
            </div>
            <div class="product-modal-footer">
                <button type="submit" class="btn-modal-submit"><i class="fa-regular fa-floppy-disk" style="margin-right:8px"></i>Edit QR</button>
            </div>
        </form>
    </div>
@endsection