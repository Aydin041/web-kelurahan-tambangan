# SPEC — Portal UMKM & Pendamping Digital Kelurahan Tambangan

Versi 1.0 · 3 Desember 2026 · KKN Tematik Periode 38 Unwahas, Kelompok 15

Dokumen ini adalah sumber kebenaran. Bila kode dan dokumen berbeda, dokumen ini diperbarui lebih dulu, baru kode mengikuti.

---

## 1. Ringkasan

Situs publik dengan panel admin untuk mendata UMKM binaan Kelurahan Tambangan (Mijen, Semarang) dan menampilkan proker KKN. Setiap UMKM punya halaman detail dan QR menu yang alamatnya tetap, sehingga QR cetak tidak perlu diganti saat menu berubah.

Situs ini bukan pengganti situs resmi kelurahan (`keltambangan.semarangkota.go.id`). Berita, layanan, profil, dan kelembagaan tetap di situs resmi, dan situs ini menautkannya.

Masa aktif situs maksimal 3 bulan, lalu diserahkan ke kelurahan. Karena itu sistem dibuat sederhana, mudah dirawat orang non-teknis, dan datanya bisa diekspor.

## 2. Keputusan terkunci

| Hal | Keputusan |
|---|---|
| Framework | Laravel 12, PHP 8.2 atau lebih baru (lokal memakai 8.5) |
| Database | MySQL/MariaDB |
| Tampilan | Blade + CSS biasa (`public/css/app.css`) + JavaScript biasa. Tanpa Node, Vite, atau Tailwind |
| Pengujian | PHPUnit bawaan Laravel (tanpa Pest) |
| Bahasa | Indonesia saja |
| Role | `super_admin` dan `admin`; hak akses dicek lewat izin, bukan nama role |
| Pendataan UMKM | Menyusul; sistem diuji dengan data dummy |
| Hosting | Berbayar, sementara; target PHP hosting dikunci di `composer.json` setelah hosting dipilih |

## 3. Struktur teknis

- Autentikasi memakai `Auth` bawaan Laravel dengan controller sendiri (tanpa Breeze/Jetstream, karena keduanya membutuhkan Node).
- Unggahan disimpan di disk `uploads` dengan root `public_path('uploads')`, sehingga tidak butuh `storage:link` (sering tidak tersedia di shared hosting). Aturan unggahan: jpg, jpeg, png, webp; maksimal 2 MB; nama file diacak.
- QR dibuat di server dengan `bacon/bacon-qr-code` berformat SVG (tanpa ekstensi Imagick dan tanpa layanan pihak ketiga). Agen memeriksa versi yang cocok dengan PHP lokal.
- Font Plus Jakarta Sans dari Google Fonts dengan cadangan `system-ui`. Ikon memakai Font Awesome 6 dari CDN atau SVG inline.
- Seluruh konfigurasi rahasia ada di `.env`, dan `.env` tidak di-commit.

## 4. Palet dan gaya

| Peran | Warna |
|---|---|
| Latar halaman | `#FAF7F5` |
| Latar hero | `#F3E9E4` |
| Teks utama | `#2B1D1D` |
| Teks pendukung | `#6B5A57` |
| Utama (navbar, tombol utama) | `#8B1E2D` |
| Aksen | `#C9A14A` |
| Garis kartu | `#E8DFDA` |
| Tombol WhatsApp | `#1A8F4E` dengan teks putih |

Aturan gaya: maroon hanya dipakai untuk navbar, tombol utama, dan aksen kecil. Area baca memakai latar terang. Tanpa efek glassmorphism. Kontras teks minimal 4,5:1. Semua warna disimpan sebagai variabel CSS di `:root`. Tampilan responsif dengan prioritas layar HP, karena pengunjung utama datang dari scan QR.

## 5. Halaman publik

| Alamat | Halaman | Fase |
|---|---|---|
| `/` | Beranda: hero, UMKM unggulan, tautan situs resmi, cuplikan proker | 1 |
| `/umkm` | Direktori UMKM dengan pencarian dan filter kategori | 1 |
| `/umkm/{slug}` | Detail UMKM: profil, alamat, jam buka, menu dan harga, Maps, QR, kontak | 1 |
| `/m/{kode}` | Alamat tetap QR (lihat bagian 9) | 1 |
| `/umkm/{slug}/cetak-qr` | Kartu QR siap cetak satu halaman | 1 |
| `/galeri` | Galeri dokumentasi dengan filter kategori | 2 |
| `/masyarakat` | Daftar proker KKN dengan filter kategori | 2 |
| `/masyarakat/{slug}` | Detail proker: tujuan, kegiatan, foto, hasil | 2 |
| `/kontak` | Informasi kontak dan formulir aspirasi warga | 2 |

