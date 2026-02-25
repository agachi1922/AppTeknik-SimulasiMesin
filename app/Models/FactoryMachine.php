<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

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

    // ✅ ambil 1 alarm terakhir dari riwayat (berdasarkan opened_at)
    public function latestAlarm(): HasOne
    {
        // alarm terakhir berdasarkan opened_at
        return $this->hasOne(FactoryAlarm::class)->latestOfMany('opened_at');
    }
}
