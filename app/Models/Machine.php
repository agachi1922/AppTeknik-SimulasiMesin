<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    use HasFactory;

    protected $fillable = ['kode','nama','lokasi','spesifikasi','is_active'];
    // ✅ RELATION HARUS DI DALAM CLASS
    public function productions()
    {
        return $this->hasMany(\App\Models\Production::class);
    }
}
