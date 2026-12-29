<?php

namespace App\Http\Controllers\Admin;

use App\Models\Pengumuman;

class PengumumanController extends ResourceController
{
    protected string $model = Pengumuman::class;

    protected string $route = 'pengumuman';

    protected string $title = 'Pengumuman';

    protected array $fields = [
        'text' => [
            'label' => 'Teks pengumuman',
            'type' => 'textarea',
            'required' => true,
            'max' => 255,
            'help' => 'Tampil sebagai teks berjalan di bilah atas situs. Cukup satu kalimat singkat.',
        ],

        'sort_order' => [
            'label' => 'Urutan tampil',
            'type' => 'number',
            'default' => 0,
            'help' => 'Angka kecil tampil lebih dulu. Pada angka yang sama, yang terbaru tampil lebih dulu.',
        ],

        'starts_at' => [
            'label' => 'Mulai tayang',
            'type' => 'datetime-local',
            'help' => 'Kosongkan bila langsung tayang.',
        ],

        'ends_at' => [
            'label' => 'Selesai tayang',
            'type' => 'datetime-local',
            'help' => 'Kosongkan bila tayang tanpa batas.',
        ],

        'is_active' => [
            'label' => 'Aktif (tampil di bilah atas)',
            'type' => 'checkbox',
            'default' => true,
        ],
    ];
}
