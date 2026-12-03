# PROGRESS — Portal UMKM Kelurahan Tambangan

Dokumen ini diperbarui setiap sesi kerja. Satu bagian per minggu, minggu terbaru di paling atas. "Selesai" berarti butir uji di `docs/SPEC.md` sudah lolos.

## Ringkasan fase

| Fase | Isi | Status | Uji lolos |
|---|---|---|---|
| 0 | Fondasi proyek | Selesai | 6/6 |
| 1 | UMKM dan QR | Hampir selesai (uji visual browser tertunda) | 9/11 |
| 2 | Galeri, proker, aspirasi, log, ekspor | Selesai | 6/6 |
| 3 | Kontributor dan moderasi (opsional) | Ditunda | — |
| 4 | Penyelesaian dan serah terima | Sedang dikerjakan | 2/5 |

## Rencana jadwal (usulan, boleh diubah)

| Minggu | Tanggal | Target |
|---|---|---|
| 0 | 3–6 Des 2026 | Fase 0, mulai Fase 1 |
| 1 | 7–13 Des | Fase 1 selesai dan teruji |
| 2 | 14–20 Des | Fase 2 (galeri, proker, kontak) |
| 3 | 21–27 Des | Fase 2 selesai, mulai Fase 4, pendataan UMKM masuk |
| 4 | 28 Des–3 Jan | Fase 4, deploy ke hosting, uji dari HP |
| 5 | 4–6 Jan 2027 | Serah terima ke kelurahan |

## Format laporan mingguan

Salin bagian di bawah untuk setiap minggu baru.

---

## Minggu 0 — 3–6 Desember 2026

