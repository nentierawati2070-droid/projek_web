<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KehadiranSiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'kegiatan_id',
        'nisn',
        'nama_siswa',
        'kelas',
        'jurusan',
        'status',
        'responded_at',
    ];

    /**
     * Relasi balik ke model Kegiatan
     */
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}
