🕌 ISLAMIC SCHOOL CENTER — Web Application

«Islamic School Center adalah platform website informasi dan manajemen kegiatan keislaman yang dibangun menggunakan Laravel. Sistem ini menggabungkan halaman publik dan dashboard administrator untuk mengelola informasi sekolah, konten keislaman, kegiatan, agenda, serta berbagai kebutuhan administrasi website.»

---

📌 Daftar Isi

- Tentang Project
- Arsitektur Sistem
- Tech Stack
- Fitur Utama
  - 1. Halaman Publik
  - 2. Dashboard Administrator
  - 3. Manajemen Administrator
  - 4. Sistem PRAYTIME
- Struktur Repository
- Backend dan Database
- Authentication dan Authorization
- Keamanan Sistem
- Alur Kerja Aplikasi
- Instalasi dan Panduan Menjalankan
- Pengujian Aplikasi
- Dokumentasi Tambahan

---

📖 Tentang Project

Islamic School Center merupakan aplikasi website yang dirancang untuk menjadi pusat informasi dan pengelolaan kegiatan keislaman secara digital.

Sistem ini memiliki dua bagian utama, yaitu halaman publik untuk pengunjung dan dashboard administrator untuk pengelolaan seluruh konten website.

Tujuan pengembangan aplikasi ini adalah:

1. Pusat Informasi Terpadu: Menyediakan informasi profil, wawasan keislaman, artikel, berita, dan kegiatan sekolah.
2. Manajemen Konten: Memudahkan administrator menambah, mengubah, menghapus, dan mengelola informasi website.
3. Manajemen Administrator: Mengatur akun administrator dengan sistem persetujuan dan pembagian hak akses.
4. Dokumentasi Kegiatan: Menyediakan galeri untuk menampilkan dokumentasi kegiatan sekolah.
5. Informasi Jadwal Salat: Menyediakan fitur PRAYTIME untuk menampilkan informasi jadwal salat berdasarkan pengaturan waktu dan lokasi.

---

🏛️ Arsitektur Sistem

Aplikasi menggunakan arsitektur berbasis Laravel dengan pemisahan antara tampilan frontend, proses backend, dan penyimpanan database.

Frontend Layer

- Blade Template sebagai sistem tampilan.
- Tailwind CSS untuk styling.
- JavaScript untuk interaksi halaman.
- Vite untuk pengelolaan aset frontend.

Backend Layer

- Laravel sebagai framework utama.
- Controller untuk menangani request.
- Model untuk komunikasi dengan database.
- Routing untuk mengatur endpoint aplikasi.
- Middleware untuk pengaturan akses pengguna.

Database Layer

- MySQL sebagai sistem penyimpanan data.
- Migration untuk mengatur struktur tabel.
- Eloquent ORM untuk komunikasi antara Laravel dan database.

Storage Layer

- Laravel Storage untuk pengelolaan file.
- Penyimpanan gambar dan dokumentasi website.
- Pengelolaan file publik melalui konfigurasi storage.

---

🛠️ Tech Stack

Web Frontend

- Template Engine: Laravel Blade.
- Styling: Tailwind CSS 4.
- JavaScript: JavaScript untuk interaksi frontend.
- Asset Bundler: Vite.
- Icons: Lucide.

Web Backend

- Language: PHP.
- Framework: Laravel.
- Architecture: MVC (Model-View-Controller).
- Routing: Laravel Routing.
- Authentication: Sistem autentikasi administrator.
- Authorization: Middleware dan pembagian hak akses.
- Validation: Laravel Request Validation.

Database

- Database: MySQL.
- ORM: Laravel Eloquent.
- Schema Management: Laravel Migration.
- Initial Data: Database Seeder.

Development Tools

- Git dan GitHub untuk version control.
- Composer untuk dependency PHP.
- NPM untuk dependency frontend.
- Artisan CLI untuk perintah Laravel.
- VS Code sebagai code editor.

