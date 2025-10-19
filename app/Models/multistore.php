<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class multistore extends Model
{
    protected $table = 'multistores';

    protected $fillable = [
        'user_id',
        'name',
        'created_at',
        'is_active',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d',
    ];
}
