# Laporan Build SIDIKU

## Ringkasan Hasil
Seluruh aplikasi SIDIKU telah dibangun ulang menggunakan Laravel 13, Blade, Tailwind CSS, Vite, Leaflet + OpenStreetMap, `endroid/qr-code`, dan `intervention/image` pada branch `rewrite/sidiku`. Kondisi kode lama disimpan pada tag `sebelum-rewrite`.

### Yang Sudah Dibangun
- **Fase 1 (Fondasi):** Laravel Breeze (Blade) tanpa rute registrasi, token warna & font `@fontsource/plus-jakarta-sans` di Tailwind, layout publik & admin, migrasi (`categories`, `umkms`, `umkm_photos`), model, serta seeder (`CategorySeeder`, `AdminSeeder`, `DemoUmkmSeeder`).
- **Fase 2 (Panel Admin):** Dashboard, CRUD UMKM, toggle terbit/draf, hapus lunak, upload & kompresi foto WebP (maks 4 foto), pemilih koordinat Leaflet, validasi tautan `https://drive.google.com/`, CRUD kategori, dan ubah password.
- **Fase 3 (Halaman Publik):** Beranda, daftar UMKM (pencarian, filter chip kategori, paginasi 9 per halaman), detail UMKM, peta persebaran (`/peta` & `/peta/data` dengan `?fokus=slug`), halaman Tentang, serta halaman 404 dan 500.
- **Fase 4 (QR Menu):** `QrService` untuk SVG/PNG, unduhan `qr-menu-{slug}.svg` dan `.png`, kartu QR siap cetak ukuran A6, serta kartu QR di halaman detail publik.
- **Fase 5 (Penyelesaian):** Perintah impor CSV `php artisan umkm:import {berkas}`, pengujian fitur PHPUnit (31 test, 109 assertion lulus), pemformatan kode dengan Laravel Pint, build produksi Vite, serta dokumentasi `README.md`.

## Keputusan Penting
Dicatat di `docs/KEPUTUSAN.md`:
1. Pengujian dan migrasi lokal menggunakan SQLite (`php -d extension=pdo_sqlite`) karena layanan MySQL belum aktif di lingkungan lokal.
2. Konfigurasi SIDIKU dipusatkan di `config/sidiku.php` agar kompatibel dengan `config:cache`.
3. `PhotoService` menggunakan `Intervention\Image\ImageManager` dengan `Driver` GD untuk kompresi WebP.

## Hal yang Perlu Ditindaklanjuti Manusia
1. Sesuaikan `MAP_DEFAULT_LAT` dan `MAP_DEFAULT_LNG` di `.env` dengan titik tengah akurat Kelurahan Tambangan.
2. Pastikan folder Google Drive menu masing-masing UMKM diatur ke akses **"Siapa saja yang memiliki link: Pelihat"**.
3. Lakukan uji manual pada perangkat HP (lebar 360 px), cetak kartu QR A6, dan ganti password admin awal setelah deploy.
