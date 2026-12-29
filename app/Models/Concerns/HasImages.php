<?php

namespace App\Models\Concerns;

/**
 * Model dengan banyak foto: kolom `images` (JSON array path) + kolom sampul (`image` / `hero_image`).
 * Pakai `$item->photos` untuk daftar semua foto (selalu array, fallback ke foto sampul lama).
 */
trait HasImages
{
    public function initializeHasImages(): void
    {
        $this->mergeCasts(['images' => 'array', 'image_captions' => 'array']);
    }

    public function coverColumn(): string
    {
        return property_exists($this, 'coverColumn') ? $this->coverColumn : 'image';
    }

    /** Keterangan satu foto (kosong bila tidak ada). */
    public function captionFor(string $path): string
    {
        $captions = $this->image_captions;

        return is_array($captions) ? (string) ($captions[$path] ?? '') : '';
    }

    /** path => keterangan untuk semua foto yang ada. */
    public function getCaptionsAttribute(): array
    {
        $out = [];
        foreach ($this->photos as $path) {
            $out[$path] = $this->captionFor($path);
        }

        return $out;
    }

    public function getPhotosAttribute(): array
    {
        $list = $this->images;

        if (! is_array($list) || $list === []) {
            $cover = $this->getAttribute($this->coverColumn());
            $list = $cover ? [$cover] : [];
        }

        return array_values(array_filter($list));
    }
}