---

✨ Fitur Utama

1. Halaman Publik (Public Website)

Halaman publik merupakan bagian website yang dapat diakses oleh pengunjung untuk mendapatkan informasi mengenai Islamic School Center.

Beranda

- Menampilkan informasi utama website.
- Menampilkan konten dan informasi pilihan.
- Menjadi pusat navigasi menuju halaman lainnya.

Tentang

- Menampilkan profil Islamic School Center.
- Menyediakan informasi mengenai identitas dan tujuan lembaga.
- Menampilkan informasi guru dan staf.

Wawasan Keislaman

- Al-Qur'an.
- Hadits.
- Akhlak.
- Fiqih.
- Sejarah.
- Inspirasi.

Artikel dan Berita

- Menampilkan artikel keislaman.
- Menampilkan berita dan informasi terbaru.
- Menyediakan halaman detail konten.

Kegiatan

- Menampilkan berbagai kegiatan keislaman.
- Menyediakan informasi kegiatan sekolah.
- Menampilkan dokumentasi kegiatan.

Galeri

- Menampilkan dokumentasi foto.
- Mengelompokkan foto berdasarkan album.
- Menyediakan halaman detail album.

Agenda

- Menampilkan informasi jadwal kegiatan.
- Menyediakan detail agenda.
- Mempermudah pengunjung mengetahui kegiatan yang akan dilaksanakan.

Ekstrakurikuler FDI

- Menampilkan informasi kegiatan ekstrakurikuler keislaman.
- Menampilkan visi dan misi.
- Menyediakan informasi kegiatan FDI.

Kontak

- Menampilkan informasi alamat dan komunikasi.
- Menyediakan sarana komunikasi dengan pihak sekolah.

2. Dashboard Administrator (Private Dashboard)

Dashboard administrator digunakan untuk mengelola konten dan informasi website.

Fitur pengelolaan meliputi:

- Dashboard: Menampilkan ringkasan informasi dan statistik pengelolaan website.
- Manajemen Artikel: Menambah, mengubah, menghapus, dan mengelola artikel.
- Manajemen Berita: Mengelola informasi berita.
- Manajemen Galeri: Mengelola album dan dokumentasi foto.
- Manajemen Agenda: Mengatur informasi dan jadwal kegiatan.
- Manajemen Kegiatan: Mengelola informasi kegiatan keislaman.
- Manajemen FDI: Mengatur konten ekstrakurikuler FDI.
- Pengaturan Website: Mengatur informasi dan tampilan konten halaman publik.
- Manajemen Pesan: Mengelola pesan yang dikirimkan melalui halaman kontak.
- Manajemen PRAYTIME: Mengelola pengaturan informasi jadwal salat.

3. Manajemen Administrator

Sistem administrator menggunakan pembagian hak akses untuk menjaga keamanan pengelolaan website.

Admin Utama

- Memiliki hak akses tertinggi.
- Dapat mengelola administrator lain.
- Dapat menyetujui pendaftaran administrator.
- Dapat mengatur informasi akun administrator.
- Memiliki kewenangan pengelolaan akses.

Admin Biasa

- Mengelola konten sesuai hak akses.
- Mengelola informasi website.
- Tidak memiliki kewenangan khusus untuk mengelola admin utama.

Pendaftaran Administrator

- Menyediakan halaman pendaftaran administrator.
- Pendaftar harus menunggu persetujuan.
- Admin utama dapat menyetujui atau menolak pendaftaran.
- Akun yang disetujui memperoleh akses sesuai ketentuan sistem.

4. PRAYTIME (Prayer Time System)

PRAYTIME merupakan fitur informasi jadwal salat yang terintegrasi dalam website.

Fitur yang dijelaskan dalam dokumentasi:

