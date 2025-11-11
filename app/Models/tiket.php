<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    use HasFactory;

    protected $primaryKey = 'kode_tiket';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_tiket',
        'id_tiket_order',
        'id_tiket_tersedia',
        'tanggal_pembelian',
        'harga_yang_dibayarkan',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $latest = self::orderBy('kode_tiket', 'desc')->first();
            if (!$latest) {
                $number = 1;
            } else {
                $number = intval(substr($latest->kode_tiket, 4)) + 1;
            }
            $model->kode_tiket = 'TKTP' . str_pad($number, 6, '0', STR_PAD_LEFT);
        });
    }

    public function tiket_order()
    {
        return $this->belongsTo(tiket_order::class, 'id_tiket_order');
    }

    public function tiket_tersedia()
    {
        return $this->belongsTo(tiket_tersedia::class, 'id_tiket_tersedia');
    }
}
