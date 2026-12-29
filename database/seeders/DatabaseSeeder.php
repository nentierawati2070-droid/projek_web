<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Aplikasi;
use App\Models\Artikel;
use App\Models\Berita;
use App\Models\Eskul;
use App\Models\EskulKegiatan;
use App\Models\Galeri;
use App\Models\Kegiatan;
use App\Models\Profil;
use App\Models\Wawasan;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun administrator utama
        Admin::updateOrCreate(
            ['email' => 'admin@islamicschool.test'],
            [
                'name' => 'Administrator ISC',
                'username' => 'admin',
                'password' => Hash::make('Islamic123!'),
                'approved_at' => now(),
                'is_main' => true,
            ]
        );

        // Informasi profil website
        Profil::firstOrCreate(
            ['name' => 'Islamic School Center'],
            [
                'tagline' => 'Menata ilmu, menguatkan iman, membangun peradaban.',
                'about' => 'Islamic School Center adalah pusat pembelajaran dan aktivitas keislaman sekolah yang menghubungkan ilmu, ibadah, akhlak, dan pengabdian sosial dalam pengalaman yang relevan bagi generasi muda.',
                'vision' => 'Menjadi pusat pembinaan keislaman yang inspiratif, inklusif, dan berdampak.',
                'mission' => "Menguatkan literasi Islam yang bersumber tepercaya.\n"
                    . "Membiasakan ibadah dan akhlak mulia.\n"
                    . 'Menumbuhkan kepemimpinan serta kepedulian sosial.',
                'address' => 'Jl. Pendidikan Islam No. 12, Indonesia',
                'phone' => '+62 812 3456 7890',
                'email' => 'salam@islamicschoolcenter.id',
            ]
        );

        // Informasi aplikasi PRAYTIME
        Aplikasi::firstOrCreate(
            ['name' => 'PRAYTIME'],
            [
                'tagline' => 'Ibadah tepat waktu, hati lebih tertata.',
                'description' => 'PRAYTIME membantu siswa menjaga ritme ibadah melalui pengingat salat, agenda amal harian, dan inspirasi singkat yang mudah dipahami.',
                'version' => '1.0.0',
                'is_active' => true,
            ]
        );

        // Data konten website
        $this->seedArticles();
        $this->seedActivities();
        $this->seedNews();
        $this->seedInsights();
        $this->seedAgenda();
        $this->seedGallery();

        // Data kegiatan ekstrakurikuler
        Eskul::firstOrCreate(
            ['slug' => 'rohis-an-nur'],
            [
                'name' => 'ROHIS An-Nur',
                'description' => 'Rohani Islam An-Nur menjadi ruang belajar, berorganisasi, dan bertumbuh bersama bagi siswa. Kegiatan dirancang ramah, relevan, dan berorientasi pada akhlak.',
                'schedule' => 'Jumat, 13.30–15.30',
                'coach' => 'Ustaz Ahmad Fauzan, S.Pd.I.',
                'programs' => "Mentoring pekanan\n"
                    . "Tahsin dan tahfidz\n"
                    . "Jumat berbagi\n"
                    . "Pesantren kilat\n"
                    . 'Islamic Leadership Camp',
                'is_published' => true,
            ]
        );

        $this->seedFdiActivities();
    }

    /**
     * Membuat data artikel awal.
     */
    private function seedArticles(): void
    {
        $items = [
            [
                'Menjaga Niat dalam Setiap Langkah',
                'Akhlak',
                'Niat yang lurus menjadikan aktivitas harian bernilai ibadah.',
                'Niat adalah fondasi amal. Memperbarui niat sebelum belajar, bekerja, dan membantu sesama melatih hati untuk senantiasa terhubung kepada Allah. Mulailah dengan tujuan yang baik, lakukan dengan sungguh-sungguh, lalu serahkan hasilnya kepada-Nya.',
            ],
            [
                'Adab Menuntut Ilmu di Era Digital',
                'Inspirasi',
                'Teknologi memperluas akses ilmu, tetapi adab tetap menjadi penuntunnya.',
                'Memilih sumber yang tepercaya, menghormati guru, mencatat dengan teliti, dan mengamalkan ilmu merupakan bagian penting dari proses belajar. Di ruang digital, kita juga perlu menjaga etika berkomunikasi dan tidak menyebarkan informasi sebelum memeriksa kebenarannya.',
            ],
            [
                'Membangun Kebiasaan Membaca Al-Qur’an',
                'Al-Qur’an',
                'Langkah sederhana agar tilawah menjadi kebiasaan yang konsisten.',
                'Tetapkan waktu yang paling mudah dijaga, mulai dari porsi kecil, dan pahami maknanya. Konsistensi lebih utama daripada target besar yang hanya bertahan sesaat. Ajak teman atau keluarga agar perjalanan ini terasa lebih hangat.',
            ],
        ];

        foreach ($items as $index => $item) {
            Artikel::firstOrCreate(
                ['slug' => 'artikel-' . ($index + 1)],
                [
                    'title' => $item[0],
                    'category' => $item[1],
                    'author' => 'Tim Redaksi ISC',
                    'excerpt' => $item[2],
                    'body' => $item[3],
                    'is_published' => true,
                    'published_at' => now()->subDays(($index * 3) + 1),
                ]
            );
        }
    }

    /**
     * Membuat data kegiatan sekolah.
     */
    private function seedActivities(): void
    {
        $items = [
            [
                'Kajian Jumat: Pemuda yang Dicintai Allah',
                'Kajian',
                'Masjid Sekolah',
                'Kajian tematik dan sesi tanya jawab bersama pembina.',
            ],
            [
                'Gerakan Tahfidz Bersama',
                'Tahfidz',
                'Aula Utama',
                'Murajaah dan setoran hafalan dalam kelompok kecil.',
            ],
            [
                'Jumat Berbagi untuk Sesama',
                'Santunan',
                'Lingkungan Sekolah',
                'Aksi kepedulian sosial yang dikelola bersama siswa.',
            ],
        ];

        foreach ($items as $index => $item) {
            Kegiatan::firstOrCreate(
                ['slug' => 'kegiatan-' . ($index + 1)],
                [
                    'title' => $item[0],
                    'category' => $item[1],
                    'location' => $item[2],
                    'excerpt' => $item[3],
                    'body' => $item[3]
                        . ' Kegiatan ini terbuka bagi seluruh siswa dan dilaksanakan dengan pendampingan guru.',
                    'event_at' => now()->addDays(($index * 7) + 2),
                    'published_at' => now()->subDay(),
                    'is_published' => true,
                ]
            );
        }
    }

    /**
     * Membuat data berita sekolah.
     */
    private function seedNews(): void
    {
        $items = [
            [
                'Pembukaan Program Mentoring Semester Baru',
                'Program',
            ],
            [
                'Siswa ISC Raih Prestasi MTQ Tingkat Kota',
                'Prestasi',
            ],
            [
                'Masjid Sekolah Kini Hadir dengan Perpustakaan Mini',
                'Fasilitas',
            ],
        ];

        foreach ($items as $index => $item) {
            Berita::firstOrCreate(
                ['slug' => 'berita-' . ($index + 1)],
                [
                    'title' => $item[0],
                    'category' => $item[1],
                    'excerpt' => 'Kabar terbaru dari lingkungan Islamic School Center.',
                    'body' => 'Program ini merupakan bagian dari ikhtiar sekolah dalam menciptakan lingkungan belajar yang beriman, berilmu, dan saling mendukung. Seluruh warga sekolah berperan aktif dalam pelaksanaannya.',
                    'published_at' => now()->subDays($index + 1),
                    'is_published' => true,
                ]
            );
        }
    }

    /**
     * Membuat data wawasan keislaman.
     */
    private function seedInsights(): void
    {
        $categories = [
            'Al-Qur’an',
            'Hadits',
            'Akhlak',
            'Fiqih',
            'Sejarah Islam',
            'Inspirasi',
        ];

        foreach ($categories as $index => $category) {
            Wawasan::firstOrCreate(
                ['slug' => 'wawasan-' . ($index + 1)],
                [
                    'title' => 'Mengenal ' . $category . ' dalam Kehidupan',
                    'category' => $category,
                    'excerpt' => 'Pengantar ringkas dan kontekstual untuk pelajar.',
                    'body' => 'Islam mengajarkan keseimbangan antara pengetahuan, keyakinan, dan perbuatan. Materi ini mengajak kita memahami dasar-dasar penting serta menerapkannya secara bijak dalam kehidupan sehari-hari.',
                    'published_at' => now()->subDays($index),
                    'is_published' => true,
                ]
            );
        }
    }

    /**
     * Membuat data agenda sekolah.
     */
    private function seedAgenda(): void
    {
        $items = [
            ['Kajian Jumat', 'Masjid Sekolah', 3],
            ['Tahsin Bersama', 'Ruang Multimedia', 8],
            ['Jumat Berbagi', 'Halaman Sekolah', 14],
        ];

        foreach ($items as $item) {
            Agenda::firstOrCreate(
                ['title' => $item[0]],
                [
                    'description' => 'Kegiatan terbuka untuk seluruh siswa.',
                    'location' => $item[1],
                    'start_at' => now()
                        ->addDays($item[2])
                        ->setTime(13, 30),
                    'end_at' => now()
                        ->addDays($item[2])
                        ->setTime(15, 0),
                    'is_published' => true,
                ]
            );
        }
    }

    /**
     * Membuat data galeri awal.
     */
    private function seedGallery(): void
    {
        $items = [
            ['Kebersamaan Kajian Jumat', 'Kajian'],
            ['Setoran Hafalan Pilihan', 'Tahfidz'],
            ['Paket Kebaikan untuk Warga', 'Sosial'],
            ['Pesantren Kilat Ramadan', 'Ramadan'],
        ];

        foreach ($items as $index => $item) {
            Galeri::firstOrCreate(
                ['title' => $item[0]],
                [
                    'category' => $item[1],
                    'description' => 'Dokumentasi kegiatan siswa Islamic School Center.',
                    'image' => 'seed/gallery-' . ($index + 1) . '.svg',
                    'taken_at' => now()->subDays($index * 5),
                    'is_published' => true,
                ]
            );
        }
    }

    /**
     * Membuat data kegiatan FDI.
     */
    private function seedFdiActivities(): void
    {
        $eskul = Eskul::first();

        $items = [
            [
                'Kajian Perdana Forum Dakwah Islam',
                'Masjid Sekolah',
                12,
            ],
            [
                'Pelatihan Dai Muda',
                'Aula Utama',
                20,
            ],
        ];

        foreach ($items as $item) {
            EskulKegiatan::firstOrCreate(
                ['title' => $item[0]],
                [
                    'eskul_id' => $eskul?->id,
                    'location' => $item[1],
                    'event_at' => now()
                        ->addDays($item[2])
                        ->setTime(13, 30),
                    'description' => 'Kegiatan FDI terbuka bagi seluruh siswa.',
                    'is_published' => true,
                ]
            );
        }
    }
}
