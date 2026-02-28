<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Teacher extends Model
{
    protected $fillable = ['name', 'subject', 'education', 'experience', 'photo', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getPhotoUrlAttribute(): string
    {
        if (!$this->photo) {
            return 'https://picsum.photos/200/200?random=' . $this->id;
        }
        return str_starts_with($this->photo, 'http') ? $this->photo : asset('storage/' . $this->photo);
    }
}
