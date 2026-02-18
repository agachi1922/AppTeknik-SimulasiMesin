<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FactoryNfcCard extends Model
{
    protected $fillable = ['uid', 'role', 'label', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
