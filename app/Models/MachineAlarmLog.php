<?php

// app/Models/MachineAlarmLog.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineAlarmLog extends Model
{
    protected $fillable = [
        'machine_id','trigger_event','source_device_id',
        'started_at','ended_at','duration_seconds','ticket_id'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at'   => 'datetime',
    ];

    public function machine() { return $this->belongsTo(Machine::class); }
    public function ticket()  { return $this->belongsTo(Ticket::class); }
}
