<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StationSession extends Model
{
    //
    protected $fillable = ['sid', 'laravel_session_id', 'user_id'];
}
