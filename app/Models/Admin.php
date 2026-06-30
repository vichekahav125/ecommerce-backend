<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'api_token',
        'api_token_plain',
    ];

    protected $hidden = [
        'password',
        'api_token',
    ];
}

