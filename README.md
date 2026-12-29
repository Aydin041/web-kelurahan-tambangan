# SIDIKU — Katalog UMKM Kelurahan Tambangan

Website katalog UMKM untuk Kelurahan Tambangan, Kecamatan Mijen, Kota Semarang (Program Kerja KKN Tematik Periode 38 Unwahas Kelompok 15).

## Fitur Utama
- **Halaman Publik:** Beranda dengan statistik ringkas, daftar UMKM dengan pencarian & filter kategori, halaman detail UMKM (galeri foto, WhatsApp, peta mini, kartu QR menu), peta persebaran interaktif (Leaflet + OpenStreetMap), serta halaman Tentang.
- **Panel Admin:** Dashboard ringkas, CRUD UMKM (slug unik, normalisasi WhatsApp `628xxxx`, hapus lunak, status terbit/draf), upload & kompresi foto ke WebP (maks 4 foto), pemilih koordinat peta Leaflet, validasi tautan Google Drive, unduh QR (SVG & PNG), cetak kartu QR ukuran A6, CRUD kategori, serta ubah password.
- **Impor CSV:** Perintah `php artisan umkm:import {berkas}` untuk impor massal data UMKM.

## Langkah Pasang Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

Jalankan server pengembangan:
```bash
php artisan serve
npm run dev
```

## Akun Admin Awal
Akun admin awal dibuat oleh `AdminSeeder` berdasarkan nilai di `.env`:
- **Email:** `admin@sidiku.test` (atau sesuai `ADMIN_EMAIL` di `.env`)
- **Password:** `sidiku-tambangan` (atau sesuai `ADMIN_PASSWORD` di `.env`)

Segera ubah password setelah login pertama melalui menu **Ubah Password** di panel admin (`/admin/akun`).

## Deploy ke Hosting PHP Umum
1. Unggah proyek dan arahkan document root ke folder `public/`.
2. Atur `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, kredensial MySQL, dan kredensial admin).
3. Jalankan:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --force --seed
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. Pastikan folder `public/build` hasil `npm run build` ikut terunggah.
