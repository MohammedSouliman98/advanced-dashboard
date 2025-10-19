<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class backup extends Model
{
    protected $fillable = [
        'user_id',
        'dataname',
        'storage',
        'typeofstation '
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d',
    ];
}
