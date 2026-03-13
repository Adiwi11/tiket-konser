<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $table = 'schedules';
    protected $fillable = ['concert_id', 'venue', 'tanggal', 'jam_tayang', 'harga_tiket'];

    public function concert()
    {
        return $this->belongsTo(Concert::class);
    }

    public function kursis()
    {
        return $this->hasMany(Kursi::class, 'schedule_id');
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'schedule_id');
    }
}
