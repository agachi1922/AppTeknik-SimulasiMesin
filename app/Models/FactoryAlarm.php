<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FactoryAlarm extends Model
{
    protected $fillable = [
        'factory_machine_id',
        'status',
        'handled_by_role',
        'opened_at',
        'in_progress_at',
        'closed_at',
        'note'
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'in_progress_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function machine(): BelongsTo
    {
        return $this->belongsTo(FactoryMachine::class);
    }
}
