<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $password
 * @property string|null $usertype
 * @property string|null $role
 */


 
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'usertype',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Accessor: normalize common typo 'costumer' => 'customer'
     */
    public function getRoleAttribute($value)
    {

        $usertype = $this->getAttribute('usertype');
        if ($usertype === null) {
            return null;
        }
        return $usertype === 'costumer' ? 'customer' : $usertype;
    }


    public function getUsertypeAttribute($value)
    {
        if ($value === null) {
            return null;
        }
        return $value === 'costumer' ? 'customer' : $value;
    }

    /**
     * Relationship: User has many memberships
     */
    public function memberships()
    {
        return $this->hasMany(membership::class, 'id_user');
    }

    /**
     * Check if user has active membership
     */
    public function hasActiveMembership()
    {
        return $this->memberships()
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->exists();
    }
}
