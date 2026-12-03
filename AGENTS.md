# AGENTS.md

Portal UMKM & Pendamping Digital Kelurahan Tambangan — proyek KKN Periode 38 Unwahas, Kelompok 15.

## Tujuan

Membangun situs Laravel untuk mendata UMKM binaan, menyediakan QR menu dengan alamat tetap, dan menampilkan proker KKN. Situs hidup maksimal 3 bulan, lalu diserahkan ke Kelurahan Tambangan, jadi kode ditulis sederhana dan mudah dirawat.

## Sumber kebenaran

`docs/SPEC.md` memuat keputusan, skema database, perilaku, dan daftar uji tiap fase. Agen membacanya penuh di awal setiap sesi dan mengikutinya. Bila ada hal yang perlu diubah, agen memperbarui SPEC.md lebih dulu, mencatat perubahannya di PROGRESS.md, lalu menulis kodenya.

## Alur kerja

1. Agen mengerjakan satu fase penuh secara berurutan tanpa menunggu persetujuan di tiap langkah.
2. Agen berhenti hanya saat fase selesai, atau saat menemukan kendala yang hanya bisa diputuskan manusia (misalnya pilihan hosting, data asli, atau akses akun). Pada kendala semacam itu agen menuliskannya di PROGRESS.md bagian Kendala, lalu melanjutkan butir lain yang tidak terhalang.
3. Agen bekerja di branch bernama `fitur/fase-N-nama-singkat`, dibuat dari `main`.
4. Agen membuat commit kecil dan sering dengan pesan bahasa Indonesia berawalan `fitur:`, `perbaikan:`, `dokumen:`, atau `uji:`.
5. Agen menyerahkan merge ke `main` dan `git push` kepada Aydin.
6. Di akhir fase, agen menjalankan `php artisan test`, memeriksa `php artisan route:list`, dan melaksanakan daftar uji fase di SPEC.md satu per satu.

## Pencatatan progres

`PROGRESS.md` ada di akar repo. Setiap sesi kerja, agen menambahkan atau memperbarui bagian minggu berjalan dengan format di file itu. Agen menulis "selesai" untuk sebuah butir setelah butir ujinya lolos. Butir yang gagal atau belum diuji ditulis apa adanya di bagian Kendala dan Belum diuji, karena catatan yang jujur lebih berguna bagi Aydin daripada persentase yang tinggi.

## Stack dan konvensi

- Laravel 12, PHP 8.2 atau lebih baru, MySQL/MariaDB, Blade, CSS biasa di `public/css/app.css`, JavaScript biasa di `public/js`.
- Agen memakai Composer saja sebagai alat pembangun, dan menjalankan semua perintah dari folder proyek.
- Pengujian memakai PHPUnit bawaan. Setiap fitur baru punya minimal satu feature test untuk jalur utama dan satu untuk jalur izin.
- Nama tabel, kolom, rute, dan teks tampilan memakai bahasa Indonesia sesuai SPEC.md. Nama kelas dan method mengikuti konvensi Laravel.
- Logika berada di controller tipis, FormRequest untuk validasi, dan model Eloquent. Pengulangan diekstrak ke Blade component.
- Izin dicek lewat Gate dari `config/permissions.php` dan `@can`, sehingga role baru cukup ditambah di konfigurasi.
- Tampilan mengikuti palet dan aturan gaya di bagian 4 SPEC.md, dengan prioritas layar HP.

## Keamanan

- Setiap input divalidasi di FormRequest dengan aturan eksplisit.
- Setiap rute admin berada di balik middleware `auth` dan pemeriksaan izin.
- Unggahan diperiksa tipe MIME dan ukuran, lalu disimpan dengan nama acak di `public/uploads`.
- Rahasia hanya ada di `.env`, dan `.env.example` berisi nilai contoh yang aman.
- Akun admin dibuat lewat perintah `admin:buat` dengan password yang diminta saat perintah dijalankan.
- Foto KTP, NIK, dan KK tidak pernah dikumpulkan oleh sistem apa pun.

## Data dummy

Seluruh data uji memakai `is_dummy = true`, dibuat oleh `DummyDataSeeder`, dan dibersihkan oleh `php artisan dummy:hapus`. Agen memastikan perintah itu berfungsi sebelum menyatakan Fase 1 selesai.

## Bahasa komunikasi

Agen menulis laporan, komentar penting, dan dokumen dalam Bahasa Indonesia yang jelas dan ringkas, agar teman-teman KKN yang bukan dari Teknik Informatika bisa membacanya.

## Saat terjadi error

Agen membaca pesan error, memperbaiki penyebabnya, menjalankan ulang pengujian, dan mencatat perbaikan itu di commit. Bila penyebabnya berada di luar proyek (misalnya versi PHP hosting atau koneksi database), agen menuliskannya di Kendala beserta pesan error aslinya agar Aydin bisa meneruskannya ke Claude.