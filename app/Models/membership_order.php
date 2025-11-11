<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class membership_order extends Model
{
    protected $fillable = [
        'id_user',
        'id_mp',
        'payment_method',
        'payment_proof',
        'status',
        'order_date',
    ];

    public function membership_plan()
    {
        return $this->belongsTo(membership_plan::class, 'id_mp');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
