<?php

namespace App\Support;

/**
 * Daftar teks situs publik yang bisa diubah admin (disimpan di tabel `settings`).
 * Mengosongkan isian = kembali ke teks bawaan di bawah ini.
 */
class SiteSettings
{
    public const GROUPS = [
        'beranda' => ['label' => 'Tampilan Beranda', 'icon' => 'layout-template', 'hint' => 'Teks di bagian atas dan panel beranda.'],
        'situs' => ['label' => 'Situs & Footer', 'icon' => 'globe', 'hint' => 'Nama situs, logo, deskripsi mesin pencari, footer, dan media sosial.'],
        'tentang' => ['label' => 'Halaman Tentang', 'icon' => 'info', 'hint' => 'Kotak "Est." di halaman Tentang Kami.'],
        'halaman' => ['label' => 'Judul Halaman', 'icon' => 'heading', 'hint' => 'Judul besar dan kalimat pengantar di bagian atas tiap halaman publik.'],
        'kontak' => ['label' => 'Hubungi Kami', 'icon' => 'mail', 'hint' => 'Halaman kontak dan jam layanan.', 'page' => false],
    ];

    private static ?array $defs = null;

    public static function definitions(): array
    {
        if (self::$defs !== null) {
            return self::$defs;
        }

        $d = [];
        $add = function (string $group, string $key, string $label, string $default = '', string $type = 'text', string $help = '', int $max = 255) use (&$d) {
            $d[$key] = compact('group', 'label', 'default', 'type', 'help', 'max');
        };

        // ---- Beranda
        $add('beranda', 'home.eyebrow', 'Label kecil di atas judul', 'Pusat Literasi & Aktivitas Keislaman');
        $add('beranda', 'home.title_1', 'Judul baris 1', 'Menyemai ilmu.');
        $add('beranda', 'home.title_2', 'Judul baris 2 (miring, berwarna emas)', 'Menumbuhkan iman.');
        $add('beranda', 'home.cta_primary', 'Tombol utama', 'Mulai belajar', 'text', 'Mengarah ke halaman Wawasan.', 40);
        $add('beranda', 'home.cta_secondary', 'Tombol kedua', 'Kenali kami', 'text', 'Mengarah ke halaman Tentang.', 40);
        $add('beranda', 'home.note_title', 'Catatan di bawah tombol — judul', 'Ruang tumbuh bersama', 'text', '', 60);
        $add('beranda', 'home.note_text', 'Catatan di bawah tombol — keterangan', 'untuk seluruh warga sekolah', 'text', '', 80);
        $add('beranda', 'home.quote', 'Kutipan di hero', 'Sebaik-baik kalian adalah yang belajar Al-Qur\'an dan mengajarkannya.', 'textarea', 'Tanpa tanda kutip; tanda kutip ditambahkan otomatis.', 300);
        $add('beranda', 'home.quote_source', 'Sumber kutipan', 'HR. Bukhari', 'text', '', 80);
        $add('beranda', 'home.agenda_label', 'Kartu agenda — label', 'Agenda terdekat', 'text', 'Isi kartu diambil otomatis dari jadwal terdekat.', 40);
        $add('beranda', 'home.agenda_empty', 'Kartu agenda — teks bila belum ada jadwal', 'Belum ada agenda mendatang', 'text', '', 80);
        $add('beranda', 'home.pillar_label', 'Kartu pilar — label', 'Pilar utama', 'text', '', 40);
        $add('beranda', 'home.pillar_text', 'Kartu pilar — isi', 'Ilmu · Iman · Amal', 'text', '', 60);
        $add('beranda', 'home.pillar_mark', 'Kartu pilar — simbol kecil', '٣', 'text', 'Satu karakter, misalnya angka Arab.', 3);
        $add('beranda', 'home.quick_1_title', 'Akses cepat 1 — judul', 'Wawasan', 'text', '', 30);
        $add('beranda', 'home.quick_1_text', 'Akses cepat 1 — keterangan', 'Al-Qur’an, Hadits, Fiqih & Akhlak', 'text', '', 70);
        $add('beranda', 'home.quick_2_title', 'Akses cepat 2 — judul', 'Agenda', 'text', '', 30);
        $add('beranda', 'home.quick_2_text', 'Akses cepat 2 — keterangan', 'Jadwal kegiatan mendatang', 'text', '', 70);
        $add('beranda', 'home.quick_3_title', 'Akses cepat 3 — judul', 'FDI', 'text', '', 30);
        $add('beranda', 'home.quick_3_text', 'Akses cepat 3 — keterangan', 'Bertumbuh dalam ukhuwah', 'text', '', 70);
        $add('beranda', 'home.quick_4_title', 'Akses cepat 4 — judul', 'PRAYTIME', 'text', '', 30);
        $add('beranda', 'home.quick_4_text', 'Akses cepat 4 — keterangan', 'Ibadah tepat pada waktunya', 'text', '', 70);
        $add('beranda', 'home.articles_eyebrow', 'Bagian artikel — label', 'Khazanah Islam', 'text', '', 40);
        $add('beranda', 'home.articles_title', 'Bagian artikel — judul', 'Bacaan yang menuntun langkah', 'text', '', 90);
        $add('beranda', 'home.panel_eyebrow', 'Panel jadwal — label', 'Bergerak dalam kebaikan', 'text', '', 40);
        $add('beranda', 'home.panel_title', 'Panel jadwal — judul', 'Belajar tidak berhenti di ruang kelas.', 'text', '', 90);
        $add('beranda', 'home.panel_text', 'Panel jadwal — paragraf', 'Program kami menghidupkan nilai Islam lewat pengalaman nyata: kajian, tahfidz, bakti sosial, dan kebersamaan.', 'textarea', '', 300);
        $add('beranda', 'home.panel_button', 'Panel jadwal — tombol', 'Jelajahi kegiatan', 'text', '', 40);
        $add('beranda', 'home.news_eyebrow', 'Bagian berita — label', 'Kabar Terkini', 'text', '', 40);
        $add('beranda', 'home.news_title', 'Bagian berita — judul', 'Dari lingkungan sekolah', 'text', '', 90);
        $add('beranda', 'home.cta_eyebrow', 'Panel ajakan — label', 'Terhubung dalam kebaikan', 'text', '', 40);
        $add('beranda', 'home.cta_title', 'Panel ajakan — judul', 'Ada pertanyaan atau gagasan?', 'text', '', 90);
        $add('beranda', 'home.cta_text', 'Panel ajakan — paragraf', 'Kami terbuka untuk kolaborasi, saran, dan silaturahmi.', 'text', '', 160);
        $add('beranda', 'home.cta_button', 'Panel ajakan — tombol', 'Hubungi kami', 'text', '', 40);

        // ---- Situs & footer
        $add('situs', 'site.brand_title', 'Nama situs (baris atas)', 'Islamic School', 'text', 'Tampil di navbar dan footer.', 40);
        $add('situs', 'site.brand_sub', 'Nama situs (baris bawah)', 'Center', 'text', '', 30);
        $add('situs', 'site.seo_description', 'Deskripsi untuk mesin pencari (SEO)', 'Islamic School Center — ruang belajar, bertumbuh, dan berkhidmat dalam nilai Islam.', 'textarea', 'Sekitar 120–160 karakter.', 200);
        $add('situs', 'site.footer_text', 'Teks footer', 'Ruang digital sekolah untuk menumbuhkan ilmu, iman, akhlak, dan kepedulian.', 'textarea', '', 220);
        $add('situs', 'site.copyright', 'Nama pada hak cipta', 'Islamic School Center', 'text', '', 80);
        $add('situs', 'site.footer_motto', 'Moto di footer', 'Ilmu • Iman • Amal', 'text', '', 60);
        $add('situs', 'site.instagram', 'Instagram (URL)', '', 'url', 'Kosongkan bila tidak dipakai; tautan hanya tampil bila diisi.');
        $add('situs', 'site.youtube', 'YouTube (URL)', '', 'url');
        $add('situs', 'site.facebook', 'Facebook (URL)', '', 'url');
        $add('situs', 'site.tiktok', 'TikTok (URL)', '', 'url');
        $add('situs', 'site.whatsapp', 'WhatsApp (URL, mis. https://wa.me/62812...)', '', 'url');

        // ---- Hubungi Kami (diatur di menu "Hubungi Kami")
        $add('kontak', 'contact.intro_title', 'Judul bagian kontak', 'Pintu kami selalu terbuka.', 'text', '', 90);
        $add('kontak', 'contact.intro_text', 'Paragraf pengantar', 'Kami akan merespons pesan Anda melalui email yang dicantumkan.', 'textarea', '', 300);
        $add('kontak', 'site.footer_hours', 'Jam layanan', 'Senin–Jumat, 08.00–16.00', 'text', 'Tampil di halaman kontak dan footer.', 80);
        $add('kontak', 'contact.whatsapp', 'Nomor WhatsApp', '', 'text', 'Contoh: 6281234567890 (kode negara tanpa +). Memunculkan tombol "Chat WhatsApp".', 20);
        $add('kontak', 'contact.map_url', 'Tautan Google Maps', '', 'url', 'Tempel tautan lokasi dari Google Maps. Memunculkan tombol "Buka peta".');

        // ---- Judul halaman publik
        $add('halaman', 'page.about.title', 'Halaman Tentang — judul', 'Tentang Kami', 'text', '', 80);
        $add('halaman', 'page.about.desc', 'Halaman Tentang — kalimat pengantar', 'Mengenal ruang tumbuh yang menyatukan ilmu, spiritualitas, dan kepedulian sosial.', 'textarea', '', 220);
        $add('halaman', 'page.about_me.title', 'Halaman About Me (guru & staf) — judul', 'About Me', 'text', '', 80);
        $add('halaman', 'page.about_me.desc', 'Halaman About Me (guru & staf) — kalimat pengantar', 'Mengenal para guru dan staf yang membersamai perjalanan belajar di Islamic School Center.', 'textarea', '', 220);
        $add('halaman', 'page.wawasan.title', 'Halaman Wawasan — judul', 'Wawasan Keislaman', 'text', '', 80);
        $add('halaman', 'page.wawasan.desc', 'Halaman Wawasan — kalimat pengantar', 'Bacaan terpilih untuk memperluas wawasan, memperhalus akhlak, dan menguatkan amal.', 'textarea', '', 220);
        $add('halaman', 'page.artikel.title', 'Halaman Artikel — judul', 'Artikel Keislaman', 'text', '', 80);
        $add('halaman', 'page.artikel.desc', 'Halaman Artikel — kalimat pengantar', 'Bacaan terpilih untuk memperluas wawasan, memperhalus akhlak, dan menguatkan amal.', 'textarea', '', 220);
        $add('halaman', 'page.kegiatan.title', 'Halaman Kegiatan — judul', 'Kegiatan Keislaman', 'text', '', 80);
        $add('halaman', 'page.kegiatan.desc', 'Halaman Kegiatan — kalimat pengantar', 'Bacaan terpilih untuk memperluas wawasan, memperhalus akhlak, dan menguatkan amal.', 'textarea', '', 220);
        $add('halaman', 'page.berita.title', 'Halaman Berita — judul', 'Berita Sekolah', 'text', '', 80);
        $add('halaman', 'page.berita.desc', 'Halaman Berita — kalimat pengantar', 'Bacaan terpilih untuk memperluas wawasan, memperhalus akhlak, dan menguatkan amal.', 'textarea', '', 220);
        $add('halaman', 'page.galeri.title', 'Halaman Galeri — judul', 'Galeri Dokumentasi', 'text', '', 80);
        $add('halaman', 'page.galeri.desc', 'Halaman Galeri — kalimat pengantar', 'Dokumentasi kegiatan sekolah. Buka satu album untuk melihat semua fotonya.', 'textarea', '', 220);
        $add('halaman', 'page.agenda.title', 'Halaman Agenda — judul', 'Agenda Mendatang', 'text', '', 80);
        $add('halaman', 'page.agenda.desc', 'Halaman Agenda — kalimat pengantar', 'Catat waktunya, hadirkan niat terbaik, dan bertumbuh bersama.', 'textarea', '', 220);
        $add('halaman', 'page.eskul.title', 'Halaman Tentang FDI — judul', 'Tentang FDI', 'text', '', 80);
        $add('halaman', 'page.eskul.desc', 'Halaman Tentang FDI — kalimat pengantar', 'Mengenal Forum Dakwah Islam dan eskul keislaman: tempat bertumbuh, berorganisasi, dan menebar manfaat dalam ukhuwah.', 'textarea', '', 220);
        $add('halaman', 'page.fdi_kegiatan.title', 'Halaman Kegiatan FDI — judul', 'Kegiatan FDI', 'text', '', 80);
        $add('halaman', 'page.fdi_kegiatan.desc', 'Halaman Kegiatan FDI — kalimat pengantar', 'Jadwal dan dokumentasi kegiatan Forum Dakwah Islam.', 'textarea', '', 220);
        $add('halaman', 'page.contact.title', 'Halaman Kontak — judul', 'Mari Terhubung', 'text', '', 80);
        $add('halaman', 'page.contact.desc', 'Halaman Kontak — kalimat pengantar', 'Sampaikan pertanyaan, gagasan, atau peluang kolaborasi kepada kami.', 'textarea', '', 220);

        // ---- Tentang
        $add('tentang', 'about.est_label', 'Kotak Est. — label', 'EST.', 'text', '', 20);
        $add('tentang', 'about.est_year', 'Kotak Est. — tahun', '2026', 'text', '', 10);
        $add('tentang', 'about.est_text', 'Kotak Est. — keterangan', 'Bergerak untuk pendidikan Islam yang relevan dan membumi.', 'textarea', '', 200);

        return self::$defs = $d;
    }

    public static function get(string $key): ?string
    {
        $def = self::definitions()[$key] ?? null;

        return Settings::get($key, $def['default'] ?? null);
    }

    public static function forGroup(string $group): array
    {
        return array_filter(self::definitions(), fn ($d) => $d['group'] === $group);
    }

    public static function rules(string $group): array
    {
        $rules = [];

        foreach (self::forGroup($group) as $key => $def) {
            $field = str_replace('.', '_', $key);
            $rules[$field] = match ($def['type']) {
                'url' => ['nullable', 'url', 'max:255'],
                default => ['nullable', 'string', 'max:' . $def['max']],
            };
        }

        return $rules;
    }

    /** Nama field form: titik diganti garis bawah (titik bermakna khusus pada nama input PHP). */
    public static function field(string $key): string
    {
        return str_replace('.', '_', $key);
    }
}
