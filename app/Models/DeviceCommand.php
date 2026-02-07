<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceCommand extends Model
{
    protected $fillable = ['device_id','command','payload','acked_at'];

    protected $casts = [
      'payload'    => 'array',
      'acked_at'   => 'datetime',
      'picked_at'  => 'datetime',
      'done_at'    => 'datetime',
    ];
}
