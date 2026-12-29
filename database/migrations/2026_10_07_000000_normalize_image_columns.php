<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Kode aplikasi (controller, view publik, seeder, model Staf) memakai satu kolom `image` (string),
 * sedangkan migrasi awal membuat `images` (JSON). Migrasi ini menyamakan skema, idempotent & aman dijalankan ulang.
 */
return new class extends Migration {
    private array $tables = ['wawasan', 'artikel', 'berita', 'kegiatan', 'galeri', 'agenda', 'eskul', 'aplikasi'];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            if (! Schema::hasColumn($table, 'image')) {
                Schema::table($table, fn (Blueprint $t) => $t->string('image')->nullable());
            }

            if (Schema::hasColumn($table, 'images')) {
                foreach (DB::table($table)->whereNotNull('images')->get(['id', 'images']) as $row) {
                    $list = json_decode($row->images, true);
                    $first = is_array($list) ? ($list[0] ?? null) : null;
                    if ($first) {
                        DB::table($table)->where('id', $row->id)->update(['image' => $first]);
                    }
                }

                Schema::table($table, fn (Blueprint $t) => $t->dropColumn('images'));
            }
        }

        // Kolom lain yang dipakai seeder/form tetapi hilang di skema lama
        if (Schema::hasTable('artikel') && ! Schema::hasColumn('artikel', 'author')) {
            Schema::table('artikel', fn (Blueprint $t) => $t->string('author')->nullable());
        }
    }

    public function down(): void
    {
        //
    }
};
