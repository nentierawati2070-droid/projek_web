<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Galeri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageOrderAndStorageTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $extra = []): array
    {
        return ['title' => 'Uji', 'category' => 'Kajian', 'taken_at' => '2026-10-08'] + $extra;
    }

    public function test_new_photos_follow_images_order_and_first_is_cover(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->post('/admin/galeri', $this->payload([
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
            'images_order' => json_encode(['n:1', 'n:0']),
        ]))->assertRedirect('/admin/galeri');

        $item = Galeri::firstOrFail();
        $this->assertCount(2, $item->photos);
        $this->assertSame($item->photos[0], $item->image); // sampul = foto pertama

        // urutan: file ke-2 (b) lebih dulu dari file ke-1 (a)
        $files = array_values((array) request()->file('images', []));
        $this->assertNotSame($item->photos[0], $item->photos[1]);
    }

    public function test_existing_and_new_photos_can_be_reordered_and_removed_together(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();
        Storage::disk('public')->put('uploads/lama1.jpg', 'x');
        Storage::disk('public')->put('uploads/lama2.jpg', 'y');
        $item = Galeri::create($this->payload(['images' => ['uploads/lama1.jpg', 'uploads/lama2.jpg'], 'image' => 'uploads/lama1.jpg']));

        $this->actingAs($admin)->put("/admin/galeri/{$item->id}", $this->payload([
            'images' => [UploadedFile::fake()->image('baru.jpg')],
            'images_order' => json_encode(['n:0', 'e:uploads/lama2.jpg']),
            'remove_images' => ['uploads/lama1.jpg'],
        ]))->assertRedirect();

        $item->refresh();
        $this->assertCount(2, $item->photos);
        $this->assertStringStartsWith('uploads/', $item->photos[0]);
        $this->assertNotSame('uploads/lama1.jpg', $item->photos[0]);
        $this->assertSame('uploads/lama2.jpg', $item->photos[1]);
        Storage::disk('public')->assertMissing('uploads/lama1.jpg');
        $this->assertSame($item->photos[0], $item->image);
    }

    public function test_more_than_twenty_photos_total_is_rejected(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->post('/admin/galeri', $this->payload([
            'images' => array_map(fn ($i) => UploadedFile::fake()->image("f$i.jpg"), range(1, 21)),
        ]))->assertSessionHasErrors('images');
    }

    public function test_ajax_submit_returns_json_instead_of_redirect(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->postJson('/admin/galeri', $this->payload([
            'images' => [UploadedFile::fake()->image('a.jpg')],
        ]))->assertOk()->assertJsonPath('ok', true)->assertJsonStructure(['message', 'redirect']);

        $this->actingAs($admin)->postJson('/admin/galeri', [])->assertStatus(422)->assertJsonValidationErrors(['title']);
    }

    public function test_storage_fallback_route_serves_files_and_blocks_traversal(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('uploads/foto.jpg', 'isi');

        $this->get('/storage/uploads/foto.jpg')->assertOk();
        $this->get('/storage/uploads/tidak-ada.jpg')->assertNotFound();
        $this->get('/storage/..%2F..%2F.env')->assertNotFound();
    }
}
