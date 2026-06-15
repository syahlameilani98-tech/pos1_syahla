<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'Produk';
    
    Protected $fillable = [
        'user_id',
        'foto',
        'name',
        'harga_beli',
        'harga_jual',
        'stok'
    ];

    public function ItemPenjualan()
    {
        return $this->hasMany(ItemPenjualan::class,'Produk_id');
    }

    public function Penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'Penjualan_id');
    }
}