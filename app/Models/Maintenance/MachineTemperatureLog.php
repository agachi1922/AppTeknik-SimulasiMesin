<?php

namespace App\Models\Maintenance;

use Illuminate\Database\Eloquent\Model;

class MachineTemperatureLog extends Model
{
  protected $fillable = [
    'tanggal','jam','mesin_id',
    'titik','suhu','pic','keterangan'
  ];

  protected $casts = [
    'tanggal' => 'date',
  ];

  public function mesin()
  {
    return $this->belongsTo(\App\Models\Machine::class);
  }
}
