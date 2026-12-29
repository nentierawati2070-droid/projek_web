<?php

namespace App\Http\Controllers\Admin;

use App\Models\Staf;

class StafController extends ResourceController
{
    protected string $model = Staf::class;

    protected string $route = 'staf';

    protected string $title = 'About Me (Guru & Staff)';

    protected array $fields = [
        'name' => [
            'label' => 'Nama',
            'required' => true,
        ],

        'position' => [
            'label' => 'Jabatan / Peran',
        ],

        'bio' => [
            'label' => 'Deskripsi Singkat',
            'type' => 'textarea',
        ],

        'image' => [
            'label' => 'Foto',
            'type' => 'image',
            'aspect' => '3:4',
            'required' => true,
        ],

        'is_published' => [
            'label' => 'Publikasikan',
            'type' => 'checkbox',
        ],
    ];
}
