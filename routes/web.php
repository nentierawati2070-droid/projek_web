<?php

use App\Http\Controllers\Admin\{AgendaController, AplikasiController, ArtikelController, AuthController, BeritaController, DashboardController, EskulController, EskulKegiatanController, GaleriController, KehadiranController, KegiatanController, PengaturanController, PengumumanController, PesanController, QuickActionController, ProfilController, SholatController, StafController, WawasanController};
use App\Http\Controllers\PublicController;
use App\Support\ServerClock;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/tentang', 'about')->name('about');
    Route::get('/wawasan-keislaman', 'wawasan')->name('wawasan.index');
    Route::get('/wawasan-keislaman/{wawasan:slug}', 'wawasanShow')->name('wawasan.show');
    Route::get('/artikel', 'artikel')->name('artikel.index');
    Route::get('/artikel/{artikel:slug}', 'artikelShow')->name('artikel.show');
    Route::get('/kegiatan', 'kegiatan')->name('kegiatan.index');
    Route::get('/kegiatan/{kegiatan:slug}', 'kegiatanShow')->name('kegiatan.show');
    Route::get('/berita', 'berita')->name('berita.index');
    Route::get('/berita/{berita:slug}', 'beritaShow')->name('berita.show');
    Route::get('/galeri', 'galeri')->name('galeri.index');
    Route::get('/galeri/{galeri}', 'galeriShow')->whereNumber('galeri')->name('galeri.show');
    Route::get('/kegiatan-fdi', 'fdiKegiatan')->name('fdi.kegiatan.index');
    Route::get('/kegiatan-fdi/{kegiatan}', 'fdiKegiatanShow')->whereNumber('kegiatan')->name('fdi.kegiatan.show');
    Route::get('/agenda', 'agenda')->name('agenda.index');
    Route::get('/eskul-keislaman', 'eskul')->name('eskul.index');
    Route::get('/tentang-saya', 'aboutMe')->name('about-me');
    Route::get('/unduh-aplikasi', 'aplikasi')->name('aplikasi');
    Route::get('/kontak', 'contact')->name('contact');
    Route::post('/kontak', 'contactStore')->name('contact.store');
});

// Jam server + jadwal sholat untuk sinkronisasi bilah atas (tanpa cache)
Route::get('/api/waktu', fn () => response()->json(ServerClock::payload())
    ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0'))->name('api.waktu');

// Rute cadangan untuk foto: dipakai bila `php artisan storage:link` belum dijalankan / gagal (mis. di Windows).
// Bila symlink ada, server web menyajikan file langsung dan rute ini tidak tersentuh.
Route::get('/storage/{path}', function (string $path) {
    $disk = Storage::disk('public');

    abort_if(str_contains($path, '..') || ! $disk->exists($path), 404);

    return $disk->response($path, null, ['Cache-Control' => 'public, max-age=86400']);
})->where('path', '.*')->name('storage.fallback');

// URL lama tetap hidup (301) supaya tautan yang sudah tersebar tidak mati
Route::redirect('/about-me', '/tentang-saya', 301);
Route::redirect('/download-aplikasi', '/unduh-aplikasi', 301);

// Pintu masuk tunggal ke panel admin
Route::redirect('/admin', '/admin/dashboard');
Route::redirect('/login', '/admin/login')->name('login');

Route::prefix('admin')->middleware('json-redirect')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->name('login.store');
        Route::get('/daftar', [AuthController::class, 'registerForm'])->name('register');
        Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
    });

    // Middleware prevent-back-history ditambahkan di sini
    Route::middleware(['auth', 'admin', 'prevent-back-history'])->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::resources([
            'wawasan' => WawasanController::class,
            'artikel' => ArtikelController::class,
            'kegiatan' => KegiatanController::class,
            'berita' => BeritaController::class,
            'galeri' => GaleriController::class,
            'agenda' => AgendaController::class,
            'eskul' => EskulController::class,
            'eskul-kegiatan' => EskulKegiatanController::class,
            'staf' => StafController::class,
            'pengumuman' => PengumumanController::class
        ]);

        // Route Tambahan: Kelola Kehadiran Siswa
        Route::get('/kehadiran', [KehadiranController::class, 'index'])->name('kehadiran.index');
        Route::get('/kehadiran/{id}', [KehadiranController::class, 'show'])->name('kehadiran.show');
        Route::delete('/kehadiran/{id}', [KehadiranController::class, 'destroy'])->name('kehadiran.destroy');

        Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
        Route::put('/pengaturan/{group}', [PengaturanController::class, 'update'])->where('group', 'beranda|situs|tentang|halaman')->name('pengaturan.update');
        Route::get('/jam-sholat', [SholatController::class, 'edit'])->name('sholat.edit');
        Route::put('/jam-sholat', [SholatController::class, 'update'])->name('sholat.update');
        Route::put('/jam-sholat/hari/{tanggal}', [SholatController::class, 'day'])->where('tanggal', '\d{4}-\d{2}-\d{2}')->name('sholat.day');
        Route::delete('/jam-sholat/hari/{tanggal}', [SholatController::class, 'resetDay'])->where('tanggal', '\d{4}-\d{2}-\d{2}')->name('sholat.reset');
        Route::get('/akun', [\App\Http\Controllers\Admin\AkunController::class, 'edit'])->name('akun.edit');
        Route::put('/akun', [\App\Http\Controllers\Admin\AkunController::class, 'update'])->name('akun.update');
        Route::put('/admins-pendaftaran', [\App\Http\Controllers\Admin\AdminController::class, 'registration'])->name('admins.registration');
        Route::patch('/admins/{admin}/setujui', [\App\Http\Controllers\Admin\AdminController::class, 'approve'])->name('admins.approve');
        Route::resource('admins', \App\Http\Controllers\Admin\AdminController::class)->except('show');
        Route::get('/kontak', [\App\Http\Controllers\Admin\KontakController::class, 'edit'])->name('kontak.edit');
        Route::put('/kontak', [\App\Http\Controllers\Admin\KontakController::class, 'update'])->name('kontak.update');
        Route::get('/tentang-fdi', [\App\Http\Controllers\Admin\FdiProfilController::class, 'edit'])->name('fdi-profil.edit');
        Route::put('/tentang-fdi', [\App\Http\Controllers\Admin\FdiProfilController::class, 'update'])->name('fdi-profil.update');
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
        Route::get('/aplikasi', [AplikasiController::class, 'edit'])->name('aplikasi.edit');
        Route::put('/aplikasi', [AplikasiController::class, 'update'])->name('aplikasi.update');
        Route::get('/pesan', [PesanController::class, 'index'])->name('pesan.index');
        Route::get('/pesan/{pesan}', [PesanController::class, 'show'])->name('pesan.show');
        Route::patch('/pesan/{pesan}/baca', [PesanController::class, 'toggleRead'])->name('pesan.read');
        Route::patch('/{resource}/{id}/toggle', [QuickActionController::class, 'toggle'])->where('resource', 'wawasan|artikel|kegiatan|berita|agenda|eskul|eskul-kegiatan|pengumuman')->where('id', '\d+')->name('toggle');
        Route::delete('/pesan/{pesan}', [PesanController::class, 'destroy'])->name('pesan.destroy');
    });
});
