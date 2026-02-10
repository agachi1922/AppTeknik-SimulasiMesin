<?php

namespace App\Models\Maintenance;

use Illuminate\Database\Eloquent\Model;

class MaintenanceTemperatureLog extends Model
{
  protected $table = 'maintenance_temperature_logs';

  protected $fillable = [
    'tanggal','machine_id','mesin_kode','motor','suhu','pic'
  ];

  protected $casts = [
    'tanggal' => 'date',
    'suhu' => 'decimal:1',
  ];
}
