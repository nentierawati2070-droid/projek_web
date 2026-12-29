<?php

namespace App\Http\Controllers\Admin;

use App\Models\Wawasan;

class WawasanController extends ResourceController
{
    protected string $model = Wawasan::class;

    protected string $route = 'wawasan';

    protected string $title = 'Wawasan Keislaman';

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

        'excerpt' => [
            'label' => 'Ringkasan',
            'type' => 'textarea',
        ],

        'body' => [
            'label' => 'Isi Wawasan',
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
