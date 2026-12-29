<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** Akun pengelola situs. Semua baris di tabel `admins` adalah admin. */
class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admins';

    protected $fillable = ['name', 'username', 'email', 'password', 'photo', 'approved_at', 'is_main'];

    /** URL foto profil (null bila belum ada). */
    public function photoUrl(): ?string
    {
        return $this->photo ? \Illuminate\Support\Facades\Storage::url($this->photo) : null;
    }

    /** Admin utama: satu-satunya yang boleh mengelola admin lain dan menghapus data admin. */
    public function isMain(): bool
    {
        return (bool) $this->is_main;
    }

    public function isApproved(): bool
    {
        return $this->approved_at !== null;
    }

    public function scopeApproved($query)
    {
        return $query->whereNotNull('approved_at');
    }

    public function scopePending($query)
    {
        return $query->whereNull('approved_at');
    }

    public function initial(): string
    {
        return \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($this->name ?: 'A', 0, 1));
    }

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'is_main' => 'boolean',
            'password' => 'hashed',
        ];
    }
}
