<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/** Pengaturan situs (tabel `settings`) — satu query per request, aman bila tabel belum ada. */
class Settings
{
    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            try {
                self::$cache = DB::table('settings')->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                self::$cache = [];
            }
        }

        return self::$cache;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::all()[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }

    public static function json(string $key, array $default = []): array
    {
        $decoded = json_decode((string) self::get($key, ''), true);

        return is_array($decoded) ? $decoded : $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $value = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value;

        DB::table('settings')->updateOrInsert(
            ['key' => $key],
            ['value' => $value === null ? null : (string) $value, 'updated_at' => now(), 'created_at' => now()]
        );

        self::$cache = null;
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            self::set($key, $value);
        }
    }

    public static function flush(): void
    {
        self::$cache = null;
    }
}
