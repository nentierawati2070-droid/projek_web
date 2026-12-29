<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * - settings        : pengaturan situs (kunci -> nilai) yang bisa diubah dari dashboard
 * - jadwal_sholat   : koreksi jadwal sholat per tanggal (override manual)
 * - pengumuman      : teks berjalan di bilah atas
 * Idempotent: aman dijalankan ulang.
 */
return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->longText('value')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('jadwal_sholat')) {
            Schema::create('jadwal_sholat', function (Blueprint $table) {
                $table->id();
                $table->date('tanggal')->unique();
                foreach (['imsak', 'subuh', 'terbit', 'dzuhur', 'ashar', 'maghrib', 'isya'] as $waktu) {
                    $table->string($waktu, 5)->nullable();
                }
                $table->string('sumber', 10)->default('manual');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pengumuman')) {
            Schema::create('pengumuman', function (Blueprint $table) {
                $table->id();
                $table->string('text', 255);
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->dateTime('starts_at')->nullable();
                $table->dateTime('ends_at')->nullable();
                $table->timestamps();
            });

            // Isi awal: teks yang sebelumnya tertulis tetap di kode, sekarang bisa diedit dari admin
            foreach ([
                'بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم',
                'Menata ilmu, menguatkan iman, membangun peradaban',
                'Selamat datang di Portal Resmi Islamic School Center Tahun 2026',
                'Mari tingkatkan amal dan ibadah kita setiap hari',
            ] as $i => $text) {
                DB::table('pengumuman')->insert([
                    'text' => $text, 'is_active' => true, 'sort_order' => $i + 1,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
        Schema::dropIfExists('jadwal_sholat');
        Schema::dropIfExists('settings');
    }
};
