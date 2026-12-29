<?php

namespace App\Http\Controllers\Admin;

use App\Models\Eskul;
use App\Models\EskulKegiatan;

class EskulKegiatanController extends ResourceController
{
    protected string $model = EskulKegiatan::class;

    protected string $route = 'eskul-kegiatan';

    protected string $title = 'Kegiatan FDI';


    protected array $fields = [
        'title' => [
            'label' => 'Nama Kegiatan',
            'required' => true,
        ],

        'event_at' => [
            'label' => 'Tanggal & Jam Kegiatan',
            'type' => 'datetime-local',
            'required' => true,
        ],

        'location' => [
            'label' => 'Lokasi',
        ],

        'description' => [
            'label' => 'Keterangan',
            'type' => 'textarea',
        ],

        'image' => [
            'label' => 'Dokumentasi / Poster',
            'type' => 'image',
            'aspect' => '16:9',
        ],

        'is_published' => [
            'label' => 'Publikasikan',
            'type' => 'checkbox',
        ],
    ];

    protected function resolvedFields(): array
    {
        // Pilih eskul/FDI pemilik kegiatan (opsional)
        $eskul = [
            'eskul_id' => [
                'label' => 'Eskul / FDI',
                'type' => 'select',
                'options' => Eskul::orderBy('name')->pluck('name', 'id')->all(),
                'placeholder' => 'Semua eskul / umum',
            ],
        ];

        return $eskul + $this->fields;
    }
}