Tautan eksternal (dibuka di tab baru): situs resmi kelurahan, dan halaman IUMK di `keltambangan.semarangkota.go.id/umkm`. Beranda atau halaman UMKM memuat ringkasan syarat IUMK (surat pengantar RT/RW/Kelurahan, KTP, KK, pas foto 4x6 dua lembar, formulir IUMK) beserta tautan sumbernya.

## 6. Panel admin

Alamat dasar `/admin`, halaman masuk di `/masuk`.

| Menu | Isi | Fase |
|---|---|---|
| Dashboard | Ringkasan jumlah UMKM, galeri, proker, aspirasi baru | 1 |
| UMKM | Tambah, ubah, hapus, atur status tayang, kelola produk, unduh QR | 1 |
| Kategori UMKM | Tambah, ubah nama, atur urutan, aktif/nonaktif kategori | 1 |
| Galeri | Unggah dan kelola foto kegiatan | 2 |
| Proker | Kelola proker KKN | 2 |
| Aspirasi | Baca dan tandai aspirasi | 2 |
| Log aktivitas | Catatan perubahan data | 2 |
| Ekspor data | Unduh UMKM dan produk sebagai CSV | 2 |
| Pengguna | Kelola akun admin, reset password (khusus Super Admin) | 1 |
| Pengaturan | Foto selayang pandang, kontak kelurahan, tautan resmi (khusus Super Admin) | 2 |

## 7. Role dan izin

Izin didefinisikan di `config/permissions.php` dan didaftarkan sebagai Gate. Kode memeriksa izin (`@can('umkm.kelola')`), bukan nama role.

| Izin | super_admin | admin |
|---|---|---|
| `umkm.kelola` | ya | ya |
| `kategori.kelola` | ya | ya |
| `galeri.kelola` | ya | ya |
| `proker.kelola` | ya | ya |
| `aspirasi.kelola` | ya | ya |
| `log.lihat` | ya | ya |
| `data.ekspor` | ya | tidak |
| `pengguna.kelola` | ya | tidak |
| `pengaturan.kelola` | ya | tidak |

Menambah role baru cukup dengan menambah entri di `config/permissions.php`.

## 8. Skema database

Semua tabel memakai `id`, `created_at`, `updated_at` kecuali disebut lain.

**users**: `name`, `email` (unik), `password`, `role` (`super_admin` | `admin`), `aktif` (boolean, default true).

**kategori_umkm**: `nama` (unik), `slug` (unik), `urutan` (integer, default 0), `aktif` (boolean, default true), `kunci` (boolean, default false).

**umkm**
- `kode` string 8, unik, acak (dipakai QR, tidak pernah berubah)
- `slug` unik
- `nama`, `kategori_id` (FK ke `kategori_umkm`)
- `pemilik`, `deskripsi` (teks)
- `alamat`, `rt` (nullable), `rw` (nullable)
- `maps_url` (nullable), `jam_operasional` (nullable)
- `foto_utama` (nullable)
- `kontak_mode` (`whatsapp` | `lokasi_saja` | `via_kelurahan`, default `lokasi_saja`)
- `wa_nomor` (nullable, format 62xxxxxxxxxx)
- `menu_pdf_url` (nullable)
- `persetujuan_pemilik` boolean, default false
- `status` (`draf` | `tayang` | `sembunyi`, default `draf`)
- `is_dummy` boolean, default false

**umkm_produk**: `umkm_id` (FK, cascade), `nama`, `harga` (unsigned integer, rupiah), `keterangan` (nullable), `foto` (nullable), `urutan` (integer).

**proker**: `slug` unik, `judul`, `kategori` (kesehatan | pendidikan | lingkungan | komunitas | perumahan | ekonomi), `ringkasan`, `tujuan`, `isi` (teks panjang), `foto_sampul` (nullable), `tanggal_mulai` (nullable), `tanggal_selesai` (nullable), `urutan`, `status` (`draf` | `tayang`), `is_dummy`.

**galeri**: `judul`, `kategori` (sama dengan proker, ditambah `umum`), `proker_id` (nullable FK), `foto`, `tanggal_kegiatan` (nullable), `status` (`tayang` | `sembunyi`), `is_dummy`.

**aspirasi**: `nama` (nullable), `rw` (nullable), `kategori`, `pesan`, `status` (`baru` | `dibaca` | `selesai`), `ip_hash` (hash, bukan IP asli).

**pengaturan**: `kunci` (unik), `nilai` (teks).

