<?php

use App\Support\SiteSettings;

if (! function_exists('site')) {
    /** Teks situs yang bisa diubah admin: site('home.title_1'). */
    function site(string $key): ?string
    {
        return SiteSettings::get($key);
    }
}
