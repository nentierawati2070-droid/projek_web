<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Koreksi manual jadwal sholat untuk satu tanggal (menimpa hasil perhitungan). */
class JadwalSholat extends Model
{
    protected $table = 'jadwal_sholat';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }
}
