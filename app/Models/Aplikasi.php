<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Support\PrayerSchedule;
use App\Support\ServerClock;
use Illuminate\Database\Eloquent\Model;

class Aplikasi extends Model
{
    use HasImages;

    protected $table = 'aplikasi';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'prayer_times' => 'array',
            'prayer_reminder' => 'boolean',
        ];
    }

    /** Nama tampil tiap waktu sholat (urutan = urutan harian). */
    public const PRAYERS = [
        'subuh' => 'Subuh',
        'dzuhur' => 'Dzuhur',
        'ashar' => 'Ashar',
        'maghrib' => 'Maghrib',
        'isya' => 'Isya',
    ];

    public const DEFAULT_TIMES = [
        'subuh' => '04:36',
        'dzuhur' => '11:58',
        'ashar' => '15:15',
        'maghrib' => '18:04',
        'isya' => '19:14',
    ];

    /** Waktu sholat manual (dipakai bila mode = manual atau perhitungan gagal). */
    public static function manualTimes(): array
    {
        try {
            $saved = static::first()?->prayer_times;
            $saved = is_array($saved) ? array_filter($saved, fn ($v) => filled($v)) : [];
        } catch (\Throwable $e) {
            $saved = [];
        }

        $times = [];
        foreach (self::DEFAULT_TIMES as $key => $default) {
            $times[$key] = substr((string) ($saved[$key] ?? $default), 0, 5);
        }

        return $times;
    }

    /** Nama sholat untuk satu tanggal: pada hari Jumat, Dzuhur tampil "Jumat". */
    public static function labelsFor(\Illuminate\Support\Carbon $date): array
    {
        $labels = self::PRAYERS;

        if ($date->isFriday()) {
            $labels['dzuhur'] = 'Jumat';
        }

        return $labels;
    }

    /** Jadwal hari ini & besok (zona waktu server) + status pengingat. Aman walau tabel belum ada. */
    public static function prayerConfig(): array
    {
        $today = ServerClock::now();
        $tomorrow = $today->copy()->addDay();
        $five = fn (array $t) => array_intersect_key($t, self::PRAYERS);

        try {
            $todayAll = PrayerSchedule::forDate($today);
            $tomorrowAll = PrayerSchedule::forDate($tomorrow);
            $app = static::first();
            $enabled = $app ? (bool) ($app->prayer_reminder ?? true) : true;
        } catch (\Throwable $e) {
            $todayAll = $tomorrowAll = self::DEFAULT_TIMES;
            $enabled = true;
        }

        return [
            'times' => $five($todayAll),
            'tomorrow' => $five($tomorrowAll),
            'extra' => array_intersect_key($todayAll, ['imsak' => 1, 'terbit' => 1]),
            'labels' => self::labelsFor($today),
            'labelsTomorrow' => self::labelsFor($tomorrow),
            'enabled' => $enabled,
            'alertMinutes' => PrayerSchedule::settings()['alert'],
        ];
    }

    /** Sholat berikutnya: [kunci, nama, jam, apakahBesok]. Setelah Isya = Subuh besok. */
    public static function nextPrayer(?array $config = null): array
    {
        $config ??= self::prayerConfig();
        $now = ServerClock::now()->format('H:i');

        foreach (self::PRAYERS as $key => $label) {
            if (($config['times'][$key] ?? '99:99') > $now) {
                return [$key, $config['labels'][$key] ?? $label, $config['times'][$key], false];
            }
        }

        return ['subuh', $config['labelsTomorrow']['subuh'] ?? 'Subuh', $config['tomorrow']['subuh'], true];
    }
}
