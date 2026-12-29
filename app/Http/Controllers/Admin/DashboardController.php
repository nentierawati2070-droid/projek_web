<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{
    Agenda,
    Aplikasi,
    Artikel,
    Berita,
    EskulKegiatan,
    Galeri,
    Kegiatan,
    Pesan,
    Profil,
    Wawasan
};
use App\Support\{PrayerSchedule, Schedule, ServerClock};

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                'Wawasan' => Wawasan::count(),
                'Artikel' => Artikel::count(),
                'Kegiatan' => Kegiatan::count(),
                'Berita' => Berita::count(),
                'Galeri' => Galeri::count(),
                'Agenda' => Agenda::count(),
                'Kegiatan FDI' => EskulKegiatan::count(),
                'Pesan Baru' => Pesan::where('is_read', false)->count(),
            ],

            'prayer' => Aplikasi::prayerConfig(),
            'prayerSettings' => PrayerSchedule::settings(),
            'manualTimes' => Aplikasi::manualTimes(),
            'timezone' => ServerClock::timezone(),
            'pendingAdmins' => \App\Models\Admin::pending()->count(),
            'schedule' => Schedule::adminUpcoming(8),
            'announcements' => \App\Models\Pengumuman::query()->orderByDesc('id')->take(6)->get(),
            'recent' => Schedule::recentContent(8),
            'profil' => Profil::firstOrCreate(['name' => 'Islamic School Center']),
            'aplikasi' => Aplikasi::firstOrCreate(['name' => 'PRAYTIME']),

            'messages' => Pesan::latest()
                ->take(6)
                ->get(),
        ]);
    }
}
