<?php

namespace Tests\Feature;

use App\Models\Eskul;
use App\Models\EskulKegiatan;
use App\Models\Kegiatan;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ScheduleAndPrayerTest extends TestCase
{
    use RefreshDatabase;

    private function kegiatan(string $title, $at): Kegiatan
    {
        return Kegiatan::create(['title' => $title, 'slug' => str($title)->slug(), 'body' => 'x', 'event_at' => $at, 'is_published' => true]);
    }

    public function test_home_lists_upcoming_nearest_first_and_hides_past(): void
    {
        $this->kegiatan('Acara Lama', now()->subDays(5));
        $this->kegiatan('Acara Jauh', now()->addDays(20));
        $this->kegiatan('Acara Dekat', now()->addDays(3));

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Acara Lama')
            ->assertSeeInOrder(['Acara Dekat', 'Acara Jauh']);
    }

    public function test_admin_can_add_fdi_activity_and_it_shows_on_eskul_page(): void
    {
        $admin = Admin::factory()->create();
        $eskul = Eskul::create(['name' => 'FDI Test', 'slug' => 'fdi-test', 'description' => 'd', 'is_published' => true]);

        $this->actingAs($admin)->post('/admin/eskul-kegiatan', [
            'eskul_id' => $eskul->id,
            'title' => 'Kajian Oktober',
            'event_at' => now()->addDays(12)->format('Y-m-d\TH:i'),
            'location' => 'Aula',
            'is_published' => '1',
            'images' => [],
        ])->assertRedirect('/admin/eskul-kegiatan');

        $this->assertDatabaseHas('eskul_kegiatan', ['title' => 'Kajian Oktober', 'eskul_id' => $eskul->id]);
        $this->get('/kegiatan-fdi')->assertOk()->assertSee('Kajian Oktober')->assertSee('Aula');
        $this->get('/kegiatan-fdi/' . \App\Models\EskulKegiatan::firstOrFail()->id)->assertOk()->assertSee('Kajian Oktober')->assertSee('Aula');
        $this->actingAs($admin)->get('/admin/eskul-kegiatan')->assertOk()->assertSee('Kajian Oktober');
        $this->actingAs($admin)->get('/admin/eskul-kegiatan/create')->assertOk();
    }

    public function test_far_future_event_still_shows_on_home_and_top_bar(): void
    {
        foreach (range(1, 6) as $i) {
            $this->kegiatan("Acara Dekat $i", now()->addDays($i));
        }
        $this->kegiatan('Acara Akhir Bulan', now()->addDays(22));

        $this->get('/')->assertOk()->assertSee('Acara Akhir Bulan')->assertSee('22 hari lagi');
        $this->get('/tentang')->assertOk()->assertSee('Segera: Acara Dekat 1');
    }

    public function test_api_waktu_returns_server_time_without_cache(): void
    {
        $res = $this->getJson('/api/waktu')->assertOk();

        $this->assertStringContainsString('no-store', $res->headers->get('Cache-Control'));
        $this->assertEqualsWithDelta(microtime(true) * 1000, $res->json('now'), 5000);
        $this->assertSame('WIB', $res->json('label'));
        $this->assertSame(['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'], array_keys($res->json('times')));
    }

    public function test_admin_can_switch_timezone_and_label_follows(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->put('/admin/jam-sholat', $this->settingsPayload(['timezone' => 'Asia/Makassar']))
            ->assertSessionHasNoErrors();

        $this->getJson('/api/waktu')->assertJsonPath('label', 'WITA')->assertJsonPath('tz', 'Asia/Makassar');
        $this->get('/')->assertSee('WITA');
    }

    public function test_auto_schedule_differs_by_date_and_friday_is_labelled_jumat(): void
    {
        $oct = \App\Support\PrayerSchedule::forDate(Carbon::parse('2026-10-08', 'Asia/Jakarta'));
        $jun = \App\Support\PrayerSchedule::forDate(Carbon::parse('2026-06-21', 'Asia/Jakarta'));

        $this->assertMatchesRegularExpression('/^\d{2}:\d{2}$/', $oct['dzuhur']);
        $this->assertNotSame($oct['maghrib'], $jun['subuh']);
        $this->assertNotSame($oct['subuh'], $jun['subuh']);

        $this->assertSame('Dzuhur', \App\Models\Aplikasi::labelsFor(Carbon::parse('2026-10-08'))['dzuhur']); // Kamis
        $this->assertSame('Jumat', \App\Models\Aplikasi::labelsFor(Carbon::parse('2026-10-09'))['dzuhur']);
    }

    public function test_after_isya_next_prayer_is_tomorrows_subuh(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-10-08 21:30', 'Asia/Jakarta'));

        [$key, $label, $time, $tomorrow] = \App\Models\Aplikasi::nextPrayer();

        $this->assertSame('subuh', $key);
        $this->assertTrue($tomorrow);
        $this->assertSame(\App\Support\PrayerSchedule::forDate(Carbon::parse('2026-10-09', 'Asia/Jakarta'))['subuh'], $time);
    }

    public function test_day_override_replaces_calculated_time_and_can_be_reset(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->put('/admin/jam-sholat/hari/2026-10-08', ['times' => ['dzuhur' => '12:30']])
            ->assertSessionHasNoErrors();

        $this->assertSame('12:30', \App\Support\PrayerSchedule::forDate(Carbon::parse('2026-10-08', 'Asia/Jakarta'))['dzuhur']);
        $this->assertNotSame('12:30', \App\Support\PrayerSchedule::forDate(Carbon::parse('2026-10-09', 'Asia/Jakarta'))['dzuhur']);

        $this->actingAs($admin)->delete('/admin/jam-sholat/hari/2026-10-08');
        $this->assertNotSame('12:30', \App\Support\PrayerSchedule::forDate(Carbon::parse('2026-10-08', 'Asia/Jakarta'))['dzuhur']);
    }

    public function test_manual_mode_uses_fixed_times_and_ihtiyat_shifts_auto(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->put('/admin/jam-sholat', $this->settingsPayload([
            'mode' => 'manual',
            'manual' => ['subuh' => '04:40', 'dzuhur' => '12:03', 'ashar' => '15:20', 'maghrib' => '18:05', 'isya' => '19:15'],
        ]))->assertSessionHasNoErrors();

        $this->assertSame('12:03', \App\Support\PrayerSchedule::forDate(Carbon::parse('2026-10-08', 'Asia/Jakarta'))['dzuhur']);
        $this->get('/')->assertSee('12:03');

        $base = \App\Support\PrayerSchedule::calculated(Carbon::parse('2026-10-08', 'Asia/Jakarta'))['subuh'];
        $this->actingAs($admin)->put('/admin/jam-sholat', $this->settingsPayload(['mode' => 'otomatis', 'adjust' => ['subuh' => 10]]));
        $shifted = \App\Support\PrayerSchedule::calculated(Carbon::parse('2026-10-08', 'Asia/Jakarta'))['subuh'];
        $this->assertSame(8, (int) abs(Carbon::createFromFormat('H:i', $shifted)->diffInMinutes(Carbon::createFromFormat('H:i', $base))));
    }

    public function test_invalid_prayer_settings_are_rejected(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->put('/admin/jam-sholat', $this->settingsPayload(['lat' => '200', 'timezone' => 'Mars/Olympus']))
            ->assertSessionHasErrors(['lat', 'timezone']);
    }

    public function test_announcements_respect_active_flag_order_and_dates(): void
    {
        \App\Models\Pengumuman::query()->delete();
        \App\Models\Pengumuman::create(['text' => 'Pengumuman Kedua', 'sort_order' => 2, 'is_active' => true]);
        \App\Models\Pengumuman::create(['text' => 'Pengumuman Pertama', 'sort_order' => 1, 'is_active' => true]);
        \App\Models\Pengumuman::create(['text' => 'Pengumuman Nonaktif', 'is_active' => false]);
        \App\Models\Pengumuman::create(['text' => 'Pengumuman Belum Tayang', 'is_active' => true, 'starts_at' => now()->addDays(2)]);
        \App\Models\Pengumuman::create(['text' => 'Pengumuman Kedaluwarsa', 'is_active' => true, 'ends_at' => now()->subDay()]);

        $this->get('/')->assertOk()
            ->assertSeeInOrder(['Pengumuman Pertama', 'Pengumuman Kedua'])
            ->assertDontSee('Pengumuman Nonaktif')
            ->assertDontSee('Pengumuman Belum Tayang')
            ->assertDontSee('Pengumuman Kedaluwarsa');
    }

    public function test_admin_can_manage_announcements(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->post('/admin/pengumuman', ['text' => 'Libur Maulid Nabi', 'sort_order' => '5', 'is_active' => '1'])
            ->assertRedirect('/admin/pengumuman');

        $this->assertDatabaseHas('pengumuman', ['text' => 'Libur Maulid Nabi', 'sort_order' => 5, 'is_active' => 1]);
        $this->actingAs($admin)->get('/admin/pengumuman')->assertOk()->assertSee('Libur Maulid Nabi');
        $this->actingAs($admin)->get('/admin/jam-sholat')->assertOk()->assertSee('Koreksi ihtiyat');
    }

    private function settingsPayload(array $over = []): array
    {
        return array_replace_recursive([
            'timezone' => 'Asia/Jakarta', 'mode' => 'otomatis', 'city' => 'Jakarta',
            'lat' => '-6.2088', 'lng' => '106.8456', 'method' => 'kemenag',
            'adjust' => ['imsak' => 2, 'subuh' => 2, 'terbit' => -2, 'dzuhur' => 2, 'ashar' => 2, 'maghrib' => 2, 'isya' => 2],
            'prayer_reminder' => '1',
        ], $over);
    }
}
