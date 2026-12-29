<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * - image_captions : keterangan per foto (JSON path => teks) di semua tabel yang punya `images`
 * - admins.photo   : foto profil admin
 * - fdi_profil     : konten "Tentang FDI" (cerita, visi, misi, foto) — satu baris
 * Idempotent.
 */
return new class extends Migration {
    private array $tables = ['wawasan', 'artikel', 'kegiatan', 'berita', 'galeri', 'agenda', 'eskul', 'eskul_kegiatan', 'staf', 'profil', 'aplikasi'];

    public function up(): void
    {
        foreach ($this->tables as $name) {
            if (Schema::hasTable($name) && ! Schema::hasColumn($name, 'image_captions')) {
                Schema::table($name, fn (Blueprint $t) => $t->json('image_captions')->nullable());
            }
        }

        if (Schema::hasTable('admins') && ! Schema::hasColumn('admins', 'photo')) {
            Schema::table('admins', fn (Blueprint $t) => $t->string('photo')->nullable());
        }

        if (! Schema::hasTable('fdi_profil')) {
            Schema::create('fdi_profil', function (Blueprint $t) {
                $t->id();
                $t->string('headline')->nullable();
                $t->text('summary')->nullable();
                $t->longText('body')->nullable();
                $t->text('vision')->nullable();
                $t->text('mission')->nullable();
                $t->string('image')->nullable();
                $t->json('images')->nullable();
                $t->json('image_captions')->nullable();
                $t->timestamps();
            });

            \Illuminate\Support\Facades\DB::table('fdi_profil')->insert([
                'headline' => 'Forum Dakwah Islam (FDI)',
                'summary' => 'Wadah siswa untuk belajar, berorganisasi, dan berdakwah dengan santun di lingkungan sekolah.',
                'body' => "FDI adalah komunitas siswa yang menghidupkan nilai-nilai Islam lewat kegiatan nyata: kajian rutin, tahsin dan tahfidz, bakti sosial, serta pelatihan kepemimpinan.\n\nDi FDI, setiap anggota belajar memimpin, berbicara di depan umum, dan bekerja sama dalam suasana ukhuwah yang hangat. Kegiatan dirancang ramah, relevan, dan berorientasi pada akhlak.\n\nSemua siswa boleh bergabung. Pembina dan pengurus mendampingi agar setiap kegiatan bermanfaat bagi sekolah dan masyarakat sekitar.",
                'vision' => 'Menjadi komunitas pelajar yang berilmu, berakhlak mulia, dan memberi manfaat bagi sesama.',
                'mission' => "Menguatkan pemahaman Islam yang benar dan mudah diamalkan.\nMembiasakan ibadah dan akhlak mulia dalam keseharian.\nMenumbuhkan kepemimpinan dan kepedulian sosial.",
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('fdi_profil');

        if (Schema::hasTable('admins') && Schema::hasColumn('admins', 'photo')) {
            Schema::table('admins', fn (Blueprint $t) => $t->dropColumn('photo'));
        }

        foreach ($this->tables as $name) {
            if (Schema::hasTable($name) && Schema::hasColumn($name, 'image_captions')) {
                Schema::table($name, fn (Blueprint $t) => $t->dropColumn('image_captions'));
            }
        }
    }
};
