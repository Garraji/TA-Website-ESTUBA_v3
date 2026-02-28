<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ContactMessage extends Model
{
    protected $fillable = ['nama', 'email', 'telepon', 'subjek', 'pesan', 'is_read'];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }

    // ── Alias accessors (views use English names, DB uses Indonesian) ────────

    public function getNameAttribute(): string
    {
        return $this->nama ?? '';
    }

    public function getSubjectAttribute(): string
    {
        return $this->subjek ?? '';
    }

    public function getMessageAttribute(): string
    {
        return $this->pesan ?? '';
    }

    public function getPhoneAttribute(): ?string
    {
        return $this->telepon;
    }

    // ── Label helper ─────────────────────────────────────────────────────────

    public function getSubjekLabelAttribute(): string
    {
        return match ($this->subjek) {
            'pendaftaran' => 'Pendaftaran',
            'pertanyaan'  => 'Pertanyaan Umum',
            'keluhan'     => 'Keluhan',
            'lainnya'     => 'Lainnya',
            default       => ucfirst($this->subjek ?? ''),
        };
    }

    public function getSubjectLabelAttribute(): string
    {
        return $this->getSubjekLabelAttribute();
    }
}
