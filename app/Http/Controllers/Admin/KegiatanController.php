<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kegiatan;

class KegiatanController extends ResourceController
{
    protected string $model = Kegiatan::class;

    protected string $route = 'kegiatan';

    protected string $title = 'Kegiatan';


    protected array $fields = [
        'title' => [
            'label' => 'Nama Kegiatan',
            'required' => true,
        ],

        'slug' => [
            'label' => 'Slug (boleh kosong)',
        ],

        'category' => [
            'label' => 'Kategori',
        ],

        'location' => [
            'label' => 'Lokasi',
        ],

        'event_at' => [
            'label' => 'Waktu Kegiatan',
            'type' => 'datetime-local',
        ],

        'excerpt' => [
            'label' => 'Ringkasan',
            'type' => 'textarea',
        ],

        'body' => [
            'label' => 'Detail Kegiatan',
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
