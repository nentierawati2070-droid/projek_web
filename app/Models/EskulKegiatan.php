<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasPublication;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EskulKegiatan extends Model
{
    use HasImages, HasPublication;

    protected $table = 'eskul_kegiatan';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'event_at' => 'datetime',
        ];
    }

    public function eskul(): BelongsTo
    {
        return $this->belongsTo(Eskul::class, 'eskul_id');
    }

    /** Kegiatan yang belum lewat (hari ini masih dihitung), terdekat lebih dulu. */
    public function scopeUpcoming($query)
    {
        return $query->whereNotNull('event_at')
            ->where('event_at', '>=', now()->startOfDay())
            ->orderBy('event_at');
    }

    public function scopePast($query)
    {
        return $query->whereNotNull('event_at')
            ->where('event_at', '<', now()->startOfDay())
            ->orderByDesc('event_at');
    }
}
