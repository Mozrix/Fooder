<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Toko extends Model
{
    protected $table = 'toko';

    protected $fillable = [
        'user_id',
        'nama_toko',
        'alamat',
        'deskripsi',
        'gambar',
        'jam_buka',
        'jam_tutup',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class);
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }

    public function qr()
    {
        return $this->hasOne(qr::class, 'toko_id')->latestOfMany(); 
    }
    

    public function scopeActiveSeller($query)
    {
        return $query->whereHas('user', fn ($q) => $q->where('is_active', true));
    }
}
