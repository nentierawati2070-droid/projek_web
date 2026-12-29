<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 1. Waktu sholat yang bisa diatur admin (tabel `aplikasi`).
 * 2. Kegiatan FDI / eskul dengan tanggal & jam (tabel `eskul_kegiatan`).
 * Aman dijalankan ulang.
 */
return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('aplikasi')) {
            Schema::table('aplikasi', function (Blueprint $table) {
                if (! Schema::hasColumn('aplikasi', 'prayer_times')) {
                    $table->json('prayer_times')->nullable();
                }

                if (! Schema::hasColumn('aplikasi', 'prayer_reminder')) {
                    $table->boolean('prayer_reminder')->default(true);
                }
            });
        }

        if (! Schema::hasTable('eskul_kegiatan')) {
            Schema::create('eskul_kegiatan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('eskul_id')->nullable()->constrained('eskul')->nullOnDelete();
                $table->string('title');
                $table->string('location')->nullable();
                $table->dateTime('event_at')->nullable()->index();
                $table->longText('description')->nullable();
                $table->string('image')->nullable();
                $table->json('images')->nullable();
                $table->boolean('is_published')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('eskul_kegiatan');

        if (Schema::hasTable('aplikasi')) {
            Schema::table('aplikasi', function (Blueprint $table) {
                foreach (['prayer_times', 'prayer_reminder'] as $column) {
                    if (Schema::hasColumn('aplikasi', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
