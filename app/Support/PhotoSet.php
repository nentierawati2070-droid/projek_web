<?php

namespace App\Support;

/** Pembungkus sederhana agar daftar foto non-model (mis. logo di pengaturan) bisa dipakai <x-image-upload> dan HandlesImages. */
class PhotoSet
{
    public bool $exists = true;

    public array $photos;

    public function __construct(?string $path = null)
    {
        $this->photos = $path ? [$path] : [];
    }
}
