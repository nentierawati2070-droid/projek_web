<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Agenda, Artikel, Berita, Eskul, EskulKegiatan, Kegiatan, Pengumuman, Wawasan};

/** Aksi cepat dari dashboard: ubah status terbit/draf tanpa membuka form. */
class QuickActionController extends Controller
{
    /** resource => [model, kolom status] */
    private const MAP = [
        'wawasan' => [Wawasan::class, 'is_published'],
        'artikel' => [Artikel::class, 'is_published'],
        'kegiatan' => [Kegiatan::class, 'is_published'],
        'berita' => [Berita::class, 'is_published'],
        'agenda' => [Agenda::class, 'is_published'],
        'eskul' => [Eskul::class, 'is_published'],
        'eskul-kegiatan' => [EskulKegiatan::class, 'is_published'],
        'pengumuman' => [Pengumuman::class, 'is_active'],
    ];

    public function toggle(string $resource, int $id)
    {
        abort_unless(isset(self::MAP[$resource]), 404);

        [$model, $column] = self::MAP[$resource];
        $item = $model::findOrFail($id);
        $item->update([$column => ! $item->{$column}]);

        return back()->with('success', $item->{$column} ? 'Dipublikasikan.' : 'Dikembalikan ke draf.');
    }
}
