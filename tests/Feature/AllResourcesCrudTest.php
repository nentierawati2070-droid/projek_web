<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use ReflectionClass;
use Tests\TestCase;

/** Setiap jenis konten admin: tambah (hanya isian wajib), tambah (semua isian), buka edit, ubah, hapus. */
class AllResourcesCrudTest extends TestCase
{
    use RefreshDatabase;

    private const RESOURCES = [
        'wawasan' => \App\Http\Controllers\Admin\WawasanController::class,
        'artikel' => \App\Http\Controllers\Admin\ArtikelController::class,
        'kegiatan' => \App\Http\Controllers\Admin\KegiatanController::class,
        'berita' => \App\Http\Controllers\Admin\BeritaController::class,
        'galeri' => \App\Http\Controllers\Admin\GaleriController::class,
        'agenda' => \App\Http\Controllers\Admin\AgendaController::class,
        'eskul' => \App\Http\Controllers\Admin\EskulController::class,
        'eskul-kegiatan' => \App\Http\Controllers\Admin\EskulKegiatanController::class,
        'staf' => \App\Http\Controllers\Admin\StafController::class,
        'pengumuman' => \App\Http\Controllers\Admin\PengumumanController::class,
    ];

    private function fields(string $controller): array
    {
        $ref = new ReflectionClass($controller);
        $prop = $ref->getProperty('fields');
        $prop->setAccessible(true);

        return $prop->getValue((new ReflectionClass($controller))->newInstanceWithoutConstructor());
    }

    private function payload(array $fields, bool $onlyRequired, string $tag): array
    {
        $out = [];

        foreach ($fields as $name => $field) {
            $type = $field['type'] ?? 'text';
            if ($type === 'image') {
                if ($field['required'] ?? false) {
                    $out['images'] = [\Illuminate\Http\UploadedFile::fake()->image('uji.jpg')];
                }
                continue;
            }
            if ($onlyRequired && ! ($field['required'] ?? false)) continue;

            $out[$name] = match ($type) {
                'datetime-local' => now()->addDays(5)->format('Y-m-d\TH:i'),
                'date' => now()->addDays(5)->format('Y-m-d'),
                'number' => '3',
                'checkbox' => '1',
                'textarea' => "Isi {$tag} " . str_repeat('uji ', 5),
                'email' => 'uji@contoh.test',
                'url' => 'https://contoh.test',
                default => "Uji {$tag} {$name}",
            };
        }

        return $out;
    }

    /** @dataProvider resources */
    public function test_full_crud_cycle(string $route): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();
        $controller = self::RESOURCES[$route];
        $fields = $this->fields($controller);
        $model = (new ReflectionClass($controller))->getProperty('model');
        $model->setAccessible(true);
        $class = $model->getValue((new ReflectionClass($controller))->newInstanceWithoutConstructor());

        foreach ([true, false] as $onlyRequired) {
            $this->actingAs($admin)->get("/admin/{$route}/create")->assertOk();

            $before = $class::count();
            $this->actingAs($admin)->post("/admin/{$route}", $this->payload($fields, $onlyRequired, 'baru'))
                ->assertSessionHasNoErrors()->assertRedirect("/admin/{$route}");
            $this->assertSame($before + 1, $class::count(), "{$route}: tambah (onlyRequired=" . var_export($onlyRequired, true) . ')');

            $item = $class::latest('id')->first();
            $this->actingAs($admin)->get("/admin/{$route}")->assertOk();
            $this->actingAs($admin)->get("/admin/{$route}/{$item->id}")->assertOk();
            $this->actingAs($admin)->get("/admin/{$route}/{$item->id}/edit")->assertOk();
            $this->actingAs($admin)->get("/admin/{$route}/{$item->id}/edit?modal=1")->assertOk();

            $this->actingAs($admin)->put("/admin/{$route}/{$item->id}", $this->payload($fields, $onlyRequired, 'ubah'))
                ->assertSessionHasNoErrors()->assertRedirect();

            $this->actingAs($admin)->delete("/admin/{$route}/{$item->id}")->assertRedirect();
            $this->assertNull($class::find($item->id), "{$route}: hapus");
        }
    }

    public static function resources(): array
    {
        return array_map(fn ($r) => [$r], array_keys(self::RESOURCES));
    }
}
