<?php

namespace App\Http\Controllers\Admin;

use App\Models\Artikel;

class ArtikelController extends ResourceController
{
    protected string $model = Artikel::class;

    protected string $route = 'artikel';

    protected string $title = 'Artikel';

    protected array $fields = [
        'title' => [
            'label' => 'Judul',
            'required' => true,
        ],

        'slug' => [
            'label' => 'Slug (boleh kosong)',
        ],

        'category' => [
            'label' => 'Kategori',
            'required' => true,
        ],

        'author' => [
            'label' => 'Penulis',
        ],

        'excerpt' => [
            'label' => 'Ringkasan',
            'type' => 'textarea',
        ],

        'body' => [
            'label' => 'Isi Artikel',
            'type' => 'textarea',
            'required' => true,
        ],

        'image' => [
            'label' => 'Gambar',
            'type' => 'image',
            'aspect' => '16:9',
        ],

        'published_at' => [
            'label' => 'Tanggal Publikasi',
            'type' => 'datetime-local',
        ],

        'is_published' => [
            'label' => 'Publikasikan',
            'type' => 'checkbox',
        ],
    ];
}
