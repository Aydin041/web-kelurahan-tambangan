# PANDUAN — Langkah untuk Aydin dan prompt per fase

Dokumen ini untuk Aydin, bukan untuk agen. Prompt di bagian 3 tinggal ditempel ke Antigravity.

## 1. Persiapan satu kali

1. Nyalakan Laragon (Apache dan MySQL). Buat database kosong bernama `kkn_tambangan` lewat HeidiSQL atau phpMyAdmin bawaan Laragon.
2. Buka PowerShell, lalu pastikan folder kerja baru (jangan pakai `F:\webdesa` agar tidak bercampur dengan isi lama):

```powershell
cd F:\
git clone https://github.com/Aydin041/web-kelurahan-tambangan.git kkn-tambangan
cd kkn-tambangan
git checkout -b fitur/bangun-ulang-laravel
```

3. Salin file dari paket ini ke folder `F:\kkn-tambangan`:
   - `AGENTS.md` ke akar folder
   - `PROGRESS.md` ke akar folder
   - `docs\SPEC.md` dan `docs\PANDUAN.md` ke folder `docs` (buat foldernya bila belum ada)
4. Buka folder `F:\kkn-tambangan` di Antigravity, lalu buka terminal di dalamnya.

Catatan: repo lama dicadangkan di ZIP Anda, dan riwayat Git tetap menyimpan versi lama. Penghapusan file lama terjadi di branch `fitur/bangun-ulang-laravel`, bukan di `main`, jadi bisa dibatalkan.

## 2. Alur setiap fase

1. Tempel prompt fase ke Antigravity dan biarkan agen bekerja sampai selesai.
2. Baca bagian terbaru di `PROGRESS.md`. Periksa bagian Kendala dan Belum diuji.
3. Jalankan situs (`php artisan serve`) dan coba sendiri daftar uji fase di `docs/SPEC.md`, termasuk dari HP lewat jaringan yang sama.
4. Bila ada error, tempel pesan error apa adanya ke Claude.
5. Setelah puas, gabungkan ke `main` dan unggah:

```powershell
git checkout main
git merge fitur/NAMA-BRANCH-FASE
git push origin main
```

Bila ini merge pertama dari branch `fitur/bangun-ulang-laravel` dan GitHub menolak push karena riwayat berbeda, hentikan dan kirim pesan errornya ke Claude, jangan memakai `--force` sendiri.

## 3. Prompt siap tempel

### Fase 0 — Fondasi

```
Baca AGENTS.md dan docs/SPEC.md sampai selesai.
Kerjakan Fase 0 di docs/SPEC.md secara penuh: hapus file proyek lama di branch ini (sisakan folder .git, AGENTS.md, PROGRESS.md, dan docs), pasang Laravel 12 di folder ini, sambungkan ke database MySQL kkn_tambangan di Laragon, buat seluruh migrasi sesuai bagian 8 SPEC.md, buat perintah artisan admin:buat untuk akun Super Admin, siapkan config/permissions.php dan Gate sesuai bagian 7, lalu pastikan php artisan test lolos.
Selesaikan semuanya dalam satu rangkaian tanpa menunggu persetujuan, lakukan commit kecil di sepanjang jalan, dan perbarui PROGRESS.md di akhir dengan hasil uji yang sebenarnya.
```

### Fase 1 — UMKM dan QR

```
Baca AGENTS.md dan docs/SPEC.md, lalu kerjakan Fase 1 secara penuh di branch fitur/fase-1-umkm-qr yang dibuat dari main.
Bangun login admin, manajemen akun (khusus Super Admin), CRUD UMKM dan produk dengan unggah foto, tiga mode kontak, status tayang dengan syarat persetujuan pemilik, Beranda, Direktori UMKM, Detail UMKM, rute QR /m/{kode}, halaman cetak QR, DummyDataSeeder, dan perintah dummy:hapus. Terapkan palet dan gaya di bagian 4 SPEC.md dengan prioritas layar HP.
Tulis feature test untuk jalur utama dan jalur izin tiap fitur, jalankan seluruh daftar uji Fase 1, dan perbarui PROGRESS.md dengan hasil yang sebenarnya, termasuk butir yang gagal atau belum diuji.
Selesaikan semuanya dalam satu rangkaian tanpa menunggu persetujuan di tiap langkah.
```

### Fase 2 — Konten dan aspirasi

```
Baca AGENTS.md dan docs/SPEC.md, lalu kerjakan Fase 2 secara penuh di branch fitur/fase-2-konten dari main yang sudah memuat Fase 1.
Bangun Galeri, Proker beserta halaman Masyarakat (daftar dengan filter kategori dan satu template detail), halaman Kontak dengan formulir aspirasi yang memakai honeypot dan pembatas kiriman, manajemen aspirasi di admin, log aktivitas, pengaturan situs (khusus Super Admin), dan ekspor CSV UMKM serta produk.
Tulis feature test, jalankan daftar uji Fase 2, dan perbarui PROGRESS.md dengan hasil yang sebenarnya.
Selesaikan semuanya dalam satu rangkaian tanpa menunggu persetujuan di tiap langkah.
```

### Fase 4 — Penyelesaian

```
Baca AGENTS.md dan docs/SPEC.md, lalu kerjakan Fase 4 di branch fitur/fase-4-serah-terima.
Tulis docs/PANDUAN-ADMIN.md dalam bahasa awam untuk perangkat kelurahan (cara masuk, menambah UMKM dan produk, mengunduh QR, mengelola proker, membaca aspirasi, mengekspor data, dan mengganti password). Periksa tampilan di lebar 360 px dan 1280 px, rapikan masalah yang ditemukan, dan siapkan checklist deploy dari bagian 13 SPEC.md sebagai docs/DEPLOY.md yang disesuaikan dengan hosting yang dipilih.
Perbarui PROGRESS.md dengan hasil yang sebenarnya.
```

### Perbaikan kecil (kapan saja)

```
Baca AGENTS.md dan docs/SPEC.md. Perbaiki hal berikut dan buat feature test bila relevan: [tulis masalahnya di sini, sertakan pesan error apa adanya].
Lakukan commit kecil, jalankan php artisan test, lalu catat perbaikan di PROGRESS.md.
```

## 4. Hal yang perlu diputuskan manusia (agen tidak bisa memutuskannya)

- Hosting dan domain mana yang dipakai, dan di bawah nama siapa didaftarkan (disarankan email yang bisa diserahkan ke kelurahan).
- Apakah kelurahan setuju nomornya dipakai untuk mode `via_kelurahan`.
- Data asli UMKM dan persetujuan tertulis pemilik untuk dipublikasikan.
- Logo dan foto resmi yang boleh dipakai.