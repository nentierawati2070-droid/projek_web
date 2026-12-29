<?php

namespace Tests\Feature;

use App\Models\{Admin, Aplikasi, Galeri, Profil, Wawasan};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MultiImageUploadTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Admin
    {
        return Admin::factory()->create();
    }

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public'); // jangan sentuh file asli
    }

    public function test_forms_render_with_multipart_and_multiple_file_input(): void
    {
        $this->actingAs($this->admin());

        foreach (['wawasan', 'artikel', 'kegiatan', 'berita', 'galeri', 'agenda', 'eskul', 'staf'] as $r) {
            $html = $this->get(route("admin.$r.create"))->assertOk()->getContent();
            $this->assertStringContainsString('multipart/form-data', $html, $r);
            $this->assertStringContainsString('name="images[]"', $html, $r);
            $this->assertStringContainsString('data-upload-input', $html, $r);
        }

        foreach (['admin.profil.edit', 'admin.aplikasi.edit'] as $r) {
            $html = $this->get(route($r))->assertOk()->getContent();
            $this->assertStringContainsString('multipart/form-data', $html, $r);
            $this->assertStringContainsString('name="images[]"', $html, $r);
        }
    }

    public function test_store_multiple_photos_and_show_on_public_page(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.wawasan.store'), [
            'title' => 'Judul Uji',
            'category' => 'Akhlak',
            'body' => 'Isi',
            'is_published' => 1,
            'images' => [
                UploadedFile::fake()->image('a.jpg', 600, 400),
                UploadedFile::fake()->image('b.png', 600, 400),
                UploadedFile::fake()->image('c.webp', 600, 400),
            ],
        ])->assertRedirect(route('admin.wawasan.index'))->assertSessionHasNoErrors();

        $item = Wawasan::firstOrFail();
        $this->assertCount(3, $item->images);
        $this->assertSame($item->images[0], $item->image);
        foreach ($item->images as $path) {
            Storage::disk('public')->assertExists($path);
        }

        $html = $this->get(route('wawasan.show', $item))->assertOk()->getContent();
        foreach ($item->images as $path) {
            $this->assertStringContainsString('/storage/' . $path, $html);
        }

        // halaman daftar publik memakai sampul
        $this->get(route('wawasan.index'))->assertOk()->assertSee('/storage/' . $item->image, false);
    }

    public function test_edit_can_remove_and_add_photos(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.wawasan.store'), [
            'title' => 'T', 'category' => 'K', 'body' => 'B', 'is_published' => 1,
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ]);
        $item = Wawasan::firstOrFail();
        [$first, $second] = $item->images;
        $slug = $item->slug;

        $this->put(route('admin.wawasan.update', $item), [
            'title' => 'T2', 'category' => 'K', 'body' => 'B', 'is_published' => 1,
            'remove_images' => [$first],
            'images' => [UploadedFile::fake()->image('c.jpg')],
        ])->assertSessionHasNoErrors();

        $item->refresh();
        $this->assertCount(2, $item->images);
        $this->assertSame($second, $item->images[0]);
        $this->assertSame($second, $item->image);
        Storage::disk('public')->assertMissing($first);
        $this->assertSame($slug, $item->slug, 'slug tidak boleh berubah saat edit');
    }

    public function test_photo_required_for_galeri_and_validation_errors(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.galeri.store'), ['title' => 'X', 'category' => 'Y'])
            ->assertSessionHasErrors('images');

        $this->post(route('admin.galeri.store'), [
            'title' => 'X', 'category' => 'Y',
            'images' => [UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf')],
        ])->assertSessionHasErrors('images.0');

        $this->post(route('admin.galeri.store'), [
            'title' => 'X', 'category' => 'Y', 'is_published' => 1,
            'images' => [UploadedFile::fake()->image('g1.jpg'), UploadedFile::fake()->image('g2.jpg')],
        ])->assertSessionHasNoErrors();

        $g = Galeri::firstOrFail();
        $html = $this->get(route('galeri.index'))->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'class="album-card'), 'satu kartu per album di galeri publik');
        $this->assertStringContainsString('2 foto', $html);
        $detail = $this->get(route('galeri.show', $g))->assertOk()->getContent();
        $this->assertSame(2, substr_count($detail, 'data-lightbox-item'), 'halaman detail menampilkan semua foto');
    }

    public function test_profil_and_aplikasi_multi_upload(): void
    {
        $this->actingAs($this->admin());

        $this->put(route('admin.profil.update'), [
            'name' => 'Islamic School Center',
            'images' => [UploadedFile::fake()->image('p1.jpg'), UploadedFile::fake()->image('p2.jpg')],
        ])->assertSessionHasNoErrors();
        $p = Profil::first();
        $this->assertCount(2, $p->images);
        $this->assertSame($p->images[0], $p->hero_image);
        $this->get(route('about'))->assertOk()->assertSee('/storage/' . $p->images[1], false);

        $this->put(route('admin.aplikasi.update'), [
            'name' => 'PRAYTIME',
            'images' => [UploadedFile::fake()->image('a1.jpg'), UploadedFile::fake()->image('a2.png')],
        ])->assertSessionHasNoErrors();
        $a = Aplikasi::first();
        $this->assertCount(2, $a->images);
        $this->assertSame($a->images[0], $a->image);
    }

    public function test_delete_removes_files(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.wawasan.store'), [
            'title' => 'T', 'category' => 'K', 'body' => 'B',
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ]);
        $item = Wawasan::firstOrFail();
        $paths = $item->images;

        $this->delete(route('admin.wawasan.destroy', $item));
        foreach ($paths as $p) {
            Storage::disk('public')->assertMissing($p);
        }
    }

    public function test_legacy_single_image_record_still_works(): void
    {
        $this->actingAs($this->admin());
        $item = Wawasan::create([
            'title' => 'Lama', 'slug' => 'lama-1', 'body' => 'B', 'is_published' => true, 'image' => 'seed/x.svg',
        ]);
        $this->assertSame(['seed/x.svg'], $item->photos);
        $this->get(route('admin.wawasan.edit', $item))->assertOk()->assertSee('/storage/seed/x.svg', false);
    }
}
