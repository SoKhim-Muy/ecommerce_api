<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiRequest extends Model
{
    protected $fillable = [
        'method',
        'uri',
        'status',
        'payload',
        'user_id',
    ];
}
