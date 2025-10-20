<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'nama',
        'harga',
        'stok',
        'status',
        'deskripsi',
        'gambar',
    ];

public function orders()
{
    return $this->hasMany(Order::class, 'produks_id');
}
}
