<?php

namespace App\Support;

use App\Models\Agenda;
use App\Models\EskulKegiatan;
use App\Models\Kegiatan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Jadwal gabungan (Kegiatan, Agenda, Kegiatan FDI) yang belum lewat.
 * Terdekat lebih dulu; yang sudah lewat otomatis tidak ikut. Acara yang dibuat sekarang
 * untuk tanggal jauh (misalnya bulan depan) langsung tampil.
 */
class Schedule
{
    public static function upcoming(int $limit = 10): Collection
    {
        $from = now()->startOfDay();

        $kegiatan = Kegiatan::published()
            ->whereNotNull('event_at')
            ->where('event_at', '>=', $from)
            ->orderBy('event_at')
            ->take($limit)
            ->get()
            ->map(fn ($i) => [
                'at' => $i->event_at,
                'label' => $i->category ?: 'Kegiatan',
                'title' => $i->title,
                'url' => route('kegiatan.show', $i),
            ]);

        $agenda = Agenda::published()
            ->where('start_at', '>=', $from)
            ->orderBy('start_at')
            ->take($limit)
            ->get()
            ->map(fn ($i) => [
                'at' => $i->start_at,
                'label' => 'Agenda',
                'title' => $i->title,
                'url' => route('agenda.index'),
            ]);

        $fdi = EskulKegiatan::published()
            ->upcoming()
            ->with('eskul')
            ->take($limit)
            ->get()
            ->map(fn ($i) => [
                'at' => $i->event_at,
                'label' => $i->eskul?->name ?: 'FDI',
                'title' => $i->title,
                'url' => route('fdi.kegiatan.show', $i),
            ]);

        return $kegiatan->concat($agenda)->concat($fdi)
            ->sortBy('at')
            ->take($limit)
            ->map(fn ($row) => $row + ['when' => self::relative($row['at'])])
            ->values();
    }

    /** Jadwal mendatang untuk dashboard admin: termasuk yang masih draf, lengkap dengan jenis & id untuk aksi cepat. */
    public static function adminUpcoming(int $limit = 8): Collection
    {
        $from = now()->startOfDay();
        $rows = collect();

        foreach ([
            ['kegiatan', 'Kegiatan', Kegiatan::class, 'event_at'],
            ['agenda', 'Agenda', Agenda::class, 'start_at'],
            ['eskul-kegiatan', 'Kegiatan FDI', EskulKegiatan::class, 'event_at'],
        ] as [$route, $label, $model, $column]) {
            $model::query()->whereNotNull($column)->where($column, '>=', $from)->orderBy($column)->take($limit)->get()
                ->each(fn ($i) => $rows->push([
                    'route' => $route,
                    'type' => $label,
                    'id' => $i->id,
                    'title' => $i->title,
                    'at' => $i->{$column},
                    'published' => (bool) $i->is_published,
                    'when' => self::relative($i->{$column}),
                ]));
        }

        return $rows->sortBy('at')->take($limit)->values();
    }

    /** Konten terbaru lintas jenis untuk dashboard (judul, status, tautan situs). */
    public static function recentContent(int $limit = 8): Collection
    {
        $rows = collect();

        foreach ([
            ['wawasan', 'Wawasan', \App\Models\Wawasan::class, 'wawasan.show'],
            ['artikel', 'Artikel', \App\Models\Artikel::class, 'artikel.show'],
            ['kegiatan', 'Kegiatan', Kegiatan::class, 'kegiatan.show'],
            ['berita', 'Berita', \App\Models\Berita::class, 'berita.show'],
        ] as [$route, $label, $model, $show]) {
            $model::query()->latest('updated_at')->take($limit)->get()->each(fn ($i) => $rows->push([
                'route' => $route,
                'type' => $label,
                'id' => $i->id,
                'title' => $i->title,
                'published' => (bool) $i->is_published,
                'updated' => $i->updated_at,
                'url' => route($show, $i),
            ]));
        }

        return $rows->sortByDesc('updated')->take($limit)->values();
    }

    /** "Hari ini", "Besok", atau "22 hari lagi". */
    public static function relative(Carbon $at): string
    {
        $days = (int) now()->startOfDay()->diffInDays($at->copy()->startOfDay(), false);

        return match (true) {
            $days <= 0 => 'Hari ini',
            $days === 1 => 'Besok',
            default => "{$days} hari lagi",
        };
    }
}
