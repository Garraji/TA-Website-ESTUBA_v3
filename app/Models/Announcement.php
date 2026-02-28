<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['is_active', 'text', 'link', 'label', 'type'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the single active announcement (or a default inactive one).
     */
    public static function getActive(): self
    {
        return static::where('is_active', true)->first()
            ?? new static(['is_active' => false, 'text' => '', 'link' => '#', 'label' => '', 'type' => 'info']);
    }
}
