<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_no','machine_id','type','status','priority','description','opened_at','closed_at'
    ];

    protected $casts = [
      'opened_at' => 'datetime',
      'closed_at' => 'datetime',
    ];

    public function machine()
    {
        return $this->belongsTo(\App\Models\Machine::class);
    }

}
