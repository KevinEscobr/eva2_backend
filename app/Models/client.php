<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class client extends Model
{
    protected $fillable = [
        'rut',
        'name',
        'last_name',
        'email',
        'phone',
        'status'
    ];
}
