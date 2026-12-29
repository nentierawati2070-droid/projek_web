<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Aplikasi;
use App\Models\Artikel;
use App\Models\EskulKegiatan;
use App\Models\Galeri;
use App\Models\Kegiatan;
use App\Models\Pengumuman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicDetailPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_gallery_shows_one_card_per_album_and_detail_shows_all_photos(): void
    {
        $album = Galeri::create(['title' => 'Album Uji', 'is_published' => true, 'image' => 'seed/a.svg', 'images' => ['seed/a.svg', 'seed/b.svg', 'seed/c.svg']]);
        Galeri::create(['title' => 'Album Draf', 'is_published' => false, 'image' => 'seed/x.svg']);

        $index = $this->get('/galeri')->assertOk()->assertSee('Album Uji')->assertSee('3 foto')->assertSee('Lihat detail')->getContent();
        $this->assertSame(1, substr_count($index, 'class="album-card'));
        $this->assertStringNotContainsString('Album Draf', $index);

        $detail = $this->get("/galeri/{$album->id}")->assertOk()->assertSee('Album Uji')->getContent();
        $this->assertSame(3, substr_count($detail, 'data-lightbox-item'));

        $draft = Galeri::where('title', 'Album Draf')->first();
        $this->get("/galeri/{$draft->id}")->assertNotFound();
    }

    public function test_fdi_menu_has_two_pages_and_activity_detail_works(): void
    {
        $a = EskulKegiatan::create(['title' => 'Kajian Foto', 'event_at' => now()->addDays(3), 'location' => 'Aula', 'description' => 'Isi', 'is_published' => true, 'images' => ['seed/a.svg', 'seed/b.svg'], 'image' => 'seed/a.svg']);
        $draft = EskulKegiatan::create(['title' => 'Rahasia', 'event_at' => now()->addDays(3), 'is_published' => false]);

        $this->get('/')->assertSee('Tentang FDI')->assertSee('Kegiatan FDI');
        $this->get('/eskul-keislaman')->assertOk()->assertSee('Tentang FDI');
        $this->get('/kegiatan-fdi')->assertOk()->assertSee('Kajian Foto')->assertSee('Lihat detail')->assertDontSee('Rahasia');

        $detail = $this->get("/kegiatan-fdi/{$a->id}")->assertOk()->assertSee('Kajian Foto')->assertSee('Aula')->getContent();
        $this->assertSame(2, substr_count($detail, 'data-lightbox-item'));
        $this->get("/kegiatan-fdi/{$draft->id}")->assertNotFound();
    }

    public function test_praytime_page_shows_uploaded_screenshots(): void
    {
        Aplikasi::create(['name' => 'PRAYTIME', 'is_active' => true, 'images' => ['seed/a.svg', 'seed/b.svg']]);

        $html = $this->get('/unduh-aplikasi')->assertOk()->assertSee('Tangkapan layar')->getContent();
        $this->assertSame(2, substr_count($html, 'class="shot"'));
        $this->assertStringContainsString('data-prayer-phone', $html);
    }

    public function test_newest_added_is_first_in_admin_lists_and_gets_published_date(): void
    {
        $admin = Admin::factory()->create();
        $first = Kegiatan::create(['title' => 'Dibuat Pertama', 'slug' => 'p', 'body' => 'x', 'event_at' => now()->addDays(1)]);
        $second = Kegiatan::create(['title' => 'Dibuat Kedua', 'slug' => 'k', 'body' => 'x', 'event_at' => now()->addDays(40)]);
        Kegiatan::query()->where('id', $first->id)->update(['created_at' => now()->subHour()]);

        $this->actingAs($admin)->get('/admin/kegiatan')->assertSeeInOrder(['Dibuat Kedua', 'Dibuat Pertama']);

        $this->actingAs($admin)->post('/admin/artikel', ['title' => 'Artikel Baru', 'category' => 'X', 'body' => 'isi', 'is_published' => '1']);
        $this->assertNotNull(Artikel::where('title', 'Artikel Baru')->first()?->published_at);
    }

    public function test_announcement_defaults_active_can_be_added_deleted_and_shows_in_ticker(): void
    {
        $admin = Admin::factory()->create();
        Pengumuman::query()->delete();

        $this->actingAs($admin)->get('/admin/pengumuman/create')->assertSee('checked', false);

        // sort_order kosong tidak boleh error; checkbox aktif dikirim
        $this->actingAs($admin)->post('/admin/pengumuman', ['text' => 'Libur Awal Tahun', 'sort_order' => '', 'is_active' => '1'])->assertRedirect('/admin/pengumuman');
        $row = Pengumuman::firstOrFail();
        $this->assertSame(0, (int) $row->sort_order);

        $this->get('/')->assertSee('Libur Awal Tahun');

        $this->actingAs($admin)->delete("/admin/pengumuman/{$row->id}")->assertRedirect();
        $this->assertDatabaseMissing('pengumuman', ['id' => $row->id]);
        $this->get('/')->assertDontSee('Libur Awal Tahun');
    }

    public function test_prayer_alert_duration_is_configurable(): void
    {
        $admin = Admin::factory()->create();
        $payload = ['timezone' => 'Asia/Jakarta', 'mode' => 'otomatis', 'city' => 'Jakarta', 'lat' => '-6.2088', 'lng' => '106.8456', 'method' => 'kemenag', 'prayer_reminder' => '1'];

        $this->actingAs($admin)->put('/admin/jam-sholat', $payload + ['alert_minutes' => 45])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('data-alert-minutes="45"', false);
        $this->getJson('/api/waktu')->assertJsonPath('alertMinutes', 45);

        $this->actingAs($admin)->put('/admin/jam-sholat', $payload + ['alert_minutes' => 500])->assertSessionHasErrors('alert_minutes');
    }
}
