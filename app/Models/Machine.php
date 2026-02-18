<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ticket;
use App\Models\Production;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Machine extends Model
{
    protected $fillable = [
      'kode','nama','lokasi','spesifikasi','is_active',
      'alarm_on','alarm_started_at','alarm_last_event_at',
      'last_seen_at','alarm_state','machine_state','stopped_at','running_seconds',

      // ✅ Andon (dari FactoryMachine)
      'esp_device_id','nfc_uid','andon_status','last_alarm_at',
    ];

    protected $casts = [
      'alarm_on'            => 'boolean',
      'alarm_started_at'    => 'datetime',
      'alarm_last_event_at' => 'datetime',
      'last_seen_at'        => 'datetime',
      'stopped_at'          => 'datetime',
      'running_seconds'     => 'integer',

      // ✅ Andon
      'last_alarm_at'       => 'datetime',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'machine_id');
    }

    public function productions()
    {
        return $this->hasMany(Production::class, 'machine_id');
    }

    public function activeTicket()
    {
        return $this->hasOne(Ticket::class, 'machine_id')
            ->whereIn('status', ['OPEN','IN_PROGRESS'])
            ->orderByRaw("FIELD(status,'IN_PROGRESS','OPEN')")
            ->latest('opened_at');
    }

    public function factoryAlarms(): HasMany
    {
        return $this->hasMany(FactoryAlarm::class, 'machine_id');
    }

}
