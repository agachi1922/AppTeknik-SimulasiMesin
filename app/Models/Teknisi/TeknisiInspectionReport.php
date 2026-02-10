<?php

namespace App\Models\Teknisi;

use Illuminate\Database\Eloquent\Model;

class TeknisiInspectionReport extends Model
{
  protected $table = 'teknisi_inspection_reports';

  protected $fillable = [
    'tanggal','shift','mesin_id','produk','bahan','pic','inject_blowing_no','ct','catatan','created_by'
  ];

  protected $casts = [
    'tanggal' => 'date',
  ];

  public function rows()
  {
    return $this->hasMany(TeknisiInspectionRow::class, 'report_id')->orderBy('jam');
  }

  public function mesin()
  {
    return $this->belongsTo(\App\Models\Machine::class, 'mesin_id');
  }

  public function creator()
  {
    return $this->belongsTo(\App\Models\User::class, 'created_by');
  }

}
