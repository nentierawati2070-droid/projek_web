<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Kegiatan;
use App\Models\Pesan;
use App\Models\Profil;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardControlTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Admin
    {
        return Admin::factory()->create();
    }

    public function test_dashboard_shows_widgets_and_add_menu_for_every_content_type(): void
    {
        $html = $this->actingAs($this->admin())->get('/admin/dashboard')->assertOk()->getContent();

        foreach (['Jadwal mendatang', 'Waktu sholat hari ini', 'Konten terbaru', 'Pesan masuk', 'Tampilan beranda', 'Aplikasi PRAYTIME'] as $text) {
            $this->assertStringContainsString($text, $html);
        }

        foreach (['wawasan', 'artikel', 'kegiatan', 'berita', 'galeri', 'agenda', 'eskul', 'eskul-kegiatan', 'staf', 'pengumuman'] as $res) {
            $this->assertStringContainsString("/admin/{$res}/create?modal=1", $html, "menu Tambah untuk {$res}");
        }
    }

    public function test_modal_fragment_for_create_and_edit_has_no_layout(): void
    {
        $admin = $this->admin();
        $k = Kegiatan::create(['title' => 'Uji Modal', 'slug' => 'uji-modal', 'body' => 'x', 'event_at' => now()->addDay(), 'is_published' => true]);

        foreach (['/admin/kegiatan/create?modal=1', "/admin/kegiatan/{$k->id}/edit?modal=1"] as $url) {
            $this->actingAs($admin)->get($url)->assertOk()
                ->assertSee('data-ajax', false)->assertSee('data-upload-field', false)
                ->assertDontSee('<html', false);
        }
    }

    public function test_toggle_publish_and_unknown_resource(): void
    {
        $admin = $this->admin();
        $k = Kegiatan::create(['title' => 'T', 'slug' => 't', 'body' => 'x', 'is_published' => true]);

        $this->actingAs($admin)->patchJson("/admin/toggle-uji/{$k->id}/toggle")->assertNotFound();
        $this->actingAs($admin)->patchJson("/admin/kegiatan/{$k->id}/toggle")->assertOk()->assertJsonPath('ok', true);
        $this->assertFalse($k->fresh()->is_published);
        $this->actingAs($admin)->patchJson("/admin/kegiatan/{$k->id}/toggle");
        $this->assertTrue($k->fresh()->is_published);
    }

    public function test_message_read_toggle_and_delete(): void
    {
        $admin = $this->admin();
        $m = Pesan::create(['name' => 'A', 'email' => 'a@b.test', 'subject' => 'S', 'message' => 'M', 'is_read' => false]);

        $this->actingAs($admin)->patchJson("/admin/pesan/{$m->id}/baca")->assertOk();
        $this->assertTrue($m->fresh()->is_read);
        $this->actingAs($admin)->deleteJson("/admin/pesan/{$m->id}")->assertOk();
        $this->assertDatabaseMissing('pesan', ['id' => $m->id]);
    }

    public function test_site_settings_change_public_text_and_empty_restores_default(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->putJson('/admin/pengaturan/beranda', ['home_title_1' => 'Judul Baru Uji.', 'home_quote_source' => 'HR. Muslim'])->assertOk();
        $this->get('/')->assertSee('Judul Baru Uji.')->assertSee('HR. Muslim');

        $this->actingAs($admin)->putJson('/admin/pengaturan/beranda', ['home_title_1' => ''])->assertOk();
        $this->get('/')->assertDontSee('Judul Baru Uji.')->assertSee('Menyemai ilmu.');
    }

    public function test_footer_and_brand_come_from_settings_and_social_only_when_filled(): void
    {
        $admin = $this->admin();

        $this->get('/')->assertDontSee('footer-social', false);

        $this->actingAs($admin)->putJson('/admin/pengaturan/situs', [
            'site_brand_title' => 'Sekolah Uji',
            'site_instagram' => 'https://instagram.com/uji',
        ])->assertOk();
        $this->actingAs($admin)->putJson('/admin/kontak', ['site_footer_hours' => 'Setiap hari 07.00'])->assertOk();

        $this->get('/')->assertSee('Sekolah Uji')->assertSee('Setiap hari 07.00')->assertSee('https://instagram.com/uji', false)->assertSee('footer-social', false);
    }

    public function test_site_settings_validation_and_unknown_group(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->putJson('/admin/pengaturan/situs', ['site_instagram' => 'bukan-url'])->assertStatus(422)->assertJsonValidationErrors('site_instagram');
        $this->actingAs($admin)->putJson('/admin/pengaturan/beranda', ['profil_tagline' => 'terlalu pendek'])->assertStatus(422)->assertJsonValidationErrors('profil_tagline');
        $this->actingAs($admin)->putJson('/admin/pengaturan/tidak-ada', [])->assertNotFound();
    }

    public function test_hero_tagline_and_logo_can_be_set_from_dashboard(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $tagline = 'Mendampingi generasi muda mengenal Islam dengan jernih dan penuh kasih sayang.';

        $this->actingAs($admin)->putJson('/admin/pengaturan/beranda', ['profil_tagline' => $tagline])->assertOk();
        $this->get('/')->assertSee($tagline);

        $this->actingAs($admin)->put('/admin/pengaturan/situs', [
            'images' => [UploadedFile::fake()->image('logo.png', 200, 200)],
            'images_order' => json_encode(['n:0']),
        ], ['Accept' => 'application/json'])->assertOk();

        $this->assertNotNull(Settings::get('site.logo'));
        Storage::disk('public')->assertExists(Settings::get('site.logo'));
        $this->get('/')->assertSee(Storage::url(Settings::get('site.logo')), false);
    }

    public function test_guests_cannot_use_dashboard_endpoints(): void
    {
        $this->patchJson('/admin/kegiatan/1/toggle')->assertUnauthorized();
        $this->putJson('/admin/pengaturan/beranda', [])->assertUnauthorized();
        $this->get('/admin/kegiatan/create?modal=1')->assertRedirect('/admin/login');
    }
}
