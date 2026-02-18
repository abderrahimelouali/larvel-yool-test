<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsedJti extends Model
{
    //
    protected $fillable = ['jti', 'expires_at'];
}
