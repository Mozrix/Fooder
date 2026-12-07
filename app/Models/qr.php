<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class qr extends Model
{
    protected $table = 'qr_fields';

    protected $fillable = [
        'toko_id',
        'gambar',
    ];

    public function toko()
    {
        return $this->belongsTo(Toko::class, 'toko_id');
    }
}
