<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class service extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'base_price',
        'is_active',
    ];
}
