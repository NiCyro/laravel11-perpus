<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User_m extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = ['username', 'password'];

    protected $hidden = ['password'];
}