**log_aktivitas**: `user_id` (nullable FK), `aksi` (tambah | ubah | hapus | masuk), `objek` (nama tabel), `objek_id`, `ringkasan`.

## 9. Perilaku penting

**Status tayang.** Halaman publik hanya menampilkan data berstatus `tayang`. UMKM wajib `persetujuan_pemilik = true` untuk bisa diubah ke `tayang`; bila belum, panel admin menolak dengan pesan jelas.

**Kategori UMKM.** Kategori dikelola dari panel admin. Kategori bawaan (Kuliner, Kerajinan, Jasa, Pertanian, dan Lainnya) dibuat oleh seeder terpisah dengan `kunci = true` sehingga tidak bisa dihapus atau dinonaktifkan. Penghapusan kategori yang masih dipakai UMKM ditolak dengan pesan jelas yang menyebut jumlah UMKM-nya. Formulir UMKM hanya menawarkan kategori aktif, tetapi UMKM yang sudah memakai kategori nonaktif tetap tersimpan utuh. Filter di Direktori publik hanya menampilkan kategori aktif yang memiliki minimal satu UMKM berstatus `tayang`.

**Mode kontak per UMKM.**
- `whatsapp`: tombol WhatsApp memakai `wa_nomor`. Nomor wajib diisi saat mode ini dipilih.
- `lokasi_saja`: hanya alamat, jam buka, dan Maps. Tidak ada nomor ditampilkan.
- `via_kelurahan`: menampilkan nomor kelurahan dari tabel `pengaturan` (kunci `kontak_kelurahan`). Mode ini hanya bisa dipilih bila kunci itu terisi.

**QR yang tetap.** QR berisi `{APP_URL}/m/{kode}`. Aturan pengalihan:
1. Bila UMKM tayang dan `menu_pdf_url` terisi, arahkan ke PDF itu.
2. Bila tidak, arahkan ke `/umkm/{slug}`.
3. Bila UMKM tidak tayang atau tidak ada, tampilkan halaman ramah "UMKM tidak tersedia" dengan tautan ke direktori.

`kode` dibuat sekali saat UMKM dibuat dan tidak berubah meski nama atau slug berubah. Halaman cetak QR menampilkan nama usaha, QR, dan satu kalimat petunjuk, siap dicetak pada satu halaman A5 atau A4.

**Aspirasi.** Tanpa NIK, KK, atau foto KTP. Perlindungan spam: field jebakan (honeypot), pembatasan 3 kiriman per jam per `ip_hash`, panjang pesan 10 sampai 1000 karakter.

**Masyarakat.** Satu halaman daftar dengan filter kategori, satu template detail. Proker baru ditambah lewat panel admin tanpa mengubah kode.

**Login.** Pembatasan percobaan (5 kali per menit per email dan IP). Akun `aktif = false` tidak bisa masuk. Pesan kegagalan umum, tidak menyebut apakah email terdaftar.

**Ekspor.** Super Admin dapat mengunduh UMKM dan produk sebagai CSV agar data tetap bisa dibawa bila hosting berhenti.

## 10. Keamanan

- Semua input divalidasi lewat FormRequest, dan semua tampilan memakai pelindung XSS bawaan Blade.
- Query memakai Eloquent atau parameter terikat.
- Halaman admin memakai middleware `auth` dan pengecekan izin. Pengujian memastikan `admin` tidak bisa membuka `/admin/pengguna` dan `/admin/pengaturan`.
- Produksi memakai `APP_DEBUG=false` dan `APP_ENV=production`.
- Hanya isi folder `public` yang bisa diakses dari web.
- Unggahan diperiksa tipe MIME dan ukuran.
- Password minimal 10 karakter.
- Akun awal dibuat lewat perintah artisan `admin:buat`, tanpa password bawaan di kode.

## 11. Data dummy

- Seeder `DummyDataSeeder` membuat sekitar 8 UMKM, 20 produk, 4 proker, dan 10 foto galeri dengan `is_dummy = true`.
- Data dummy memakai foto stok relevan yang disimpan lokal di `public/img/dummy/` (bukan blok inisial), dan foto tersebut hanya untuk keperluan uji. Bila foto tidak tersedia (misalnya pada data nyata yang belum diunggah fotonya), tampilan menampilkan blok warna lembut berisi inisial nama.
- Perintah `php artisan dummy:hapus` menghapus semua baris `is_dummy = true` beserta rujukan data dummy-nya dan harus dijalankan sebelum situs tayang untuk umum. Tambahkan opsi `--aset` (`php artisan dummy:hapus --aset`) bila ingin sekalian menghapus folder `public/img/dummy/` beserta berkasnya.
- Nama dummy jelas palsu (misalnya "Warung Contoh 1") dan nomor WhatsApp dummy memakai nomor yang tidak aktif.

