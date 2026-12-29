# 05. Arsitektur, Rute, dan Struktur Proyek

## Arsitektur
```mermaid
flowchart LR
  B["Browser pengunjung / admin"] --> R["Laravel: routes"]
  R --> C["Controllers"]
  C --> S["Services (QrService, PhotoService)"]
  C --> M["Models (Eloquent)"]
  M --> DB[("MySQL")]
  S --> ST[("Storage: public/umkm")]
  B -. "ubin peta" .-> OSM["OpenStreetMap"]
  B -. "scan QR / Buka menu" .-> GD["Google Drive"]
```

## Stack dan paket
| Lapisan | Pilihan |
|---|---|
| Bahasa / framework | PHP 8.2+, Laravel (stabil terbaru yang cocok) |
| Tampilan | Blade, Tailwind CSS, Vite, `@fontsource/plus-jakarta-sans` |
| Autentikasi | Laravel Breeze (Blade), registrasi dihapus |
| Basis data | MySQL 8, SQLite in-memory untuk uji |
| Peta | `leaflet` (npm) + ubin OpenStreetMap |
| QR | `endroid/qr-code` (SVG dan PNG via GD) |
| Gambar | `intervention/image` v3 (resize maks 1200 px, webp kualitas 80, thumbnail 480 px) |
| Kualitas | PHPUnit bawaan, Laravel Pint |

## Rute
### Publik
| Metode | URL | Controller | Nama rute |
|---|---|---|---|
| GET | `/` | HomeController@index | home |
| GET | `/umkm` | UmkmController@index | umkm.index |
| GET | `/umkm/{slug}` | UmkmController@show | umkm.show |
| GET | `/peta` | MapController@index | map |
| GET | `/peta/data` | MapController@data | map.data (JSON marker) |
| GET | `/tentang` | PageController@about | about |

### Admin (middleware `auth`, prefix `/admin`)
| Metode | URL | Fungsi |
|---|---|---|
| GET | `/admin` | Dashboard |
| Resource | `/admin/umkm` | index, create, store, edit, update, destroy |
| PATCH | `/admin/umkm/{umkm}/publikasi` | Terbit atau jadikan draf |
| POST | `/admin/umkm/{umkm}/foto` | Unggah foto |
| DELETE | `/admin/foto/{photo}` | Hapus foto |
| PATCH | `/admin/foto/{photo}/sampul` | Jadikan sampul |
| GET | `/admin/umkm/{umkm}/qr.{format}` | Pratinjau atau unduh QR (`svg` atau `png`) |
| GET | `/admin/umkm/{umkm}/kartu-qr` | Kartu QR siap cetak |
| Resource | `/admin/kategori` | index, store, update, destroy |
| GET/PUT | `/admin/akun` | Ubah password |
| GET/POST | `/login`, `/logout` | Autentikasi Breeze |

Kartu QR di halaman detail publik memakai SVG yang dibuat langsung di tampilan lewat `QrService`, tanpa rute khusus.

## Struktur folder
```
app/
  Http/Controllers/{HomeController,UmkmController,MapController,PageController}.php
  Http/Controllers/Admin/{DashboardController,UmkmController,PhotoController,QrController,CategoryController,AccountController}.php
  Http/Requests/{StoreUmkmRequest,UpdateUmkmRequest,UploadPhotoRequest,CategoryRequest}.php
  Models/{User,Category,Umkm,UmkmPhoto}.php
  Services/{QrService,PhotoService}.php
  Console/Commands/ImportUmkm.php
database/{migrations,seeders,factories}
resources/views/{layouts,components,home,umkm,map,about,admin,errors}
resources/{css/app.css,js/{app.js,map.js,coordinate-picker.js}}
routes/web.php
tests/Feature
docs/
```

## Variabel lingkungan penting
```
APP_NAME=SIDIKU
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
DB_CONNECTION=mysql
DB_DATABASE=sidiku
ADMIN_NAME=Admin SIDIKU
ADMIN_EMAIL=admin@contoh.test
ADMIN_PASSWORD=ganti-saya
MAP_DEFAULT_LAT=-7.05
MAP_DEFAULT_LNG=110.33
MAP_DEFAULT_ZOOM=15
CONTACT_WHATSAPP=
```
Nilai `MAP_DEFAULT_*` adalah titik perkiraan sekitar Mijen, Semarang. Sesuaikan dengan titik tengah Kelurahan Tambangan.

## Deploy ke hosting PHP umum
1. Unggah proyek, arahkan document root ke folder `public/` (atau salin isi `public/` ke `public_html` dan sesuaikan `index.php`).
2. Atur `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, kredensial DB, dan kredensial admin.
3. Jalankan `composer install --no-dev --optimize-autoloader`, `php artisan key:generate`, `php artisan migrate --force --seed`, `php artisan storage:link`, lalu `php artisan config:cache route:cache view:cache`.
4. Bangun aset (`npm run build`) di komputer lokal lalu unggah folder `public/build`.
5. Ganti password admin awal segera setelah login pertama.
