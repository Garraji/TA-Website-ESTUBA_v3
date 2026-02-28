<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryPhoto extends Model
{
    protected $fillable = ['gallery_id', 'src', 'caption', 'sort_order'];

    public function gallery(): BelongsTo
    {
        return $this->belongsTo(Gallery::class);
    }

    public function getSrcUrlAttribute(): string
    {
        if (!$this->src) {
            return 'https://picsum.photos/800/600?random=' . $this->id;
        }
        return str_starts_with($this->src, 'http') ? $this->src : asset('storage/' . $this->src);
    }
}
