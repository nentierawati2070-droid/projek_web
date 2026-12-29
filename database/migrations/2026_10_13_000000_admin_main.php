<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Admin utama: satu-satunya yang boleh menghapus data admin.
 * Bila belum ada admin utama, admin pertama (id terkecil yang sudah disetujui) dijadikan admin utama.
 * Aman dijalankan ulang.
 */
return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('admins')) {
            return;
        }

        if (! Schema::hasColumn('admins', 'is_main')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->boolean('is_main')->default(false);
            });
        }

        if (! DB::table('admins')->where('is_main', true)->exists()) {
            $first = DB::table('admins')->whereNotNull('approved_at')->orderBy('id')->first()
                ?? DB::table('admins')->orderBy('id')->first();

            if ($first) {
                DB::table('admins')->where('id', $first->id)->update(['is_main' => true]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('admins') && Schema::hasColumn('admins', 'is_main')) {
            Schema::table('admins', fn (Blueprint $table) => $table->dropColumn('is_main'));
        }
    }
};
