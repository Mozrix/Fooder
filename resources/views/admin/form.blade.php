@extends('layouts.admin')

@section('content')
@php($isUser = ($type === 'users'))
<div class="card">
    <h2 style="margin-top:0; margin-bottom:20px; font-size:18px;">
        {{ $item->exists ? 'Edit '.$title : 'Tambah '.$title }}
    </h2>

    <form method="post"
          action="{{ $item->exists ? route('admin.'.$type.'.update', $item) : route('admin.'.$type.'.store') }}"
          @if($item->exists)
              class="js-confirm-action"
              data-confirm-title="Simpan Perubahan"
              data-confirm-message="Apakah Anda yakin ingin menyimpan perubahan {{ $isUser ? 'akun ' . $item->nama : 'kategori ' . $item->nama_kategori }}?"
              data-confirm-btn="Ya, Simpan"
              data-confirm-variant="primary"
          @endif>
        @csrf
        @if($item->exists)
            @method('PUT')
        @endif

        @if($isUser)
            <div style="margin-bottom:14px;">
                <label style="font-weight:600; display:block; margin-bottom:6px;">Nama Lengkap</label>
                <input class="input" style="width:100%; box-sizing:border-box;" name="nama" value="{{ old('nama', $item->nama) }}" placeholder="Masukkan nama" required>
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-weight:600; display:block; margin-bottom:6px;">Alamat Email</label>
                <input class="input" style="width:100%; box-sizing:border-box;" name="email" type="email" value="{{ old('email', $item->email) }}" placeholder="email@domain.com" required>
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-weight:600; display:block; margin-bottom:6px;">Password</label>
                <input class="input" style="width:100%; box-sizing:border-box;" name="password" type="password" minlength="8" placeholder="Minimal 8 karakter" required>
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-weight:600; display:block; margin-bottom:6px;">Role Pengguna</label>
                <select class="input" style="width:100%; box-sizing:border-box;" name="role" required>
                    <option value="admin" {{ old('role', $item->role) === 'admin' ? 'selected' : '' }}>Admin (Pengelola Sistem)</option>
                    <option value="seller" {{ old('role', $item->role) === 'seller' ? 'selected' : '' }}>Seller (Pemilik Toko)</option>
                    <option value="customer" {{ old('role', $item->role) === 'customer' ? 'selected' : '' }}>Customer (Pembeli)</option>
                </select>
            </div>
        @else
            <div style="margin-bottom:20px;">
                <label style="font-weight:600; display:block; margin-bottom:6px;">Nama Kategori</label>
                <input class="input" style="width:100%; box-sizing:border-box;" name="nama_kategori" value="{{ old('nama_kategori', $item->nama_kategori) }}" placeholder="Contoh: Minuman, Makanan Berat, Snack" required>
            </div>
        @endif

        <div style="display:flex; gap:10px;">
            <button class="btn" type="submit"><i class="fa-solid fa-check"></i> Simpan Data</button>
            <a href="{{ route('admin.'.$type) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
