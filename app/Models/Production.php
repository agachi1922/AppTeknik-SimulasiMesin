<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $fillable = [
        'machine_id',
        'nama_produk',
        'warna_produk',
        'berat_produk',
        'bahan',
        'keterangan',
        'issue_status',
        'issue_resolved_at',
    ];

    public function machine()
    {
        return $this->belongsTo(\App\Models\Machine::class);
    }

}
