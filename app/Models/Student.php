<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

// class Student extends Model
// {
//     use HasFactory;

//     protected $fillable = [
//         'nim',
//         'name',
//         'email',
//         'address',
//         'phone',
//         'password'
//     ];
// }

class Student extends Authenticatable implements JWTSubject
{
    use HasFactory;

    protected $fillable = [
        'nim',
        'name',
        'email',
        'address',
        'phone',
        'password'
    ];

    // Sembunyikan password agar tidak muncul di respons API
    protected $hidden = [
        'password',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}