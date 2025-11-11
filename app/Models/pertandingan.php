<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pertandingan extends Model
{
    protected $fillable = [
        'tim_home',
        'tim_away',
        'nama_stadium',
        'tanggal_dan_waktu',
        'early_bird_start',
        'early_bird_end',
        'normal_sale_start',
        'normal_sale_end',
    ];
    public function tiket_tersedia ()
    {
        return $this->hasMany(tiket_tersedia::class, 'id_pertandingan');
    }
}
