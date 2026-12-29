<?php

namespace App\Http\Controllers\Admin;

use App\Models\Berita;

class BeritaController extends ResourceController
{
    protected string $model = Berita::class;

    protected string $route = 'berita';

    protected string $title = 'Berita';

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
        ],

        'excerpt' => [
            'label' => 'Ringkasan',
            'type' => 'textarea',
        ],

        'body' => [
            'label' => 'Isi Berita',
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
