<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiDetail extends Model
{
    protected $fillable = ['transaksi_id', 'nomor_kursi', 'harga'];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
}