## 12. Fase dan daftar uji

Sebuah fase dinyatakan selesai hanya bila seluruh butir ujinya lolos.

### Fase 0 — Fondasi
- [ ] Proyek Laravel 12 berjalan lokal di `php artisan serve`
- [ ] Koneksi MySQL berfungsi, semua migrasi berhasil
- [ ] File lama dari repo sebelumnya sudah dihapus di branch kerja
- [ ] `AGENTS.md`, `docs/SPEC.md`, `PROGRESS.md` berada di repo
- [ ] `php artisan test` lolos
- [ ] Perintah `admin:buat` membuat akun Super Admin

### Fase 1 — UMKM dan QR
- [ ] Login dan logout berfungsi, pembatasan percobaan aktif
- [ ] Super Admin bisa menambah dan menonaktifkan akun admin
- [ ] Admin tidak bisa membuka menu Pengguna dan Pengaturan (HTTP 403)
- [ ] CRUD UMKM dan produk berfungsi, termasuk unggah foto
- [ ] UMKM tidak bisa ditayangkan tanpa persetujuan pemilik
- [ ] Tiga mode kontak tampil sesuai pilihan
- [ ] Beranda, direktori (cari dan filter), dan detail UMKM tampil benar di lebar 360 px dan 1280 px
- [ ] `/m/{kode}` mengarah ke PDF atau halaman detail sesuai aturan, dan tetap berlaku setelah slug diganti
- [ ] Halaman cetak QR tampil satu halaman
- [ ] Seeder dummy dan `dummy:hapus` berfungsi
- [ ] Tautan situs resmi dan ringkasan IUMK tampil

### Fase 2 — Konten dan aspirasi
- [x] Galeri, Proker, Masyarakat, dan Kontak berfungsi
- [x] Aspirasi lolos validasi dan terbatas oleh pembatas kiriman
- [x] Admin bisa membaca dan menandai aspirasi
- [x] Log aktivitas mencatat tambah, ubah, hapus, dan masuk
- [x] Pengaturan situs (khusus Super Admin) berfungsi
- [x] Ekspor CSV UMKM dan produk berfungsi

### Fase 3 — Opsional (hanya bila kelurahan memintanya)
- [ ] Role Kontributor dan antrean moderasi, ditambahkan lewat `config/permissions.php`

### Fase 4 — Penyelesaian dan serah terima
- [ ] `dummy:hapus` sudah dijalankan di lingkungan produksi
- [x] Panduan admin singkat (`docs/PANDUAN-ADMIN.md`) tersedia, bergambar langkah, bahasa awam
- [ ] Pemeriksaan kecepatan dan tampilan di HP nyata
- [ ] Akun Super Admin diserahkan ke kelurahan dan password sementara diganti
- [x] Catatan masa aktif (maksimal 3 bulan) dan cara ekspor data tercantum di panduan

## 13. Deploy ke hosting

Dikerjakan setelah Fase 1 stabil dan hosting dipilih.
1. Pastikan hosting menyediakan PHP versi yang didukung Laravel 12 (8.2 atau lebih baru), MySQL, dan akses cPanel atau SSH.
2. Kunci versi PHP target di `composer.json` bagian `config.platform.php`, lalu jalankan `composer install --no-dev --optimize-autoloader`.
3. Salin folder `public` ke dokumen root domain (atau arahkan dokumen root ke folder `public`), dan letakkan kode lain di luar folder yang bisa diakses web.
4. Buat `.env` produksi, jalankan `php artisan key:generate`, `php artisan migrate --force`, `php artisan db:seed --class=KategoriUmkmSeeder --force`, `php artisan config:cache`, dan `php artisan admin:buat`. Bila hosting memakai reverse proxy (misalnya Cloudflare atau Nginx), isi `TRUSTED_PROXIES` di `.env` agar IP pengunjung terbaca benar oleh pembatas kiriman aspirasi dan login.
5. Pastikan folder `public/uploads` dapat ditulis server.
6. Uji `/m/{kode}` dari HP sebelum QR dicetak dalam jumlah banyak, dan jalankan `php artisan dummy:hapus --aset` sebelum situs dibuka untuk umum.

## 14. Di luar cakupan

Berita, layanan administrasi kelurahan, pengelolaan data kependudukan, pembayaran online, dan aplikasi mobile native tidak termasuk dalam proyek ini.