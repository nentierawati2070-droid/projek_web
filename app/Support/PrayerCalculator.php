<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Perhitungan waktu sholat astronomis lokal (tanpa API), mengikuti algoritma PrayTimes.
 * Sudut default = Kemenag RI: Subuh 20°, Isya 18°, Ashar mazhab Syafi'i (bayangan 1x).
 */
class PrayerCalculator
{
    public const METHODS = [
        'kemenag' => ['label' => 'Kemenag RI (Subuh 20°, Isya 18°)', 'fajr' => 20, 'isha' => 18],
        'mwl' => ['label' => 'Muslim World League (Subuh 18°, Isya 17°)', 'fajr' => 18, 'isha' => 17],
        'umm' => ['label' => 'Umm al-Qura (Subuh 18,5°, Isya 90 mnt setelah Maghrib)', 'fajr' => 18.5, 'isha' => 'umm'],
    ];

    /** @return array<string,float> jam desimal lokal untuk imsak, subuh, terbit, dzuhur, ashar, maghrib, isya */
    public static function hours(Carbon $date, float $lat, float $lng, string $method = 'kemenag'): array
    {
        $m = self::METHODS[$method] ?? self::METHODS['kemenag'];
        $tz = $date->getOffset() / 3600;
        $jd = self::julian($date->year, $date->month, $date->day) - $lng / (15 * 24);

        $t = ['fajr' => 5, 'sunrise' => 6, 'dhuhr' => 12, 'asr' => 13, 'sunset' => 18, 'isha' => 18];
        $portion = fn (array $x) => array_map(fn ($v) => $v / 24, $x);

        $res = [];
        for ($i = 0; $i < 2; $i++) {
            $p = $portion($t);
            $res = [
                'fajr' => self::angleTime($jd, $lat, $m['fajr'], $p['fajr'], true),
                'sunrise' => self::angleTime($jd, $lat, 0.833, $p['sunrise'], true),
                'dhuhr' => self::midDay($jd, $p['dhuhr']),
                'asr' => self::asrTime($jd, $lat, 1, $p['asr']),
                'sunset' => self::angleTime($jd, $lat, 0.833, $p['sunset']),
            ];
            $res['isha'] = $m['isha'] === 'umm'
                ? $res['sunset'] + 1.5
                : self::angleTime($jd, $lat, $m['isha'], $p['isha']);
            $t = $res;
        }

        $shift = $tz - $lng / 15;
        $out = [
            'subuh' => $res['fajr'] + $shift,
            'terbit' => $res['sunrise'] + $shift,
            'dzuhur' => $res['dhuhr'] + $shift,
            'ashar' => $res['asr'] + $shift,
            'maghrib' => $res['sunset'] + $shift,
            'isya' => $res['isha'] + $shift,
        ];
        $out['imsak'] = $out['subuh'] - 10 / 60;

        return $out;
    }

    /** "HH:MM" (dibulatkan ke menit terdekat) + koreksi ihtiyat dalam menit. */
    public static function format(float $hours, int $adjustMinutes = 0): string
    {
        $minutes = (int) round($hours * 60) + $adjustMinutes;
        $minutes = (($minutes % 1440) + 1440) % 1440;

        return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
    }

    private static function julian(int $y, int $m, int $d): float
    {
        if ($m <= 2) {
            $y--;
            $m += 12;
        }
        $a = floor($y / 100);
        $b = 2 - $a + floor($a / 4);

        return floor(365.25 * ($y + 4716)) + floor(30.6001 * ($m + 1)) + $d + $b - 1524.5;
    }

    private static function sun(float $jd): array
    {
        $d = $jd - 2451545.0;
        $g = self::fixAngle(357.529 + 0.98560028 * $d);
        $q = self::fixAngle(280.459 + 0.98564736 * $d);
        $l = self::fixAngle($q + 1.915 * sin(deg2rad($g)) + 0.020 * sin(deg2rad(2 * $g)));
        $e = 23.439 - 0.00000036 * $d;
        $ra = rad2deg(atan2(cos(deg2rad($e)) * sin(deg2rad($l)), cos(deg2rad($l)))) / 15;
        $eqt = $q / 15 - self::fixHour($ra);
        $decl = rad2deg(asin(sin(deg2rad($e)) * sin(deg2rad($l))));

        return [$decl, $eqt];
    }

    private static function midDay(float $jd, float $t): float
    {
        [, $eqt] = self::sun($jd + $t);

        return self::fixHour(12 - $eqt);
    }

    private static function angleTime(float $jd, float $lat, float $angle, float $t, bool $ccw = false): float
    {
        [$decl] = self::sun($jd + $t);
        $noon = self::midDay($jd, $t);
        $v = (-sin(deg2rad($angle)) - sin(deg2rad($decl)) * sin(deg2rad($lat)))
            / (cos(deg2rad($decl)) * cos(deg2rad($lat)));
        $v = max(-1, min(1, $v));

        return $noon + ($ccw ? -1 : 1) * rad2deg(acos($v)) / 15;
    }

    private static function asrTime(float $jd, float $lat, float $factor, float $t): float
    {
        [$decl] = self::sun($jd + $t);
        $angle = -rad2deg(atan(1 / ($factor + tan(deg2rad(abs($lat - $decl))))));

        return self::angleTime($jd, $lat, $angle, $t);
    }

    private static function fixAngle(float $a): float
    {
        return $a - 360 * floor($a / 360);
    }

    private static function fixHour(float $h): float
    {
        return $h - 24 * floor($h / 24);
    }
}