- Pengaturan zona waktu WIB, WITA, dan WIT.
- Penyesuaian jadwal berdasarkan tanggal.
- Pengaturan lokasi dan metode perhitungan.
- Informasi waktu salat.
- Sinkronisasi jadwal melalui endpoint aplikasi.
- Penyesuaian waktu berdasarkan konfigurasi sistem.

---

📁 Struktur Repository

Project menggunakan struktur direktori Laravel yang memisahkan setiap bagian aplikasi.

islamic-school-center/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── lang/
│
├── public/
│
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
│
├── routes/
│   ├── web.php
│   └── console.php
│
├── storage/
│
├── tests/
│
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── phpunit.xml
├── vite.config.js
└── README.md

---

⚙️ Backend dan Database

Backend merupakan bagian yang menangani seluruh proses pengolahan data dan logika aplikasi.

Pada project ini, Laravel digunakan untuk menghubungkan frontend dengan database melalui sistem routing, controller, dan model.

Model

Model berfungsi sebagai penghubung antara aplikasi dengan tabel database menggunakan Eloquent ORM.

Controller

Controller bertugas menerima request, memproses logika aplikasi, melakukan validasi, dan menentukan respons yang akan diberikan.

Routing

Routing berfungsi mengatur alamat URL dan menghubungkan request pengguna dengan controller yang sesuai.

Migration

Migration digunakan untuk membuat dan mengatur struktur tabel database melalui kode PHP.

Seeder

Seeder digunakan untuk memasukkan data awal ke dalam database.

Database Management

MySQL digunakan untuk menyimpan informasi aplikasi, termasuk:

- Data administrator.
- Artikel dan berita.
- Informasi kegiatan.
- Galeri dan album.
- Agenda.
- Pengaturan website.
- Informasi pesan dan kontak.

Eloquent ORM membantu developer menjalankan proses pengambilan, penyimpanan, perubahan, dan penghapusan data tanpa harus selalu menulis query SQL secara manual.

---

🔐 Authentication dan Authorization

Aplikasi menggunakan sistem autentikasi dan otorisasi untuk mengatur keamanan pengguna.

Authentication

Merupakan proses verifikasi identitas pengguna ketika melakukan login.

Alur autentikasi:

1. Pengguna membuka halaman login.
2. Pengguna memasukkan email dan password.
3. Laravel memvalidasi kredensial.
4. Sistem memeriksa data pengguna.
5. Jika berhasil, pengguna mendapatkan akses sesuai status akunnya.

Authorization

Merupakan proses menentukan hak akses pengguna setelah berhasil login.

Pembagian hak akses digunakan untuk membedakan kewenangan admin utama dan admin biasa.

Password Hashing

Password disimpan menggunakan metode hashing agar tidak tersimpan sebagai teks biasa.

---

🛡️ Keamanan Sistem

Beberapa aspek keamanan yang menjadi bagian dari pengembangan aplikasi:

1. Password Hashing: Melindungi password pengguna melalui penyimpanan hash.
2. Authentication: Memastikan pengguna melakukan login sebelum mengakses halaman tertentu.
3. Authorization: Membatasi fitur berdasarkan hak akses pengguna.
4. Admin Approval: Mengontrol pendaftaran administrator baru.
5. Middleware: Melakukan pemeriksaan akses pada request.
6. Input Validation: Memvalidasi data sebelum diproses dan disimpan.
7. File Validation: Memeriksa format dan ukuran file yang diunggah.
8. Environment Configuration: Menyimpan konfigurasi sensitif melalui file ".env".
9. CSRF Protection: Melindungi formulir dari request lintas situs yang tidak diinginkan.

---

🔄 Alur Kerja Aplikasi

Secara umum, sistem bekerja melalui beberapa tahapan:

