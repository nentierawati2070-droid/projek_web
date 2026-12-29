<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Upload banyak foto.
 * Form mengirim:  images[]        = file baru
 *                 remove_images[] = path foto lama yang ingin dihapus
 * Hasil: ['images' => [...semua path], '<kolom sampul>' => foto pertama]
 */
trait HandlesImages
{
    protected function imageRules(): array
    {
        return [
            'images' => ['nullable', 'array', 'max:20'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['string'],
            'images_order' => ['nullable', 'string', 'max:5000'],
            'images_captions' => ['nullable', 'string', 'max:20000'],
        ];
    }

    protected function imageMessages(): array
    {
        return [
            'images.max' => 'Maksimal 20 foto sekali unggah.',
            'images.*.image' => 'File harus berupa gambar.',
            'images.*.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'images.*.max' => 'Ukuran tiap foto maksimal 3 MB.',
            'images.*.uploaded' => 'Foto gagal diunggah. Periksa batas upload_max_filesize / post_max_size di php.ini.',
        ];
    }

    protected function syncImages(
        Request $request,
        ?object $item,
        string $cover = 'image',
        bool $required = false
    ): array {
        $existing = $item && $item->exists ? $item->photos : [];

        $remove = array_intersect((array) $request->input('remove_images', []), $existing);
        $kept = array_values(array_diff($existing, $remove));

        // index = urutan file di images[] (sama dengan token "n:<index>" pada images_order)
        $new = [];
        foreach (array_values((array) $request->file('images', [])) as $i => $file) {
            if ($file && $file->isValid()) {
                $new[$i] = $file->store('uploads', 'public');
            }
        }

        $all = $this->orderImages($request->input('images_order'), $kept, $new);

        if (count($all) > 20) {
            foreach ($new as $path) {
                Storage::disk('public')->delete($path);
            }

            throw ValidationException::withMessages(['images' => 'Maksimal 20 foto per konten.']);
        }

        if ($required && $all === []) {
            // batalkan file yang sempat tersimpan (tidak ada, tapi aman)
            throw ValidationException::withMessages([
                'images' => 'Minimal satu foto wajib diunggah.',
            ]);
        }

        // Hapus file fisik hanya setelah validasi lolos
        foreach ($remove as $path) {
            $this->deleteImageFile($path);
        }

        return [
            'images' => $all === [] ? null : $all,
            $cover => $all[0] ?? null,
            'image_captions' => $this->captionsFor($request, $item, $all, $kept, $new) ?: null,
        ];
    }

    /**
     * Keterangan per foto. images_captions = JSON {"e:<path lama>": "teks", "n:<index file baru>": "teks"}.
     * Foto lama yang tidak disebut mempertahankan keterangan sebelumnya.
     */
    private function captionsFor(Request $request, ?object $item, array $all, array $kept, array $new): array
    {
        $incoming = json_decode((string) $request->input('images_captions'), true);
        $incoming = is_array($incoming) ? $incoming : null;
        $old = ($item && $item->exists && isset($item->image_captions) && is_array($item->image_captions)) ? $item->image_captions : [];

        $out = [];
        foreach ($all as $path) {
            $token = in_array($path, $kept, true) ? 'e:' . $path : 'n:' . array_search($path, $new, true);
            $text = ($incoming !== null && array_key_exists($token, $incoming)) ? $incoming[$token] : ($old[$path] ?? '');
            $text = trim(mb_substr(strip_tags((string) $text), 0, 200));

            if ($text !== '') {
                $out[$path] = $text;
            }
        }

        return $out;
    }

    /**
     * Susun urutan akhir foto. images_order = JSON ["e:<path lama>", "n:<index file baru>", ...].
     * Tanpa images_order: foto lama dulu, lalu yang baru. Yang tidak disebut tetap disertakan.
     */
    private function orderImages(?string $json, array $kept, array $new): array
    {
        $order = json_decode((string) $json, true);

        if (! is_array($order)) {
            return array_merge($kept, array_values($new));
        }

        $all = [];
        foreach ($order as $token) {
            $token = (string) $token;

            if (str_starts_with($token, 'e:') && in_array(substr($token, 2), $kept, true)) {
                $all[] = substr($token, 2);
            } elseif (str_starts_with($token, 'n:') && isset($new[(int) substr($token, 2)])) {
                $all[] = $new[(int) substr($token, 2)];
            }
        }

        foreach (array_merge($kept, array_values($new)) as $path) {
            if (! in_array($path, $all, true)) {
                $all[] = $path;
            }
        }

        return array_values(array_unique($all));
    }

    protected function deleteAllImages(Model $item): void
    {
        foreach ((array) ($item->photos ?? []) as $path) { // model tanpa foto (mis. Pengumuman) -> tidak ada yang dihapus
            $this->deleteImageFile($path);
        }
    }

    protected function deleteImageFile(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'seed/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
