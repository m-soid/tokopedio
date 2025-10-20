<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;

class order extends Model
{
    protected $fillable = [
        'user_id',
        'produks_id',
        'nama_pemesan',
        'alamat',
        'jumlah',
        'kurir',
        'metode_pembayaran',
        'status',
        'total_harga',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function produk(){
        return $this->belongsTo(Produk::class, 'produks_id');
    }
}
