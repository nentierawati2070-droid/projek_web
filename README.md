# Islamic School Center

Laravel (Blade + Vite + Tailwind 4 + lucide). Situs publik + panel admin di `/admin`.

## Pasang / perbarui

```bash
composer install
npm install
php artisan migrate          # WAJIB setelah pembaruan ini (tabel admins, settings, jadwal_sholat, pengumuman, eskul_kegiatan)
npm run build
php artisan storage:link     # disarankan; bila gagal (mis. Windows) foto tetap tampil lewat rute cadangan /storage/...
```

Mengembangkan: `npm run dev` + `php artisan serve`.

## Admin pertama

```bash
php artisan admin:buat email@sekolah.id --name="Nama Admin"     # kata sandi diminta lewat prompt
php artisan admin:buat email@sekolah.id --password="minimal8kar" # atau langsung
```

Perintah yang sama dipakai untuk mengganti kata sandi. Tambahkan `--username=nama` bila perlu. `php artisan db:seed` membuat akun contoh
`admin@islamicschool.test` (ganti segera di server sungguhan).

Semua baris di tabel `admins` adalah admin. Migrasi lama (`users` + `is_admin`) otomatis dipindah:
akun yang `is_admin = false` TIDAK dijadikan admin, melainkan disalin ke tabel `users_archive`.

## Pendaftaran admin

Halaman pendaftaran: `/admin/daftar` (nama lengkap, username, email, kata sandi, foto profil opsional). Masuk bisa dengan **email atau username**.
Mode diatur di **Kelola Admin → Pendaftaran admin**:

- **Perlu persetujuan admin** (bawaan, disarankan): pendaftar belum bisa masuk sampai disetujui di Kelola Admin.
- **Dengan kode undangan**: langsung aktif bila kode benar. **Nonaktif**: halaman pendaftaran tidak ada.

**Admin utama:** hanya admin utama yang bisa menghapus data admin (termasuk menolak pendaftar); admin lain tetap bisa menyetujui pendaftar
dan mengubah akunnya sendiri. Admin utama otomatis admin pertama (migrasi `2026_10_13`). Memindahkan peran:
`php artisan admin:buat email@sekolah.id --utama`. Admin utama sendiri tidak bisa dihapus.

Pengaman: pembatasan percobaan masuk/daftar, jebakan bot, dan admin terakhir tidak bisa dihapus. Setiap admin mengubah nama, username,
foto, dan kata sandinya sendiri di **Akun Saya**. Migrasi `2026_10_12` menandai admin lama sebagai disetujui dan membuatkan username dari emailnya.

## Dashboard `/admin/dashboard`

Pusat kontrol: tombol **+ Tambah** (modal) untuk semua jenis konten, jadwal mendatang, jam sholat,
tampilan beranda, aplikasi PRAYTIME, pesan masuk, dan konten terbaru. Halaman index/edit penuh tetap ada.
Teks situs publik diatur di **Pengaturan Situs** (kosongkan isian = kembali ke teks bawaan).

## Halaman publik penting

- **Galeri** `/galeri`: satu kartu per album; "Lihat detail" membuka semua foto album (dengan penampil foto). Galeri = dokumentasi.
- **FDI**: menu berisi **Tentang FDI** (`/eskul-keislaman`) dan **Kegiatan FDI** (`/kegiatan-fdi`, lengkap dengan halaman detail).
- **PRAYTIME** `/unduh-aplikasi`: menampilkan foto yang diunggah di admin; jam sholat di tampilan aplikasi berjalan real-time.
- Data yang baru ditambahkan selalu tampil paling atas di daftar admin.

## Menu admin (dikelompokkan)

Sidebar dibagi per kelompok dan tiap menu punya keterangan singkat. Di setiap halaman daftar tertulis **"Tampil di:"** (halaman mana di situs)
beserta tautan "Lihat di situs". Definisi menu ada di satu tempat: `app/Support/AdminMenu.php`.

- **Akun Saya**: ganti nama, foto, dan kata sandi sendiri. **Kelola Admin**: tambah/ubah/hapus akun admin (beserta foto).
- **Tentang FDI**: cerita, visi, misi, dan foto FDI. **Hubungi Kami**: alamat, telepon, email, WhatsApp, peta, jam layanan.
- **Pesan Kontak**: tombol balas membuka email dengan alamat, subjek, dan salam yang sudah terisi (atau Gmail / WhatsApp).
- Setiap foto bisa diberi **keterangan** yang tampil di situs dan di penampil foto (bisa digeser, tombol X untuk menutup).

## Waktu & jadwal sholat

- Zona waktu (WIB/WITA/WIT) dipilih di **Jam Sholat**; jam di bilah atas selalu mengikuti jam server.
- Jadwal dihitung otomatis per tanggal dari lokasi (lintang/bujur), metode Kemenag RI, dengan koreksi ihtiyat per waktu
  dan koreksi per hari. Perhitungan lokal (tanpa API), jadi tidak butuh internet.
- Lama peringatan "Waktu … telah tiba" di bilah atas bisa diatur (1–120 menit) di **Jam Sholat**.
- Endpoint sinkronisasi: `GET /api/waktu`.

## Foto

Semua unggah foto lewat modal crop (Cropper.js, dibundel Vite). Hasil WebP/JPEG maks. 1600 px, ≤ 3 MB per foto, ≤ 20 foto.
Foto tersimpan di `storage/app/public`.

## Tes

```bash
php artisan test
```
