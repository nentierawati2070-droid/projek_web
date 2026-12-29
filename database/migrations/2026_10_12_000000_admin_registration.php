<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Pendaftaran admin: kolom username (unik) dan approved_at (kosong = menunggu persetujuan).
 * Admin yang sudah ada otomatis dianggap disetujui dan diberi username dari email-nya.
 * Backfill hanya berjalan saat kolom baru ditambahkan, sehingga aman dijalankan ulang.
 */
return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('admins')) {
            return;
        }

        $addedApproved = ! Schema::hasColumn('admins', 'approved_at');
        $addedUsername = ! Schema::hasColumn('admins', 'username');

        Schema::table('admins', function (Blueprint $table) use ($addedApproved, $addedUsername) {
            if ($addedUsername) {
                $table->string('username', 40)->nullable()->unique();
            }

            if ($addedApproved) {
                $table->timestamp('approved_at')->nullable();
            }
        });

        if ($addedApproved) {
            DB::table('admins')->whereNull('approved_at')->update(['approved_at' => now()]);
        }

        if ($addedUsername) {
            $taken = [];

            foreach (DB::table('admins')->orderBy('id')->get(['id', 'email']) as $row) {
                $base = Str::lower(preg_replace('/[^a-z0-9._]/i', '', Str::before((string) $row->email, '@'))) ?: 'admin';
                $base = Str::limit($base, 30, '');
                $name = $base;
                $i = 1;

                while (in_array($name, $taken, true)) {
                    $name = $base . ++$i;
                }

                $taken[] = $name;
                DB::table('admins')->where('id', $row->id)->update(['username' => $name]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('admins')) {
            Schema::table('admins', function (Blueprint $table) {
                if (Schema::hasColumn('admins', 'username')) {
                    $table->dropUnique(['username']); // indeks harus dilepas dulu (SQLite)
                }

                foreach (['username', 'approved_at'] as $column) {
                    if (Schema::hasColumn('admins', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
