<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RfidCard extends Model
{
    protected $fillable = [
        'uid',
        'owner_name',
        'role',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function normalizeUid(string $uid): string
    {
        $uid = strtoupper(trim($uid));
        return preg_replace('/[^0-9A-F]/', '', $uid);
    }

    protected static function booted(): void
    {
        static::saving(function ($model) {
            $model->uid = self::normalizeUid($model->uid);
        });
    }
}