1. Pengunjung atau administrator mengakses website melalui browser.
2. Frontend menampilkan halaman menggunakan Blade, CSS, dan JavaScript.
3. Ketika pengguna melakukan tindakan, request dikirim menuju routing Laravel.
4. Routing mengarahkan request ke controller yang sesuai.
5. Controller menjalankan logika aplikasi dan melakukan validasi data.
6. Model berkomunikasi dengan database menggunakan Eloquent ORM.
7. Database MySQL menyimpan atau mengembalikan informasi yang diminta.
8. Laravel mengirimkan hasil pemrosesan kembali ke frontend.
9. Hasil akhirnya ditampilkan kepada pengguna melalui halaman website.

---

🚀 Instalasi dan Panduan Menjalankan

Prasyarat

Pastikan perangkat sudah memiliki:

- PHP sesuai versi yang didukung project.
- Composer.
- MySQL.
- Node.js dan NPM.
- Git.
- Web browser.
- Database server seperti MySQL melalui XAMPP atau Laragon.

Langkah 1: Clone Repository

git clone https://github.com/USERNAME/REPOSITORY.git

Masuk ke direktori project:

cd nama-project

Langkah 2: Install Dependency

Install dependency Laravel:

composer install

Install dependency frontend:

npm install

Langkah 3: Konfigurasi Environment

Salin file environment:

cp .env.example .env

Kemudian buka file ".env" dan sesuaikan konfigurasi database:

APP_NAME="Islamic School Center"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=islamic_school_center
DB_USERNAME=root
DB_PASSWORD=

Langkah 4: Generate Application Key

php artisan key:generate

Langkah 5: Setup Database

Buat database MySQL dengan nama yang sesuai konfigurasi ".env".

Kemudian jalankan migration:

php artisan migrate

Jika project menyediakan seeder, jalankan:

php artisan db:seed

Langkah 6: Setup Storage

php artisan storage:link

Langkah 7: Jalankan Frontend

npm run dev

Langkah 8: Jalankan Backend

Buka terminal baru dan jalankan:

php artisan serve

Aplikasi dapat diakses melalui:

http://127.0.0.1:8000

---

🧪 Pengujian Aplikasi

Pengujian dilakukan untuk memastikan setiap bagian aplikasi dapat berjalan sesuai fungsinya.

Beberapa bagian yang perlu diuji:

- Login dan logout administrator.
- Validasi autentikasi.
- Pembagian hak akses admin.
- Persetujuan pendaftaran administrator.
- Penambahan data.
- Pengambilan dan penampilan data.
- Pengubahan data.
- Penghapusan data.
- Upload dan pengelolaan gambar.
- Koneksi database.
- Tampilan website pada perangkat desktop dan mobile.
- Pengelolaan jadwal salat.

Laravel juga menyediakan fasilitas automated testing untuk membantu pengujian fungsi aplikasi secara terstruktur.

---

📚 Dokumentasi Tambahan

Dokumentasi ini dapat dikembangkan lebih lanjut dengan menambahkan:

- Screenshot halaman publik.
- Screenshot dashboard administrator.
- Dokumentasi database dan relasi tabel.
- Dokumentasi routing dan controller.
- Dokumentasi autentikasi dan hak akses.
- Dokumentasi API apabila tersedia.
- Panduan penggunaan aplikasi.
- Dokumentasi pengujian aplikasi.

---

🎯 Kesimpulan

Islamic School Center merupakan aplikasi web yang menggabungkan frontend dan backend dalam satu sistem berbasis Laravel. Aplikasi ini dirancang untuk menyediakan pusat informasi keislaman sekaligus membantu administrator mengelola konten dan kegiatan melalui dashboard.

Pengembangan project mencakup penerapan konsep MVC, CRUD, database MySQL, authentication, authorization, middleware, validasi data, pengelolaan file, serta pengaturan konten secara dinamis.

Project ini menjadi implementasi pengembangan aplikasi web yang mencakup berbagai aspek, mulai dari perancangan struktur aplikasi, pengolahan data, keamanan, hingga penyajian informasi kepada pengguna.

Islamic School Center — Menata ilmu, menguatkan iman, membangun peradaban.
