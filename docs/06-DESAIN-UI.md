# 06. Desain UI

Referensi visual: tiga layar (Beranda desktop, Detail UMKM desktop, Beranda HP). Bila berkas gambar tersedia di `docs/desain/`, jadikan acuan tata letak. Bila tidak, ikuti spesifikasi tertulis di bawah.

## Token warna
| Token | Hex | Pemakaian |
|---|---|---|
| `bg` | `#F6FAF7` | Latar halaman |
| `surface` | `#FFFFFF` | Kartu, navbar |
| `ink` | `#12221B` | Teks utama |
| `muted` | `#4F6358` | Teks sekunder |
| `accent` | `#0E7C5A` | Tombol utama, tautan, label |
| `accent-dark` | `#0A4F3A` | Teks pada latar lembut |
| `soft` | `#DFF1E7` | Chip aktif, lencana |
| `border` | `#D9E6DE` | Garis tepi |
| `placeholder` | `#D5E8DC` | Latar foto kosong |
| `dark-card` | `#1E3A2E` | Kartu di bagian gelap |
| `dark-band` | `#12221B` | Bagian “Lihat menu” |

Konfigurasikan token ini sebagai tema Tailwind. Teks putih di atas `accent` memenuhi kontras AA.

## Tipografi
Plus Jakarta Sans (400, 600, 800). H1 beranda 52 px desktop dan 32 px HP, H2 30 px dan 22 px, teks isi 16 px, teks kecil 13 sampai 14 px.

## Komponen
- **Tombol:** primer (latar `accent`, teks putih), sekunder (garis `accent`, teks `accent`), sudut 12 px, padding 14 × 22 px.
- **Kartu UMKM:** foto rasio 4:3, kategori dan RT/RW kecil, nama, deskripsi dua baris, tombol WhatsApp, lencana “Menu digital tersedia”.
- **Chip kategori:** bulat penuh, aktif berlatar `ink` dengan teks putih.
- **Kartu menu:** judul “Menu lengkap”, QR, teks “Scan untuk membuka folder menu”, tombol “Buka menu”.
- **Peta:** pin berwarna `accent`, popup berisi nama, kategori, tautan detail.

## Tata letak halaman
- **Beranda:** navbar, hero dua kolom (teks dan kolase foto), angka ringkas, judul “Jelajahi UMKM” dengan chip dan grid 3 kolom, bagian peta, bagian gelap “Lihat menu lengkap lewat satu scan” dengan tiga langkah (Scan, Buka, Pilih), footer.
- **Detail:** dua kolom (galeri dan info), kartu info (alamat, jam buka, WhatsApp), dua tombol (WhatsApp, Lihat di peta), baris bawah berisi kartu menu dan kartu peta.
- **HP:** satu kolom, tombol penuh lebar, chip menggulir horizontal, navigasi dalam menu terlipat.
- **Admin:** sidebar ringkas di desktop dan menu atas di HP, tabel dengan pencarian, formulir UMKM satu halaman dengan bagian Data, Foto, Lokasi, Menu.

## Titik henti responsif
`sm` 640 px, `md` 768 px, `lg` 1024 px, lebar konten maksimal 1160 px.
