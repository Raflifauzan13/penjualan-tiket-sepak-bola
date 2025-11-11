<?php

namespace App\Models;
use App\Models\pertandingan;
use App\Models\tiket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tiket_tersedia extends Model
{
    use softDeletes;
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'id_pertandingan',
        'id_kategori',
        'harga',
        'stok'
    ];
    public function pertandingan ()
    {
        return $this->belongsTo(pertandingan::class, 'id_pertandingan');
    }

    public function kategori ()
    {
        return $this->belongsTo(kategori::class, 'id_kategori');
    }

    public function tiket ()
    {
        return $this->hasMany(tiket::class, 'id_tiket_tersedia');
    }
}
