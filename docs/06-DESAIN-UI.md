# 06. Desain UI

## Token warna
| Token | Hex | Pemakaian |
|---|---|---|
| `bg` | `#F7F9FC` | Latar halaman |
| `surface` | `#FFFFFF` | Kartu |
| `ink` | `#0F294A` | Teks utama, aksen navy |
| `muted` | `#4A5D75` | Teks sekunder |
| `accent` | `#0F294A` | Tombol utama, tautan |
| `accent-dark` | `#091A30` | Hover tombol utama |
| `gold` | `#D49A2A` / `#D69A2D` | Aksen emas, kelopak kecil Kawung, CTA hero |
| `gold-soft` | `#FDF4E1` | Latar lencana emas lembut |
| `soft` | `#E8EEF5` | Latar lencana lembut |
| `border` | `#DCE4EE` | Garis tepi |
| `placeholder` | `#E3EAF2` | Latar foto kosong |
| `dark-card` | `#16355E` | Kartu di bagian gelap |
| `dark-band` | `#0B1F3A` | Navbar/footer (`#0a1431`) & bagian “Lihat menu” |

## Tipografi
Plus Jakarta Sans (400, 600, 800). H1 beranda 50 px desktop dan 32 px HP, H2 30 px dan 22 px, teks isi 16 px, teks kecil 13 sampai 14 px.

## Identitas Logo Kawung
- **Komponen `x-kawung-mark` (`resources/views/components/kawung-mark.blade.php`):** Motif batik Kawung SVG inline. Versi terang: kelopak besar navy `#1B2A6B`, titik tengah `#1B2A6B`. Versi gelap (`dark=true`): kelopak besar `#E6EBFF`, titik tengah `#12202B`. Kelopak kecil dan lingkaran tengah selalu emas `#D69A2D`.
- **Komponen `x-brand-logo` (`resources/views/components/brand-logo.blade.php`):** `x-kawung-mark` setinggi 44 px di kiri dengan jarak 12 px ke dua baris teks: `SIDIKU` (Plus Jakarta Sans berat 800, 27 px, letter-spacing `0.035em`, `#FFFFFF` di gelap atau `#1B2A6B` di terang) dan subjudul `UMKM Tambangan` (11 px, `#A9BBC7` di gelap atau `#5B6B8C` di terang). Dipakai di navbar publik (`layouts/public.blade.php`) dan navbar admin (`layouts/admin.blade.php`).
- **Favicon (`public/favicon.svg`):** SVG Kawung versi terang di atas persegi membulat (`rx="12"`, `viewBox="0 0 56 56"`) berwarna `#F7F5F0`.
- **Kredit Program:** Logo KKN (`public/images/logo-kkn.jpg`, tinggi 56 px) ditampilkan di footer dan halaman Tentang disertai teks *"Program KKN Tematik 38 Unwahas Kelompok 15"*.

## Komponen
- **Tombol:** primer (latar `accent` atau `gold` di hero, teks kontras), sekunder (garis `accent`, teks `accent`), sudut 12 px.
- **Kartu UMKM:** foto rasio 4:3, kategori dan RT/RW kecil, nama, deskripsi dua baris, tombol WhatsApp, lencana “Menu digital tersedia”, bayangan lembut.
- **Chip kategori:** bulat penuh, aktif berlatar `ink` dengan teks putih.
- **Kartu menu:** judul “Menu lengkap”, QR, teks “Scan untuk membuka folder menu”, tombol “Buka menu”.
- **Peta:** pin Leaflet OpenStreetMap, popup berisi nama, kategori, tautan detail.

## Tata letak halaman
- **Beranda:** navbar sticky glassmorphism navy, hero radial-gradient navy dengan `x-kawung-mark` dark (280 px desktop, 160 px HP) di atas lingkaran cahaya lembut, 3 kartu statistik melayang (*overlapping*), bagian gelap “Lihat menu lengkap lewat satu scan” dengan tiga langkah (Scan, Buka, Pilih), footer dengan kredit logo KKN.
- **Detail:** dua kolom (galeri dan info), kartu info (alamat, jam buka, WhatsApp), dua tombol (WhatsApp, Lihat di peta), baris bawah berisi kartu menu dan kartu peta.
- **HP:** satu kolom, tombol penuh lebar, chip menggulir horizontal, navigasi dalam menu terlipat.
- **Admin:** sidebar ringkas di desktop dan menu atas di HP dengan komponen `x-brand-logo`, tabel dengan pencarian, formulir UMKM satu halaman dengan bagian Data, Foto, Lokasi, Menu.

## Titik henti responsif
`sm` 640 px, `md` 768 px, `lg` 1024 px, lebar konten maksimal 1160 px.
