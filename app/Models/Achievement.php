<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class Achievement extends Model
{
    protected $fillable = ['title', 'category', 'level', 'year', 'month', 'description', 'is_featured', 'photo'];

    protected $casts = [
        'is_featured' => 'boolean',
        'year'        => 'integer',
        'month'       => 'integer',
    ];

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeLatest4(Builder $query): Builder
    {
        return $query->orderByDesc('year')->orderByDesc('month')->limit(4);
    }

    /**
     * Return a human-readable date string like "15 Nov 2024"
     */
    public function getDateLabelAttribute(): string
    {
        $bulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        return ($bulan[$this->month] ?? '') . ' ' . $this->year;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->photo) return null;
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        return $disk->url($this->photo);
    }
}
