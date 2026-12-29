<?php

namespace App\Support;

use App\Models\Aplikasi;
use App\Models\JadwalSholat;
use Illuminate\Support\Carbon;

/** Jadwal sholat per tanggal: perhitungan lokal (otomatis) atau jam manual, plus koreksi per hari. */
class PrayerSchedule
{
    public const KEYS = ['imsak', 'subuh', 'terbit', 'dzuhur', 'ashar', 'maghrib', 'isya'];

    public const NAMES = [
        'imsak' => 'Imsak', 'subuh' => 'Subuh', 'terbit' => 'Terbit', 'dzuhur' => 'Dzuhur',
        'ashar' => 'Ashar', 'maghrib' => 'Maghrib', 'isya' => 'Isya',
    ];

    /** Ihtiyat bawaan (menit) ala Kemenag RI. */
    public const DEFAULT_ADJUST = ['imsak' => 2, 'subuh' => 2, 'terbit' => -2, 'dzuhur' => 2, 'ashar' => 2, 'maghrib' => 2, 'isya' => 2];

    public static function settings(): array
    {
        return [
            'mode' => in_array(Settings::get('prayer.mode'), ['otomatis', 'manual'], true) ? Settings::get('prayer.mode') : 'otomatis',
            'city' => (string) Settings::get('prayer.city', 'Jakarta'),
            'lat' => (float) Settings::get('prayer.lat', -6.2088),
            'lng' => (float) Settings::get('prayer.lng', 106.8456),
            'method' => array_key_exists(Settings::get('prayer.method'), PrayerCalculator::METHODS) ? Settings::get('prayer.method') : 'kemenag',
            'alert' => max(1, min(120, (int) Settings::get('prayer.alert_minutes', 30))),
            'adjust' => array_merge(self::DEFAULT_ADJUST, array_map('intval', Settings::json('prayer.adjust'))),
        ];
    }

    /** Hasil perhitungan lokal untuk tanggal itu (belum ada koreksi per hari). */
    public static function calculated(Carbon $date, ?array $s = null): array
    {
        $s ??= self::settings();
        $hours = PrayerCalculator::hours($date->copy()->startOfDay(), $s['lat'], $s['lng'], $s['method']);

        $out = [];
        foreach (self::KEYS as $key) {
            $out[$key] = PrayerCalculator::format($hours[$key], $s['adjust'][$key] ?? 0);
        }

        return $out;
    }

    /** Jadwal final: mode otomatis/manual, lalu koreksi per hari menimpa. */
    public static function forDate(Carbon $date): array
    {
        $s = self::settings();
        $times = self::calculated($date, $s);

        if ($s['mode'] === 'manual') {
            $times = array_merge($times, Aplikasi::manualTimes());
        }

        $override = JadwalSholat::whereDate('tanggal', $date->toDateString())->first();

        if ($override) {
            foreach (self::KEYS as $key) {
                if (filled($override->{$key})) {
                    $times[$key] = substr($override->{$key}, 0, 5);
                }
            }
        }

        return $times;
    }
}
