<?php

namespace App\Models\Teknisi;

use Illuminate\Database\Eloquent\Model;

class TroubleshootingLog extends Model
{
  protected $table = 'teknisi_troubleshooting_logs';

  protected $fillable = [
    'tanggal','mesin_id','permasalahan','perbaikan','pic','sparepart','created_by'
  ];

  protected $casts = [
    'tanggal' => 'date',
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