**Selesai (sudah diuji)**
- *(Fase 0)* File proyek lama (`assets/`, `index.html`, `supabase_rls.sql`, `supabase_schema.sql`, serta dokumen lama di akar) dihapus di branch `fitur/bangun-ulang-laravel`, menyisakan `.git`, `AGENTS.md`, `PROGRESS.md`, dan `docs/` (termasuk `docs/arsip-lama/`).
- *(Fase 0)* Laravel 12 (`laravel/framework v12.75.0`) terpasang, terhubung ke MySQL 8.0.30 (`kkn_tambangan` & `kkn_tambangan_testing`), 10 migrasi berhasil, `config/permissions.php` + Gate + `php artisan admin:buat` aktif.
- *(Fase 1)* `config/database.php` diperbarui memakai pengecekan versi PHP (`PHP_VERSION_ID >= 80500`) untuk konstanta SSL MySQL agar berjalan di PHP 8.2–8.5 tanpa deprecation warning; `bacon/bacon-qr-code` v3.1.1 terpasang untuk membuat QR SVG di server.
- *(Fase 1)* Login (`/masuk`) dan logout (`/keluar`) berfungsi dengan pembatasan 5 percobaan per menit dan penolakan akun `aktif = false` (`AuthTest`).
- *(Fase 1)* Manajemen pengguna (`/admin/pengguna`) khusus Super Admin berfungsi (tambah, ubah, reset password, aktif/nonaktifkan, tolak nonaktifkan diri sendiri); role `admin` ditolak HTTP 403 pada `/admin/pengguna` dan `/admin/pengaturan` (`PenggunaTest`).
- *(Fase 1)* CRUD UMKM dan produk (`/admin/umkm`, `/admin/umkm/{umkm}/produk`) termasuk unggah foto ke `public/uploads`, validasi wajib `persetujuan_pemilik` sebelum status `tayang`, 3 mode kontak (`whatsapp`, `lokasi_saja`, `via_kelurahan`), dan unduh QR SVG berfungsi (`AdminUmkmTest`).
- *(Fase 1)* Halaman publik Beranda (`/`), Direktori UMKM (`/umkm` dengan pencarian dan filter kategori), Detail UMKM (`/umkm/{slug}`), tautan situs resmi kelurahan & ringkasan IUMK, rute QR tetap (`/m/{kode}` ke detail/PDF dan tetap berlaku saat slug berubah), serta rute `/umkm/{slug}/cetak-qr` lolos uji fungsional (`PublikDanQrTest`, `php artisan serve`).
- *(Fase 1)* `DummyDataSeeder` (8 UMKM, 20 produk, 4 proker, 10 galeri dengan `is_dummy = true`) dan perintah `php artisan dummy:hapus` berfungsi tanpa menghapus data asli (`DummyDataTest`).
- *(Fase 1b — Tampilan)* 10 foto stok berlisensi bebas Pexels diunduh dan dioptimasi ke `public/img/dummy/` (lebar 1200–1400 px, ukuran 137–234 KB, di bawah batas 250 KB), sumber dicatat di `docs/KREDIT-GAMBAR.md`, bagian 11 `docs/SPEC.md` diperbarui, dan `DummyDataSeeder` dihubungkan ke gambar lokal tersebut (dengan `dummy:hapus` menghapus rujukan data dummy-nya).
- *(Fase 1b — Tampilan)* Penyempurnaan tampilan di `public/css/app.css` dan view Blade: hero berfoto penuh dengan lapisan gradasi maroon gelap (`#5C0A12` memudar ke transparan), chip atas, judul `clamp` beraksen emas (`#C9A14A`), dua tombol, baris 3 kartu ringkasan menimpa tepi bawah hero, seksi bergantian putih hangat dan krem lembut (jarak 64 px desktop / 40 px HP), kartu UMKM 16:10 dengan bayangan lembut dan efek naik saat disentuh, navbar menempel di atas, halaman detail UMKM dengan kartu kontak + QR menempel di desktop dan harga menu rata kanan, atribut `loading="lazy"` + ukuran gambar eksplisit, serta penghapusan teks `(Contoh)` dari tampilan publik tanpa mengubah data database.
- *(Fase 1c — Kategori Dinamis)* Kategori UMKM diubah dari pilihan tetap menjadi tabel `kategori_umkm` (`nama`, `slug`, `urutan`, `aktif`, `kunci`), dengan `umkm.kategori_id` (FK) dan pemindahan data otomatis lewat migrasi; kategori bawaan (Kuliner, Kerajinan, Jasa, Pertanian, Lainnya) diisi oleh `KategoriUmkmSeeder` (`kunci = true`).
- *(Fase 1c — Kategori Dinamis)* Menu admin Kategori UMKM (`/admin/kategori`) dan izin `kategori.kelola` dibangun: tambah, ubah, atur urutan, aktif/nonaktif, tolak hapus jika masih dipakai UMKM (menyebut jumlah UMKM), kunci kategori bawaan, formulir UMKM hanya menawarkan kategori aktif (data lama nonaktif tetap utuh), dan filter Direktori publik hanya menampilkan kategori aktif yang memiliki minimal 1 UMKM `tayang`.
- *(Fase 2a — Proker, Masyarakat, Galeri)* CRUD Admin Proker (`/admin/proker`, izin `proker.kelola`) dan CRUD Admin Galeri (`/admin/galeri`, izin `galeri.kelola`) dengan unggah foto ke disk `uploads` selesai dibangun.
- *(Fase 2a — Proker, Masyarakat, Galeri)* Halaman publik `/masyarakat` (filter kategori hanya menampilkan kategori yang memiliki proker `tayang`), `/masyarakat/{slug}` (detail proker beserta galeri foto terkait), dan `/galeri` (filter kategori dan perbesar foto `<dialog>` tanpa library eksternal) selesai dibangun serta ditautkan dari navbar dan beranda.
- *(Fase 2a — Proker, Masyarakat, Galeri)* `KategoriUmkmSeeder` diperbarui menjadi idempoten (`updateOrCreate`) dan dicatat di bagian 13 `docs/SPEC.md` untuk dijalankan setelah `migrate` di produksi.
- *(Fase 2b — Kontak, Aspirasi, Pengaturan)* Halaman publik `/kontak` (info kelurahan & formulir aspirasi dengan validasi 10–1000 karakter, honeypot, pembatasan 3 kiriman/jam per `ip_hash` HMAC), Admin Aspirasi (`/admin/aspirasi` dengan filter status, baca otomatis tandai `dibaca`, tandai `selesai`, hapus), dan Admin Pengaturan (`/admin/pengaturan` khusus Super Admin untuk `kontak_kelurahan`, `alamat_kelurahan`, `tautan_resmi`, `tautan_iumk`, `foto_selayang_pandang`) selesai dibangun.
- *(Fase 2b — Kontak, Aspirasi, Pengaturan)* `DummyDataSeeder` dan `dummy:hapus` diperbarui untuk aspirasi dummy bertanda `[DUMMY]`, dan Beranda menampilkan `foto_selayang_pandang` bila tersedia.
- *(Fase 2c — Log Aktivitas & Ekspor CSV)* Trait `MencatatAktivitas` dipasang ke 8 model (`Umkm`, `UmkmProduk`, `KategoriUmkm`, `Proker`, `Galeri`, `Aspirasi`, `User`, `Pengaturan`) untuk mencatat `tambah`, `ubah`, `hapus` tanpa data sensitif dan melewati console seeder/artisan; `LoginController` mencatat aksi `masuk`; halaman `/admin/log` (izin `log.lihat`) menampilkan log terbaru dengan filter dan pagination.
- *(Fase 2c — Log Aktivitas & Ekspor CSV)* Halaman `/admin/ekspor` (izin `data.ekspor`, khusus Super Admin) menyediakan unduhan CSV streamed UTF-8 BOM untuk UMKM dan produk dengan proteksi injeksi rumus (`=`, `+`, `-`, `@`); role `admin` ditolak HTTP 403.
- *(Fase 4a — Penyelesaian Lokal)* Kerasan produksi diterapkan: `serve => false` pada disk `local` (`config/filesystems.php`), konfigurasi `TRUSTED_PROXIES` di `bootstrap/app.php`, serta contoh produksi `APP_ENV=production` dan `APP_DEBUG=false` di `.env.example`.
- *(Fase 4a — Penyelesaian Lokal)* Perintah `php artisan dummy:hapus` ditambah opsi `--aset` untuk menghapus folder `public/img/dummy/` dengan konfirmasi; perintah `php artisan serah:terima` dibangun dan diuji (`SerahTerimaCommandTest` 2/2 lolos).
- *(Fase 4a — Penyelesaian Lokal)* `docs/PANDUAN-ADMIN.md` selesai ditulis dalam bahasa awam dengan langkah bernomor, penanda `[FOTO LAYAR: ...]`, serta peringatan masa aktif maksimal 3 bulan dan cara ekspor CSV.
- `php artisan test`: **48 passed (373 assertions)** (`SerahTerimaCommandTest` 2/2 lolos).

