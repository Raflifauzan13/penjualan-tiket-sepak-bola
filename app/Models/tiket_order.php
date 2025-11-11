<?php

namespace App\Models;
use App\Models\tiket;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class tiket_order extends Model
{
    protected $fillable = [
        'id_user',
        'order_date',
        'payment_method',
        'payment_status',
        'total_amount',
        'selected_tiket_tersedia_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function tiket()
    {
        return $this->hasMany(tiket::class, 'id_tiket_order');
    }

    public function selected_tiket_tersedia()
    {
        return $this->belongsTo(tiket_tersedia::class, 'selected_tiket_tersedia_id');
    }
}
