<?php

namespace App\Http\Controllers\Admin;

use App\Models\Eskul;

class EskulController extends ResourceController
{
    protected string $model = Eskul::class;

    protected string $route = 'eskul';

    protected string $title = 'Eskul / FDI';

    protected array $fields = [
        'name' => [
            'label' => 'Nama Eskul',
            'required' => true,
        ],

        'slug' => [
            'label' => 'Slug (boleh kosong)',
        ],

        'coach' => [
            'label' => 'Pembina',
        ],

        'schedule' => [
            'label' => 'Jadwal',
        ],

        'description' => [
            'label' => 'Profil',
            'type' => 'textarea',
            'required' => true,
        ],

        'programs' => [
            'label' => 'Program Kerja',
            'type' => 'textarea',
        ],

        'image' => [
            'label' => 'Dokumentasi',
            'type' => 'image',
            'aspect' => '1:1',
        ],

        'is_published' => [
            'label' => 'Publikasikan',
            'type' => 'checkbox',
        ],
    ];
}
