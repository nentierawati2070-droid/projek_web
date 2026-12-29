<?php

namespace App\Support;

use App\Models\Aplikasi;
use Illuminate\Support\Carbon;

/** Satu-satunya sumber waktu: jam server dalam zona waktu pilihan admin (WIB/WITA/WIT). */
class ServerClock
{
    public const ZONES = [
        'Asia/Jakarta' => 'WIB',
        'Asia/Makassar' => 'WITA',
        'Asia/Jayapura' => 'WIT',
    ];

    public static function timezone(): string
    {
        $tz = Settings::get('site.timezone');

        return isset(self::ZONES[$tz]) ? $tz : 'Asia/Jakarta';
    }

    /** "WIB" / "WITA" / "WIT". */
    public static function label(?string $tz = null): string
    {
        $tz ??= self::timezone();

        return self::ZONES[$tz] ?? Carbon::now($tz)->format('T');
    }

    public static function now(): Carbon
    {
        return Carbon::now(self::timezone());
    }

    public static function nowMs(): int
    {
        return (int) round(microtime(true) * 1000);
    }

    /** Data yang dikirim ke bilah atas, dashboard, dan /api/waktu. */
    public static function payload(): array
    {
        $now = self::now();
        $tomorrow = $now->copy()->addDay();
        $config = Aplikasi::prayerConfig();

        return [
            'now' => self::nowMs(),
            'tz' => self::timezone(),
            'label' => self::label(),
            'date' => $now->toDateString(),
            'dateLabel' => $now->translatedFormat('l, d F Y'),
            'tomorrowDate' => $tomorrow->toDateString(),
            'times' => $config['times'],
            'tomorrow' => $config['tomorrow'],
            'labels' => $config['labels'],
            'labelsTomorrow' => $config['labelsTomorrow'],
            'enabled' => $config['enabled'],
            'alertMinutes' => $config['alertMinutes'],
        ];
    }
}
