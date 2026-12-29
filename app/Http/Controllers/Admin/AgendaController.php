<?php

namespace App\Http\Controllers\Admin;

use App\Models\Agenda;

class AgendaController extends ResourceController
{
    protected string $model = Agenda::class;

    protected string $route = 'agenda';

    protected string $title = 'Agenda';


    protected array $fields = [
        'title' => [
            'label' => 'Nama Agenda',
            'required' => true,
        ],

        'description' => [
            'label' => 'Keterangan',
            'type' => 'textarea',
        ],

        'location' => [
            'label' => 'Lokasi',
        ],

        'start_at' => [
            'label' => 'Mulai',
            'type' => 'datetime-local',
            'required' => true,
        ],

        'end_at' => [
            'label' => 'Selesai',
            'type' => 'datetime-local',
        ],

        'image' => [
            'label' => 'Gambar',
            'type' => 'image',
            'aspect' => '16:9',
        ],

        'is_published' => [
            'label' => 'Publikasikan',
            'type' => 'checkbox',
        ],
    ];
}
