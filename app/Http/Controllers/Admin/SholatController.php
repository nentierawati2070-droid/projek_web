<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aplikasi;
use App\Models\JadwalSholat;
use App\Support\PrayerCalculator;
use App\Support\PrayerSchedule;
use App\Support\ServerClock;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class SholatController extends Controller
{
    public function edit(Request $request)
    {
        $month = $this->month($request->query('bulan'));
        $settings = PrayerSchedule::settings();
        $overrides = JadwalSholat::whereBetween('tanggal', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()])
            ->get()->keyBy(fn ($row) => $row->tanggal->toDateString());

        $days = [];
        for ($d = $month->copy(); $d->month === $month->month; $d->addDay()) {
            $days[] = [
                'date' => $d->copy(),
                'auto' => PrayerSchedule::calculated($d, $settings),
                'final' => PrayerSchedule::forDate($d),
                'override' => $overrides->get($d->toDateString()),
            ];
        }

        return view('admin.settings.prayer', [
            'settings' => $settings,
            'manual' => Aplikasi::manualTimes(),
            'reminder' => Aplikasi::prayerConfig()['enabled'],
            'timezone' => ServerClock::timezone(),
            'alertMinutes' => $settings['alert'],
            'month' => $month,
            'days' => $days,
            'methods' => PrayerCalculator::METHODS,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        Settings::setMany([
            'site.timezone' => $data['timezone'],
            'prayer.mode' => $data['mode'],
            'prayer.city' => $data['city'],
            'prayer.lat' => $data['lat'],
            'prayer.lng' => $data['lng'],
            'prayer.method' => $data['method'],
            'prayer.alert_minutes' => (int) ($data['alert_minutes'] ?? 30),
            'prayer.adjust' => collect(PrayerSchedule::KEYS)
                ->mapWithKeys(fn ($k) => [$k => (int) ($data['adjust'][$k] ?? PrayerSchedule::DEFAULT_ADJUST[$k])])->all(),
        ]);

        $app = Aplikasi::firstOrCreate(['name' => 'PRAYTIME']);
        $app->update([
            'prayer_reminder' => $request->boolean('prayer_reminder'),
            'prayer_times' => collect(array_keys(Aplikasi::PRAYERS))
                ->mapWithKeys(fn ($k) => [$k => $data['manual'][$k] ?? Aplikasi::DEFAULT_TIMES[$k]])->all(),
        ]);

        return $this->done($request, 'Pengaturan jam sholat disimpan.');
    }

    public function day(Request $request, string $tanggal)
    {
        $date = Carbon::createFromFormat('Y-m-d', $tanggal)->startOfDay();

        $rules = ['times' => 'nullable|array'];
        foreach (PrayerSchedule::KEYS as $k) {
            $rules["times.$k"] = ['nullable', 'date_format:H:i'];
        }
        $data = $request->validate($rules, ['times.*.date_format' => 'Format jam harus JJ:MM, misalnya 12:03.']);

        $values = array_filter($data['times'] ?? [], fn ($v) => filled($v));

        // Hanya simpan yang benar-benar berbeda dari hasil perhitungan
        $auto = PrayerSchedule::calculated($date);
        $values = array_filter($values, fn ($v, $k) => $v !== $auto[$k], ARRAY_FILTER_USE_BOTH);

        if ($values === []) {
            JadwalSholat::whereDate('tanggal', $date->toDateString())->delete();
            $message = 'Koreksi dihapus; hari ini memakai jadwal otomatis.';
        } else {
            JadwalSholat::updateOrCreate(['tanggal' => $date->toDateString()], array_merge(array_fill_keys(PrayerSchedule::KEYS, null), $values, ['sumber' => 'manual']));
            $message = 'Jadwal ' . $date->translatedFormat('d F Y') . ' disimpan.';
        }

        return $this->done($request, $message);
    }

    public function resetDay(Request $request, string $tanggal)
    {
        JadwalSholat::whereDate('tanggal', $tanggal)->delete();

        return $this->done($request, 'Koreksi dihapus; hari ini memakai jadwal otomatis.');
    }

    private function rules(): array
    {
        $rules = [
            'timezone' => ['required', Rule::in(array_keys(ServerClock::ZONES))],
            'mode' => ['required', Rule::in(['otomatis', 'manual'])],
            'city' => 'required|string|max:80',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'method' => ['required', Rule::in(array_keys(PrayerCalculator::METHODS))],
            'alert_minutes' => 'nullable|integer|between:1,120',
            'adjust' => 'nullable|array',
            'manual' => 'nullable|array',
        ];

        foreach (PrayerSchedule::KEYS as $k) {
            $rules["adjust.$k"] = 'nullable|integer|between:-30,30';
        }
        foreach (array_keys(Aplikasi::PRAYERS) as $k) {
            $rules["manual.$k"] = ['nullable', 'date_format:H:i'];
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'city.required' => 'Nama kota wajib diisi.',
            'alert_minutes.between' => 'Lama peringatan harus antara 1 dan 120 menit.',
            'lat.between' => 'Lintang harus antara -90 dan 90.',
            'lng.between' => 'Bujur harus antara -180 dan 180.',
            'adjust.*.between' => 'Koreksi ihtiyat harus antara -30 dan 30 menit.',
            'manual.*.date_format' => 'Format jam harus JJ:MM, misalnya 12:03.',
        ];
    }

    private function month(?string $value): Carbon
    {
        try {
            return Carbon::createFromFormat('Y-m', (string) $value, ServerClock::timezone())->startOfMonth();
        } catch (\Throwable $e) {
            return ServerClock::now()->startOfMonth();
        }
    }

    private function done(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return back()->with('success', $message);
    }
}
