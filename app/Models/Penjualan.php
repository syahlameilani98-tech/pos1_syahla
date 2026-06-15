<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\HasFactory;

class penjualan extends Model
{
    use Hasfactory;

    protected $table = 'penjualan';
    protected $fillable = [
        'user_id',
        'total_pembayaran',
        'metode_pembayaran',
        'status'
    ];

    public function user ()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function itempenjualan()
    {
        return$this->hasMany(Itempenjualan::class, 'penjualan_id');
    }
}

