<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel `users` -> `admins` (situs ini hanya punya akun pengelola).
 * - Baris dengan is_admin = false TIDAK dijadikan admin: disalin ke `users_archive`, lalu dikeluarkan.
 * - Kolom `is_admin` dihapus. Aman dijalankan ulang.
 */
return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('users') && ! Schema::hasTable('admins')) {
            if (Schema::hasColumn('users', 'is_admin')) {
                $notAdmin = DB::table('users')->where('is_admin', false)->get();

                if ($notAdmin->isNotEmpty()) {
                    if (! Schema::hasTable('users_archive')) {
                        Schema::create('users_archive', function (Blueprint $table) {
                            $table->id();
                            $table->unsignedBigInteger('original_id')->nullable();
                            $table->string('name');
                            $table->string('email');
                            $table->string('password');
                            $table->timestamp('created_at')->nullable();
                            $table->timestamp('archived_at')->nullable();
                        });
                    }

                    foreach ($notAdmin as $row) {
                        DB::table('users_archive')->insert([
                            'original_id' => $row->id,
                            'name' => $row->name,
                            'email' => $row->email,
                            'password' => $row->password,
                            'created_at' => $row->created_at,
                            'archived_at' => now(),
                        ]);
                    }

                    DB::table('users')->where('is_admin', false)->delete();

                    Log::warning('Migrasi admins: ' . $notAdmin->count() . ' akun non-admin dipindahkan ke tabel users_archive (tidak dijadikan admin).');
                }
            }

            Schema::rename('users', 'admins');
        }

        if (Schema::hasTable('admins') && Schema::hasColumn('admins', 'is_admin')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->dropColumn('is_admin');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('admins') && ! Schema::hasTable('users')) {
            Schema::table('admins', function (Blueprint $table) {
                if (! Schema::hasColumn('admins', 'is_admin')) {
                    $table->boolean('is_admin')->default(true);
                }
            });

            Schema::rename('admins', 'users');
        }
    }
};
