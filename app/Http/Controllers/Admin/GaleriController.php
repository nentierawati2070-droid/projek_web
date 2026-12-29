<?php

namespace App\Http\Controllers\Admin;

use App\Models\Galeri;

class GaleriController extends ResourceController
{
    protected string $model = Galeri::class;

    protected string $route = 'galeri';

    protected string $title = 'Galeri';

    protected array $fields = [
        'title' => [
            'label' => 'Judul Foto',
            'required' => true,
        ],

        'category' => [
            'label' => 'Kategori',
            'required' => true,
        ],

        'description' => [
            'label' => 'Keterangan',
            'type' => 'textarea',
        ],

        'taken_at' => [
            'label' => 'Tanggal Dokumentasi',
            'type' => 'date',
            'help' => 'Klik ikon kalender untuk memilih tanggal.',
        ],

        'image' => [
            'label' => 'Foto',
            'type' => 'image',
            'aspect' => '4:3',
            'required' => true,
        ],

        'is_published' => [
            'label' => 'Publikasikan',
            'type' => 'checkbox',
        ],
    ];
}
