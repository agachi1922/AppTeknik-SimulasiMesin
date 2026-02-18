<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FactoryMachine extends Model
{
    protected $fillable = [
        'code',
        'name',
        'location',
        'esp_device_id',
        'nfc_uid',
        'status',
        'last_alarm_at'
    ];

    protected $casts = [
        'last_alarm_at' => 'datetime',
    ];

    public function alarms(): HasMany
    {
        return $this->hasMany(FactoryAlarm::class);
    }
}
