<?php

namespace App\Providers;

use App\Models\Aplikasi;
use App\Models\Pengumuman;
use App\Support\Schedule;
use App\Support\ServerClock;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Tanggal & nama hari tampil dalam bahasa Indonesia
        Carbon::setLocale('id');
        app()->setLocale('id'); // pesan validasi berbahasa Indonesia (lang/id)

        // Seluruh aplikasi memakai zona waktu pilihan admin (WIB/WITA/WIT)
        $tz = ServerClock::timezone();
        config(['app.timezone' => $tz]);
        date_default_timezone_set($tz);

        // Waktu sholat untuk bilah informasi di semua halaman publik
        View::composer('layouts.public', function ($view) {
            $view->with('prayer', Aplikasi::prayerConfig());

            try {
                $view->with('announcements', Schedule::upcoming(3));
                $view->with('pengumuman', Pengumuman::tayang()->pluck('text'));
            } catch (\Throwable $e) {
                $view->with('announcements', collect());
                $view->with('pengumuman', collect());
            }
        });
    }
}
