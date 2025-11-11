<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kategori extends Model
{
    protected $fillable = [
        'nama',
    ];
    public function tiket_tersedia ()
    {
        return $this->hasMany(tiket_tersedia::class, 'id_kategori');
    }
}
