<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Wawasan, Artikel, Berita
        foreach (['wawasan', 'artikel', 'berita'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category')->nullable()->index();
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');

                if ($name === 'artikel') $table->string('author')->nullable();
                $table->text('excerpt')->nullable();
                $table->longText('body');

                // --- UBAH JADI JSON ---
                $table->json('images')->nullable();

                $table->boolean('is_published')->default(false)->index();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }

        // 2. Kegiatan
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->nullable()->index();
            $table->text('excerpt')->nullable();
            $table->longText('body');
            $table->string('location')->nullable();
            $table->dateTime('event_at')->nullable();

            // --- UBAH JADI JSON ---
            $table->json('images')->nullable();

            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        // 3. Galeri
        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->string('category')->nullable()->index();
            $table->text('description')->nullable();

            // --- UBAH JADI JSON ---
            $table->json('images')->nullable();

            $table->date('taken_at')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        // 4. Agenda
        Schema::create('agenda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->dateTime('start_at');
            $table->dateTime('end_at')->nullable();

            // --- UBAH JADI JSON ---
            $table->json('images')->nullable();

            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        // 5. Eskul
        Schema::create('eskul', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->string('schedule')->nullable();
            $table->string('coach')->nullable();
            $table->longText('programs')->nullable();

            // --- UBAH JADI JSON ---
            $table->json('images')->nullable();

            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        // 6. Profil (Biasanya hero image tetap 1, tapi kalau mau banyak bisa diubah ke json juga)
        Schema::create('profil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->longText('about')->nullable();
            $table->longText('vision')->nullable();
            $table->longText('mission')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('hero_image')->nullable(); // Profil umumnya cukup 1, tapi bisa diubah json jika diperlukan
            $table->timestamps();
        });

        // 7. Aplikasi
        Schema::create('aplikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('name')->default('PRAYTIME');
            $table->string('tagline')->nullable();
            $table->longText('description')->nullable();
            $table->string('download_url')->nullable();
            $table->string('version')->nullable();

            // --- UBAH JADI JSON ---
            $table->json('images')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 8. Pesan (Biasanya tidak butuh foto, dikosongkan saja)
        Schema::create('pesan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject');
            $table->longText('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['pesan', 'aplikasi', 'profil', 'eskul', 'agenda', 'galeri', 'kegiatan', 'berita', 'artikel', 'wawasan'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
