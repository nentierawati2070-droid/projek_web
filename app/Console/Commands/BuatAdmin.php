<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class BuatAdmin extends Command
{
    protected $signature = 'admin:buat {email : Email login} {--name=Administrator : Nama tampilan} {--utama : Jadikan admin utama (satu-satunya yang boleh menghapus data admin)} {--username= : Username (bawaan: bagian email sebelum @)} {--password= : Kata sandi (kosongkan untuk diminta lewat prompt)}';

    protected $description = 'Membuat (atau memperbarui kata sandi) akun admin di tabel admins';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $password = $this->option('password') ?: $this->secret('Kata sandi (minimal 8 karakter)');

        $validator = Validator::make(
            ['email' => $email, 'password' => $password],
            ['email' => 'required|email', 'password' => 'required|string|min:8'],
            ['password.min' => 'Kata sandi minimal 8 karakter.']
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $admin = Admin::updateOrCreate(
            ['email' => $email],
            [
                'name' => $this->option('name'),
                'username' => $this->option('username') ?: \Illuminate\Support\Str::lower(preg_replace('/[^a-z0-9._]/i', '', \Illuminate\Support\Str::before($email, '@'))),
                'password' => Hash::make($password),
                'approved_at' => now(),
            ]
        );

        if ($this->option('utama')) {
            Admin::where('is_main', true)->update(['is_main' => false]);
            $admin->forceFill(['is_main' => true])->save();
            $this->info('Admin utama sekarang: ' . $admin->email);
        }

        $this->info(($admin->wasRecentlyCreated ? 'Admin dibuat: ' : 'Kata sandi admin diperbarui: ') . $admin->email);

        return self::SUCCESS;
    }
}
