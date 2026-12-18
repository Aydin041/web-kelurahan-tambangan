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
| `gold` | `#D49A2A` | Aksen emas, highlight judul, CTA hero |
| `gold-soft` | `#FDF4E1` | Latar lencana emas lembut |
| `soft` | `#E8EEF5` | Latar lencana lembut |
| `border` | `#DCE4EE` | Garis tepi |
| `placeholder` | `#E3EAF2` | Latar foto kosong |
| `dark-card` | `#16355E` | Kartu di bagian gelap |
| `dark-band` | `#0B1F3A` | Navbar/footer (`#0a1431`) & bagian “Lihat menu” |

## Tipografi
Plus Jakarta Sans (400, 500, 600, 800). H1 beranda 50 px desktop dan 32 px HP, H2 30 px dan 22 px, teks isi 16 px, teks kecil 13 sampai 14 px.

## Komponen
- **Brand Logo (`x-brand-logo`):** SVG inline ikon pin emas (`#D69A2D`) berlubang tengah sesuai latar navbar (`#0a1431`), wordmark `SIDIKU` putih (`font-medium`, `letter-spacing: 1px`), dan subjudul kecil `UMKM Tambangan` (atau `Panel Admin` di admin).
- **Favicon:** Ikon pin emas di atas lingkaran biru tua (`#0a1431`).
- **Tombol:** primer (latar `accent` atau `gold` di hero, teks kontras), sekunder (garis `accent`, teks `accent`), sudut 12 px.
- **Kartu UMKM:** foto rasio 4:3, kategori dan RT/RW kecil, nama, deskripsi dua baris, tombol WhatsApp, lencana “Menu digital tersedia”, bayangan lembut.
- **Chip kategori:** bulat penuh, aktif berlatar `ink` dengan teks putih.
- **Kartu menu:** judul “Menu lengkap”, QR, teks “Scan untuk membuka folder menu”, tombol “Buka menu”.
- **Peta:** pin Leaflet OpenStreetMap, popup berisi nama, kategori, tautan detail.

## Tata letak halaman
- **Beranda:** navbar sticky glassmorphism navy, hero radial-gradient navy dengan kolase 3 foto sampul UMKM (`rounded-[20px]`), 3 kartu statistik melayang (*overlapping*), bagian gelap “Lihat menu lengkap lewat satu scan” dengan tiga langkah (Scan, Buka, Pilih), footer dengan logo KKN (`64 px`) dan teks program.
- **Detail:** dua kolom (galeri dan info), kartu info (alamat, jam buka, WhatsApp), dua tombol (WhatsApp, Lihat di peta), baris bawah berisi kartu menu dan kartu peta.
- **HP:** satu kolom, tombol penuh lebar, chip menggulir horizontal, navigasi dalam menu terlipat.
- **Admin:** sidebar ringkas di desktop dan menu atas di HP dengan komponen `x-brand-logo`, tabel dengan pencarian, formulir UMKM satu halaman dengan bagian Data, Foto, Lokasi, Menu.

## Titik henti responsif
`sm` 640 px, `md` 768 px, `lg` 1024 px, lebar konten maksimal 1160 px.
