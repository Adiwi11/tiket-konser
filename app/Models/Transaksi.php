<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = ['user_id', 'schedule_id', 'total_harga', 'status_pembayaran', 'kode_booking'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function details()
    {
        return $this->hasMany(TransaksiDetail::class);
    }
}
