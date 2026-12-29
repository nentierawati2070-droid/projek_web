<?php

namespace App\Models;

use App\Models\Concerns\HasPublication;
use App\Models\Concerns\HasImages;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasImages, HasPublication;

    protected $table = 'kegiatan';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'event_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke Kehadiran Siswa
     */
    public function kehadirans()
    {
        return $this->hasMany(KehadiranSiswa::class);
    }
}
