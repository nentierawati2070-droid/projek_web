<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Artikel;
use App\Models\FdiProfil;
use App\Models\Galeri;
use App\Models\Profil;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CaptionsFdiContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_photo_keeps_its_own_caption_through_create_reorder_and_update(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->post('/admin/galeri', [
            'title' => 'Uji', 'category' => 'Kajian', 'taken_at' => '2026-10-08', 'is_published' => '1',
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
            'images_order' => json_encode(['n:1', 'n:0']),
            'images_captions' => json_encode(['n:0' => 'Foto A', 'n:1' => 'Foto B']),
        ])->assertSessionHasNoErrors();

        $g = Galeri::firstOrFail();
        $this->assertCount(2, $g->photos);
        $this->assertSame('Foto B', $g->captionFor($g->photos[0]));   // file ke-2 dipindah ke depan
        $this->assertSame('Foto A', $g->captionFor($g->photos[1]));

        // ubah satu keterangan, yang lain dipertahankan
        $this->actingAs($admin)->put("/admin/galeri/{$g->id}", [
            'title' => 'Uji', 'category' => 'Kajian', 'taken_at' => '2026-10-08', 'is_published' => '1',
            'images_order' => json_encode(['e:' . $g->photos[0], 'e:' . $g->photos[1]]),
            'images_captions' => json_encode(['e:' . $g->photos[0] => 'Foto B baru']),
        ])->assertSessionHasNoErrors();

        $g->refresh();
        $this->assertSame('Foto B baru', $g->captionFor($g->photos[0]));
        $this->assertSame('Foto A', $g->captionFor($g->photos[1]));

        $this->get("/galeri/{$g->id}")->assertOk()->assertSee('Foto B baru')->assertSee('data-caption="Foto A"', false);
    }

    public function test_article_detail_photos_open_in_lightbox_not_raw_links(): void
    {
        $a = Artikel::create(['title' => 'Uji Foto', 'slug' => 'uji-foto', 'category' => 'X', 'body' => 'isi', 'is_published' => true, 'published_at' => now(),
            'images' => ['seed/a.svg', 'seed/b.svg', 'seed/c.svg'], 'image' => 'seed/a.svg', 'image_captions' => ['seed/b.svg' => 'Keterangan B']]);

        $html = $this->get(route('artikel.show', $a))->assertOk()->assertSee('Keterangan B')->getContent();
        $this->assertSame(3, substr_count($html, 'data-lightbox-item'));
        $this->assertStringNotContainsString('target="_blank" rel="noopener">' . "\n" . '                            <img', $html);
        $this->assertStringContainsString('data-lightbox', $html);
    }

    public function test_fdi_about_page_shows_story_and_admin_can_edit_it(): void
    {
        $admin = Admin::factory()->create();
        FdiProfil::query()->delete();

        $this->actingAs($admin)->get('/admin/tentang-fdi')->assertOk();
        $this->actingAs($admin)->put('/admin/tentang-fdi', [
            'headline' => 'FDI Uji', 'summary' => 'Ringkasan FDI uji.', 'body' => "Paragraf satu.\n\nParagraf dua.",
            'vision' => 'Visi uji', 'mission' => "Misi satu\nMisi dua",
        ])->assertSessionHasNoErrors();

        $this->get('/eskul-keislaman')->assertOk()->assertSee('FDI Uji')->assertSee('Ringkasan FDI uji.')
            ->assertSee('Paragraf satu.')->assertSee('Paragraf dua.')->assertSee('Visi uji')->assertSee('Misi dua');
    }

    public function test_contact_menu_is_separate_from_profile_and_drives_public_page(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->get('/admin/profil')->assertOk()->assertDontSee('name="address"', false)->assertSee('Hubungi Kami');
        $this->actingAs($admin)->get('/admin/kontak')->assertOk()->assertSee('Alamat');

        $this->actingAs($admin)->put('/admin/kontak', [
            'profil_address' => 'Jl. Uji No. 5', 'profil_phone' => '021-555', 'profil_email' => 'uji@sekolah.id',
            'site_footer_hours' => 'Senin–Sabtu 07.00', 'contact_whatsapp' => '6281234567890', 'contact_map_url' => 'https://maps.google.com/?q=uji',
            'contact_intro_title' => 'Halo dari uji',
        ])->assertSessionHasNoErrors();

        $this->get('/kontak')->assertOk()->assertSee('Jl. Uji No. 5')->assertSee('uji@sekolah.id')->assertSee('Senin–Sabtu 07.00')
            ->assertSee('https://wa.me/6281234567890', false)->assertSee('https://maps.google.com/?q=uji', false)->assertSee('Halo dari uji');

        $this->actingAs($admin)->put('/admin/kontak', ['contact_whatsapp' => 'bukan nomor'])->assertSessionHasErrors('contact_whatsapp');

        // memperbarui profil tidak menghapus data kontak
        $this->actingAs($admin)->put('/admin/profil', ['name' => 'Islamic School Center'])->assertSessionHasNoErrors();
        $this->assertSame('Jl. Uji No. 5', Profil::first()->address);
    }

    public function test_fdi_photos_show_in_swipeable_strip_with_captions(): void
    {
        FdiProfil::query()->delete();
        FdiProfil::create(['headline' => 'FDI Foto', 'images' => ['seed/a.svg', 'seed/b.svg'], 'image' => 'seed/a.svg', 'image_captions' => ['seed/b.svg' => 'Latihan dai muda']]);

        $html = $this->get('/eskul-keislaman')->assertOk()->assertSee('Latihan dai muda')->getContent();
        $this->assertSame(2, substr_count($html, 'strip-cell'));
        $this->assertStringContainsString('data-caption="Latihan dai muda"', $html);
    }
}
