<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Concert extends Model
{
    protected $fillable = ['judul', 'deskripsi', 'genre', 'durasi', 'rating', 'poster'];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
