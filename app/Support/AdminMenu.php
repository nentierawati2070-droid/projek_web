<?php

namespace App\Support;

/**
 * Satu sumber untuk menu admin: dipakai sidebar, menu "+ Tambah", dan keterangan "Tampil di" tiap halaman.
 * Tiap menu punya: label, desc (isi menu), where (muncul di mana pada situs publik), public (rute situs).
 */
class AdminMenu
{
    public static function groups(): array
    {
        $groups = [
            ['label' => 'Ringkasan', 'items' => [
                ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'desc' => 'Pusat kontrol & ringkasan', 'route' => 'admin.dashboard', 'match' => ['admin.dashboard']],
            ]],
            ['label' => 'Konten situs', 'items' => [
                ['key' => 'wawasan', 'label' => 'Wawasan Keislaman', 'icon' => 'book-open', 'desc' => 'Kajian & bacaan Islam', 'where' => 'Halaman Wawasan Keislaman dan beranda', 'public' => 'wawasan.index', 'add' => true],
                ['key' => 'artikel', 'label' => 'Artikel', 'icon' => 'newspaper', 'desc' => 'Tulisan & opini', 'where' => 'Halaman Artikel dan beranda', 'public' => 'artikel.index', 'add' => true],
                ['key' => 'berita', 'label' => 'Berita Sekolah', 'icon' => 'radio', 'desc' => 'Kabar dari lingkungan sekolah', 'where' => 'Halaman Berita dan beranda', 'public' => 'berita.index', 'add' => true],
                ['key' => 'kegiatan', 'label' => 'Kegiatan', 'icon' => 'sparkles', 'desc' => 'Kegiatan sekolah + tanggal', 'where' => 'Halaman Kegiatan dan jadwal beranda', 'public' => 'kegiatan.index', 'add' => true],
                ['key' => 'agenda', 'label' => 'Agenda', 'icon' => 'calendar-days', 'desc' => 'Jadwal acara mendatang', 'where' => 'Halaman Agenda dan jadwal beranda', 'public' => 'agenda.index', 'add' => true],
                ['key' => 'galeri', 'label' => 'Galeri Dokumentasi', 'icon' => 'images', 'desc' => 'Album foto kegiatan', 'where' => 'Halaman Galeri (satu album = banyak foto)', 'public' => 'galeri.index', 'add' => true],
                ['key' => 'kehadiran', 'label' => 'Kelola Kehadiran', 'icon' => 'clipboard-check', 'desc' => 'Rekap kehadiran siswa & kegiatan', 'where' => 'Panel Admin Kehadiran Siswa', 'route' => 'admin.kehadiran.index', 'match' => ['admin.kehadiran.*']],
            ]],
            ['label' => 'FDI & eskul', 'items' => [
                ['key' => 'fdi-profil', 'label' => 'Tentang FDI', 'icon' => 'book-heart', 'desc' => 'Cerita, visi, misi & foto FDI', 'where' => 'Menu FDI → Tentang FDI (bagian atas)', 'public' => 'eskul.index', 'route' => 'admin.fdi-profil.edit', 'match' => ['admin.fdi-profil.*']],
                ['key' => 'eskul', 'label' => 'Eskul & Pembina', 'icon' => 'users', 'desc' => 'Daftar eskul, pembina, jadwal', 'where' => 'Menu FDI → Tentang FDI (bagian bawah)', 'public' => 'eskul.index', 'add' => true],
                ['key' => 'eskul-kegiatan', 'label' => 'Kegiatan FDI', 'icon' => 'calendar-plus', 'desc' => 'Jadwal & foto kegiatan FDI', 'where' => 'Menu FDI → Kegiatan FDI dan jadwal beranda', 'public' => 'fdi.kegiatan.index', 'add' => true],
            ]],
            ['label' => 'Halaman & profil', 'items' => [
                ['key' => 'profil', 'label' => 'Profil Sekolah', 'icon' => 'building-2', 'desc' => 'Nama, tagline, tentang, visi, misi', 'where' => 'Halaman Tentang Kami dan beranda', 'public' => 'about', 'route' => 'admin.profil.edit', 'match' => ['admin.profil.*']],
                ['key' => 'staf', 'label' => 'Guru & Staf', 'icon' => 'id-card', 'desc' => 'Foto & data pengajar', 'where' => 'Halaman About Me', 'public' => 'about-me', 'add' => true],
                ['key' => 'kontak', 'label' => 'Hubungi Kami', 'icon' => 'phone', 'desc' => 'Alamat, telepon, email, WhatsApp', 'where' => 'Halaman Kontak dan footer', 'public' => 'contact', 'route' => 'admin.kontak.edit', 'match' => ['admin.kontak.*']],
                ['key' => 'aplikasi', 'label' => 'Aplikasi PRAYTIME', 'icon' => 'smartphone', 'desc' => 'Info & foto aplikasi', 'where' => 'Halaman Aplikasi PRAYTIME', 'public' => 'aplikasi', 'route' => 'admin.aplikasi.edit', 'match' => ['admin.aplikasi.*']],
            ]],
            ['label' => 'Tampilan situs', 'items' => [
                ['key' => 'pengaturan', 'label' => 'Teks & Tampilan', 'icon' => 'settings', 'desc' => 'Teks beranda, judul halaman, logo, footer', 'where' => 'Seluruh situs publik', 'public' => 'home', 'route' => 'admin.pengaturan.edit', 'match' => ['admin.pengaturan.*']],
                ['key' => 'pengumuman', 'label' => 'Teks Berjalan', 'icon' => 'megaphone', 'desc' => 'Pengumuman di bilah atas', 'where' => 'Bilah paling atas semua halaman', 'public' => 'home', 'add' => true],
                ['key' => 'sholat', 'label' => 'Jam Sholat', 'icon' => 'clock', 'desc' => 'Jadwal & peringatan sholat', 'where' => 'Bilah atas dan halaman PRAYTIME', 'public' => 'aplikasi', 'route' => 'admin.sholat.edit', 'match' => ['admin.sholat.*']],
            ]],
            ['label' => 'Pesan & akun', 'items' => [
                ['key' => 'pesan', 'label' => 'Pesan Kontak', 'icon' => 'mail', 'desc' => 'Pesan pengunjung, balas via email', 'route' => 'admin.pesan.index', 'match' => ['admin.pesan.*']],
                ['key' => 'akun', 'label' => 'Akun Saya', 'icon' => 'user-round', 'desc' => 'Nama, foto & kata sandi Anda', 'route' => 'admin.akun.edit', 'match' => ['admin.akun.*']],
            ]],
        ];
/** @var \App\Models\Admin|null $currentUser */
        $currentUser = auth()->user();
        if ($currentUser && $currentUser->isMain()) {
            foreach ($groups as &$group) {
                if ($group['label'] === 'Pesan & akun') {
                    $group['items'][] = [
                        'key' => 'admins',
                        'label' => 'Kelola Admin',
                        'icon' => 'shield-check',
                        'desc' => 'Daftar & tambah admin',
                        'route' => 'admin.admins.index',
                        'match' => ['admin.admins.*']
                    ];
                }
            }
        }

        return $groups;
    }

    /** Semua item datar, dengan route & pola aktif yang sudah dilengkapi. */
    public static function items(): array
    {
        $out = [];

        foreach (self::groups() as $group) {
            foreach ($group['items'] as $item) {
                $item['route'] ??= 'admin.' . $item['key'] . '.index';
                $item['match'] ??= ['admin.' . $item['key'] . '.*'];
                $out[$item['key']] = $item;
            }
        }

        return $out;
    }

    public static function find(string $key): ?array
    {
        return self::items()[$key] ?? null;
    }

    /** Item untuk menu "+ Tambah". */
    public static function addItems(): array
    {
        return array_values(array_filter(self::items(), fn ($i) => $i['add'] ?? false));
    }
}
