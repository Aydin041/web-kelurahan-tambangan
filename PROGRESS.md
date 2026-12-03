# PROGRESS — Portal UMKM Kelurahan Tambangan

Dokumen ini diperbarui setiap sesi kerja. Satu bagian per minggu, minggu terbaru di paling atas. "Selesai" berarti butir uji di `docs/SPEC.md` sudah lolos.

## Ringkasan fase

| Fase | Isi | Status | Uji lolos |
|---|---|---|---|
| 0 | Fondasi proyek | Selesai | 6/6 |
| 1 | UMKM dan QR | Belum mulai | 0/11 |
| 2 | Galeri, proker, aspirasi, log, ekspor | Belum mulai | 0/6 |
| 3 | Kontributor dan moderasi (opsional) | Ditunda | — |
| 4 | Penyelesaian dan serah terima | Belum mulai | 0/5 |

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
- File proyek lama (`assets/`, `index.html`, `supabase_rls.sql`, `supabase_schema.sql`, serta dokumen lama di akar) dihapus di branch `fitur/bangun-ulang-laravel`, menyisakan `.git`, `AGENTS.md`, `PROGRESS.md`, dan `docs/` (termasuk `docs/arsip-lama/`).
- Laravel 12 (`laravel/framework v12.75.0`) terpasang di akar repo dan berjalan lokal di `php artisan serve` (HTTP 200 pada `/`).
- Koneksi MySQL 8.0.30 (`kkn_tambangan` untuk lokal, `kkn_tambangan_testing` untuk PHPUnit) berfungsi; 10 berkas migrasi (`users`, `cache`, `jobs`, `umkm`, `umkm_produk`, `proker`, `galeri`, `aspirasi`, `pengaturan`, `log_aktivitas`) berhasil dijalankan.
- `config/permissions.php`, `User::hasPermission()`, dan pendaftaran Gate di `AppServiceProvider` disiapkan sesuai bagian 7 SPEC.
- Perintah `php artisan admin:buat` dibuat untuk membuat akun `super_admin` dengan validasi password minimal 10 karakter.
- `php artisan test` lolos: 8 test passed (48 assertions), mencakup `PermissionsTest`, `BuatAdminCommandTest`, `ExampleTest`, dan `Unit\ExampleTest`.
- `php artisan route:list` diperiksa (4 rute awal: `/`, `storage/{path}`, `up`).

**Sedang dikerjakan**
- Persiapan masuk ke Fase 1 (UMKM dan QR).

**Kendala**
- Belum ada.

**Belum diuji**
- Belum ada.

**Keputusan baru atau perubahan SPEC**
- Belum ada.

**Rencana minggu depan**
- Mulai Fase 1: autentikasi (`/masuk`), manajemen pengguna (khusus Super Admin), CRUD UMKM & produk, QR `/m/{kode}` & cetak QR, halaman publik, serta `DummyDataSeeder` & `dummy:hapus`.

**Persentase uji per fase**
- Fase 0: 6/6 · Fase 1: 0/11 · Fase 2: 0/6 · Fase 4: 0/5