<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Banyak foto per data:
 *  - kolom `images`  (JSON)  = semua foto
 *  - kolom `image` / `hero_image` (string) = foto sampul (foto pertama), tetap dipakai halaman publik
 * Idempotent: aman dijalankan ulang.
 */
return new class extends Migration {
    /** tabel => kolom sampul */
    private array $tables = [
        'wawasan'  => 'image',
        'artikel'  => 'image',
        'berita'   => 'image',
        'kegiatan' => 'image',
        'galeri'   => 'image',
        'agenda'   => 'image',
        'eskul'    => 'image',
        'staf'     => 'image',
        'aplikasi' => 'image',
        'profil'   => 'hero_image',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table => $cover) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            if (! Schema::hasColumn($table, $cover)) {
                Schema::table($table, fn (Blueprint $t) => $t->string($cover)->nullable());
            }

            if (! Schema::hasColumn($table, 'images')) {
                Schema::table($table, fn (Blueprint $t) => $t->json('images')->nullable());
            }

            // Data lama (satu foto) -> jadi isi awal `images`
            DB::table($table)
                ->whereNotNull($cover)
                ->whereNull('images')
                ->get(['id', $cover])
                ->each(function ($row) use ($table, $cover) {
                    DB::table($table)->where('id', $row->id)->update([
                        'images' => json_encode([$row->{$cover}]),
                    ]);
                });
        }
    }

    public function down(): void
    {
        //
    }
};
