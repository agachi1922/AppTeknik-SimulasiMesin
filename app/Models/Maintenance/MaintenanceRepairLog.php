<?php

namespace App\Models\Maintenance;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRepairLog extends Model
{
  protected $table = 'maintenance_repair_logs';

  protected $fillable = [
    'tanggal','shift','mesin_id',
    'permasalahan','perbaikan',
    'pic','sparepart',
    'is_breakdown','downtime_start','downtime_end','downtime_minutes',
    'catatan','created_by'
  ];

  protected $casts = [
    'tanggal' => 'date',
    'is_breakdown' => 'boolean',
    'downtime_start' => 'datetime',
    'downtime_end' => 'datetime',
  ];

  public function mesin()
  {
    return $this->belongsTo(\App\Models\Machine::class, 'mesin_id');
  }

  public function creator()
  {
    return $this->belongsTo(\App\Models\User::class, 'created_by');
  }
}
