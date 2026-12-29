<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use Illuminate\Database\Eloquent\Model;

/** Konten halaman "Tentang FDI": cerita, visi, misi, dan foto (satu baris). */
class FdiProfil extends Model
{
    use HasImages;

    protected $table = 'fdi_profil';

    protected $guarded = ['id'];

    public static function current(): self
    {
        return static::first() ?? static::create(['headline' => 'Forum Dakwah Islam (FDI)']);
    }
}
