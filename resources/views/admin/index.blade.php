@extends('layouts.admin')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
        <form method="get" style="display:flex; gap:10px; align-items:center;">
            <input class="input" name="q" placeholder="Cari nama atau email..." value="{{ request('q') }}" style="min-width:240px; margin:0;">
            @if($type === 'users')
                <select name="role" class="input" style="margin:0;" onchange="this.form.submit()">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="seller" {{ request('role') === 'seller' ? 'selected' : '' }}>Seller</option>
                    <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer</option>
                </select>
            @endif
            <button class="btn" type="submit">Cari</button>
            @if(request('q') || request('role'))
                <a href="{{ route('admin.'.$type) }}" style="color:var(--m); text-decoration:none; font-size:13px;">Reset</a>
            @endif
        </form>

        <a class="btn" href="{{ route('admin.'.$type.'.create') }}"><i class="fa-solid fa-plus"></i> Tambah {{ $title }}</a>
    </div>

    <div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                @if($type === 'users')
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                @else
                    <th>Jumlah Produk</th>
                @endif
                <th>Tanggal Terdaftar</th>
                <th style="text-align:center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $i => $item)
                <tr>
                    <td>{{ $items->firstItem() + $i }}</td>
                    <td style="font-weight:600;">
                        {{ $type === 'users' ? $item->nama : $item->nama_kategori }}
                    </td>
                    @if($type === 'users')
                        <td>{{ $item->email }}</td>
                        <td>
                            <span class="badge" style="background: {{ $item->role === 'admin' ? '#fee2e2; color:#b91c1c' : ($item->role === 'seller' ? '#fef3c7; color:#b45309' : '#e0f2fe; color:#0369a1') }}; font-weight:600; text-transform:capitalize;">
                                {{ $item->role }}
                            </span>
                        </td>
                        <td>
                            <span class="badge" style="background: {{ $item->is_active ? '#dcfce7; color:#166534' : '#fee2e2; color:#b91c1c' }}; font-weight:600;">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    @else
                        <td>
                            <span class="badge" style="background:#f1f5f9; color:#475569;">
                                {{ $item->produk_count ?? 0 }} Produk
                            </span>
                        </td>
                    @endif
                    <td>{{ $item->created_at?->format('d M Y, H:i') ?? '-' }}</td>
                    <td style="text-align:center; white-space:nowrap;">
                        <div class="action-dropdown">
                            <button type="button" class="action-dropdown-toggle" aria-expanded="false">
                                <span>Aksi</span>
                                <i class="fa-solid fa-chevron-down" style="font-size:10px;" aria-hidden="true"></i>
                            </button>
                            <div class="action-dropdown-menu" role="menu">
                                <a href="{{ route('admin.'.$type.'.edit', $item) }}" class="action-dropdown-item" role="menuitem">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                    <span>Edit</span>
                                </a>
                                @if($type === 'users')
                                    <form style="margin:0;" method="post" action="{{ route('admin.users.toggle-status', $item) }}" class="js-confirm-action"
                                          data-confirm-title="{{ $item->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}"
                                          data-confirm-message="{{ $item->is_active ? 'Apakah Anda yakin ingin menonaktifkan akun ' . $item->nama . '? Akun tidak dapat login selama nonaktif.' : 'Apakah Anda yakin ingin mengaktifkan kembali akun ' . $item->nama . '?' }}"
                                          data-confirm-btn="{{ $item->is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}"
                                          data-confirm-variant="{{ $item->is_active ? 'warning' : 'success' }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="action-dropdown-item {{ $item->is_active ? 'is-warning' : 'is-success' }}" role="menuitem">
                                            <i class="fa-solid {{ $item->is_active ? 'fa-user-slash' : 'fa-user-check' }}" aria-hidden="true"></i>
                                            <span>{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                                        </button>
                                    </form>
                                @endif
                                <form style="margin:0;" method="post" action="{{ route('admin.'.$type.'.destroy', $item) }}" class="js-confirm-delete"
                                      data-confirm-title="{{ $type === 'users' ? 'Hapus Akun' : 'Hapus Kategori' }}"
                                      data-confirm-message="{{ $type === 'users' ? 'Apakah Anda yakin ingin menghapus akun ' . $item->nama . '? Semua data terkait akun ini juga akan ikut terhapus.' : 'Apakah Anda yakin ingin menghapus kategori ' . $item->nama_kategori . '?' }}"
                                      data-confirm-btn="Ya, Hapus"
                                      data-confirm-variant="danger">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-dropdown-item is-danger" role="menuitem">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $type === 'users' ? 7 : 5 }}" style="text-align:center; padding:30px; color:var(--m);">
                        Tidak ada data ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <div style="margin-top:20px;">
        {{ $items->links('admin.partials.pagination') }}
    </div>
</div>
@endsection
