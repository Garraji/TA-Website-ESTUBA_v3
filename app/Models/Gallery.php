<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'cover_image', 'description', 'date', 'is_published'];

    protected $casts = [
        'is_published' => 'boolean',
        'date'         => 'date',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class)->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Auto-generate a unique slug from title.
     */
    public static function generateSlug(string $title, ?int $exceptId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $count = 1;
        while (
            static::where('slug', $slug)
                ->when($exceptId, fn($q) => $q->where('id', '!=', $exceptId))
                ->exists()
        ) {
            $slug = $original . '-' . $count++;
        }
        return $slug;
    }

    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_image) {
            return str_starts_with($this->cover_image, 'http') ? $this->cover_image : asset('storage/' . $this->cover_image);
        }

        $firstPhoto = $this->relationLoaded('photos')
            ? $this->photos->first()
            : $this->photos()->orderBy('sort_order')->first();

        if ($firstPhoto && $firstPhoto->src_url) {
            return $firstPhoto->src_url;
        }

        return 'https://picsum.photos/640/400?random=' . $this->id;
    }

    // Alias used in admin views
    public function getCoverImageUrlAttribute(): string
    {
        return $this->getCoverUrlAttribute();
    }

    public function getFormattedDateAttribute(): string
    {
        if (!$this->date) return '';
        $bulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $m = (int) $this->date->format('n');
        return $this->date->format('d') . ' ' . ($bulan[$m] ?? '') . ' ' . $this->date->format('Y');
    }
}
