<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class membership_plan extends Model
{
    protected $fillable = [
        'nama',
        'harga',
        'durasi_perbulan',
        'discount_percent',
        'early_access_day',
    ];

    public function membership_orders()
    {
        return $this->hasMany(membership_order::class, 'id_mp');
    }
}
