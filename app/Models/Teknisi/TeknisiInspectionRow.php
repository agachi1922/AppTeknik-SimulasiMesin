<?php

namespace App\Models\Teknisi;

use Illuminate\Database\Eloquent\Model;

class TeknisiInspectionRow extends Model
{
  protected $table = 'teknisi_inspection_rows';

  protected $fillable = [
    'report_id','jam',
    'mould_t1','mould_t2','mould_t3','mould_t4',
    'barrel_t5','barrel_t6','barrel_t7','barrel_t8',
    'speed','press',
    'time_inject','time_cool','time_ct',
    'produksi'
  ];

  protected $casts = [
    'jam' => 'datetime:H:i', // optional, kalau bikin ribet bisa hapus
  ];

  public function report()
  {
    return $this->belongsTo(TeknisiInspectionReport::class, 'report_id');
  }
}
