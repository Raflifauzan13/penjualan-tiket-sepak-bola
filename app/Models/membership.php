<?php

namespace App\Models;
use App\Models\User;
use App\Models\membership_plan;
use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Stmt\Return_;

class membership extends Model
{
    protected $fillable = [
        'id_user',
        'id_mp',
        'start_date',
        'end_date',
    ];
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    public function user()
    {
        return $this->belongsTo(User::class,'id_user');
    }

    public function membership_plan()
    {
        return $this->belongsTo(membership_plan::class, 'id_mp');
    }
}