**Sedang dikerjakan**
- Uji visual responsif (360 px dan 1280 px) dan pratinjau cetak kartu QR satu halaman pada browser nyata.

**Kendala**
- Subagen browser gagal terhubung ke Chrome DevTools MCP (`Could not find DevToolsActivePort for chrome at C:\Users\user\AppData\Local\Google\Chrome\User Data\DevToolsActivePort` / remote debugging Chrome belum diaktifkan di `chrome://inspect/#remote-debugging`), sehingga pemeriksaan visual browser belum bisa dijalankan otomatis.

**Belum diuji**
- Tampilan visual Beranda, Direktori UMKM, dan Detail UMKM (termasuk penyempurnaan hero, kartu, dan sidebar menempel) pada lebar layar 360 px dan 1280 px di browser nyata.
- Pratinjau cetak (`Print Preview`) halaman `/umkm/{slug}/cetak-qr` satu halaman A5/A4 di browser nyata.
- Pengujian di lingkungan hosting produksi & HP nyata: menjalankan `dummy:hapus --aset` di produksi, uji pembatas aspirasi di balik proxy hosting asli, pemeriksaan kecepatan di HP nyata, serta serah terima akun Super Admin (`serah:terima`) dan penggantian password sementara.

**Keputusan baru atau perubahan SPEC**
- Nama paket Composer di `docs/SPEC.md` bagian 3 diperjelas dari `bacon/qr-code` menjadi `bacon/bacon-qr-code` (v3.1.1, sesuai nama resmi di Packagist).
- Bagian 11 `docs/SPEC.md` diperbarui: data dummy memakai foto stok relevan di `public/img/dummy/` hanya untuk uji, sedangkan blok gradasi inisial tetap dipakai sebagai cadangan bila foto data nyata belum diunggah.
- Bagian 6–9 `docs/SPEC.md` diperbarui untuk menu admin Kategori UMKM, izin `kategori.kelola`, tabel `kategori_umkm`, relasi `umkm.kategori_id`, serta perilaku kategori berkunci dan filter direktori publik.

**Rencana minggu depan**
- Selesaikan uji visual 360 px / 1280 px dan pratinjau cetak QR di browser, lalu lanjut ke Fase 2 (Galeri, Proker, Masyarakat, Kontak & Aspirasi, Log Aktivitas, Pengaturan penuh, dan Ekspor CSV).

**Persentase uji per fase**
- Fase 0: 6/6 · Fase 1: 9/11 · Fase 2: 6/6 · Fase 4: 2/5