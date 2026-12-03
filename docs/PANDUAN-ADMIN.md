# Panduan Admin — Portal UMKM Kelurahan Tambangan

Panduan ini disusun untuk perangkat Kelurahan Tambangan yang mengelola **Portal UMKM & Pendamping Digital**. Seluruh langkah ditulis singkat agar mudah diikuti tanpa latar belakang teknis.

---

## Penting: Masa Aktif Situs Maksimal 3 Bulan

> **PERHATIAN:** Situs ini berjalan menggunakan layanan hosting sementara dengan **masa aktif maksimal 3 bulan**. Sebelum masa aktif berakhir, pengelola wajib **mengekspor seluruh data UMKM dan produk** melalui menu **Ekspor** (khusus Super Admin) agar data tetap tersimpan di komputer kelurahan dan tidak hilang saat hosting berhenti.

Cara mencadangkan data sebelum masa aktif habis:
1. Masuk sebagai **Super Admin**.
2. Klik menu **Ekspor** di bagian atas halaman admin.
3. Klik **Unduh CSV UMKM** dan **Unduh CSV Produk**, lalu simpan kedua berkas tersebut di komputer kelurahan (dapat dibuka langsung dengan Microsoft Excel).

---

## 1. Cara Masuk ke Panel Admin

1. Buka alamat situs, lalu tambahkan `/masuk` di belakangnya (contoh: `https://namadomain.id/masuk`), atau klik **Masuk Admin** di menu atas.
2. Masukkan **Email** dan **Password** yang diberikan saat serah terima.
3. Klik **Masuk ke Panel Admin**.
4. Bila salah memasukkan password sebanyak 5 kali berturut-turut, tunggu sekitar 1 menit sebelum mencoba lagi.

`[FOTO LAYAR: Halaman Masuk Admin]`

---

## 2. Mengganti Password

1. Masuk sebagai **Super Admin**, lalu klik menu **Pengguna**.
2. Cari nama akun Anda, lalu klik **Ubah / Reset Password**.
3. Isi **Password Baru** (minimal 10 karakter) dan **Ulangi Password**.
4. Klik **Simpan Perubahan**.
5. Bila Anda memakai akun **Admin** biasa, minta **Super Admin** kelurahan untuk menggantikan password melalui langkah di atas.

`[FOTO LAYAR: Halaman Ubah Pengguna dan Reset Password]`

---

## 3. Menambah UMKM dan Produk

### Menambah UMKM
1. Klik menu **UMKM**, lalu klik **+ Tambah UMKM**.
2. Isi **Nama Usaha**, **Nama Pemilik**, pilih **Kategori**, **Deskripsi**, dan **Alamat Lengkap**.
3. Pilih **Mode Kontak**:
   - **WhatsApp Pemilik**: wajib mengisi nomor dengan awalan `62` (contoh: `6281234567890`).
   - **Lokasi Saja**: hanya menampilkan alamat dan jam buka tanpa nomor telepon.
   - **Via Kelurahan**: menampilkan nomor kontak kelurahan (hanya bisa dipilih bila nomor kelurahan sudah diisi di menu **Pengaturan**).
4. Unggah **Foto Utama** bila ada (format JPG/PNG/WebP, maksimal 2 MB).
5. Centang **Persetujuan pemilik sudah diperoleh** agar status dapat diubah ke **Tayang**, lalu klik **Simpan UMKM**.

`[FOTO LAYAR: Formulir Tambah dan Ubah UMKM]`

### Menambah Produk / Menu
1. Pada daftar **UMKM**, klik tombol **Produk** di baris usaha yang diinginkan.
2. Isi **Nama Produk / Menu**, **Harga** (angka rupiah tanpa titik), **Urutan Tampil**, dan unggah foto bila ada.
3. Klik **Tambah Produk**.

`[FOTO LAYAR: Halaman Kelola Produk UMKM]`

---

## 4. Mengatur Kategori UMKM

1. Klik menu **Kategori**.
2. Untuk menambah kategori baru, isi **Nama Kategori** dan **Urutan Tampil** di formulir sebelah kanan, lalu klik **Tambah Kategori**.
3. Untuk mengubah nama atau urutan, klik **Ubah** pada baris kategori.
4. Kategori bawaan bertanda **Bawaan** tidak dapat dihapus atau dinonaktifkan. Kategori lain hanya bisa dihapus bila belum dipakai oleh UMKM mana pun.

`[FOTO LAYAR: Halaman Kelola Kategori UMKM]`

---

## 5. Mengunduh QR dan Mencetaknya

Setiap UMKM memiliki alamat QR tetap (`/m/kode`) yang tidak berubah walaupun nama usaha atau alamat halaman diubah.

1. Buka menu **UMKM**.
2. Klik **Unduh QR** untuk menyimpan gambar QR berformat SVG ke komputer.
3. Atau klik **Cetak QR** untuk membuka kartu QR siap cetak satu halaman (ukuran A5 atau A4), lalu klik tombol **Cetak Kartu QR (A5 / A4)**.

`[FOTO LAYAR: Halaman Kartu QR Siap Cetak]`

---

## 6. Mengelola Proker dan Galeri

### Mengelola Proker KKN
1. Klik menu **Proker**, lalu klik **+ Tambah Proker** (atau **Ubah** pada proker yang ada).
2. Isi judul, kategori, ringkasan, tujuan, isi penjelasan, tanggal kegiatan, dan unggah foto sampul bila ada.
3. Pilih status **Tayang** agar tampil di halaman publik **Masyarakat**, lalu klik **Simpan Proker**.

`[FOTO LAYAR: Halaman Kelola Proker]`

### Mengelola Galeri Kegiatan
1. Klik menu **Galeri**, lalu klik **+ Tambah Foto**.
2. Isi judul foto, pilih kategori, pilih proker terkait (opsional), tanggal kegiatan, dan unggah foto.
3. Pilih status **Tayang**, lalu klik **Unggah Foto**.

`[FOTO LAYAR: Halaman Kelola Galeri]`

---

## 7. Membaca dan Menandai Aspirasi Warga

1. Klik menu **Aspirasi**.
2. Gunakan tombol filter (**Baru**, **Dibaca**, **Selesai**) untuk menyaring pesan warga.
3. Klik **Baca** untuk melihat isi pesan lengkap (status **Baru** otomatis berubah menjadi **Dibaca**).
4. Setelah ditindaklanjuti, klik **Tandai Selesai**.

`[FOTO LAYAR: Halaman Daftar dan Detail Aspirasi]`

---

## 8. Mengubah Pengaturan Situs (Khusus Super Admin)

1. Klik menu **Pengaturan**.
2. Isi atau perbarui **Nomor Kontak Kelurahan** (format `62xxxxxxxxxx`), **Alamat Kantor Kelurahan**, **Tautan Situs Resmi**, **Tautan Informasi IUMK**, dan **Foto Selayang Pandang Beranda**.
3. Klik **Simpan Pengaturan**.

`[FOTO LAYAR: Halaman Pengaturan Situs]`

---

## 9. Melihat Log Aktivitas

1. Klik menu **Log**.
2. Daftar mencatat aktivitas masuk serta perubahan data (tambah, ubah, hapus) terbaru di paling atas.
3. Gunakan filter **Aksi** atau **Objek** bila ingin menelusuri riwayat tertentu.

`[FOTO LAYAR: Halaman Log Aktivitas]`

---

## 10. Mengekspor Data (Khusus Super Admin)

1. Klik menu **Ekspor**.
2. Klik **Unduh CSV UMKM** untuk mengunduh seluruh data UMKM.
3. Klik **Unduh CSV Produk** untuk mengunduh seluruh daftar menu/produk beserta nama UMKM-nya.

`[FOTO LAYAR: Halaman Ekspor Data CSV]`

---

## 11. Apa yang Harus Dilakukan Bila Situs Tidak Bisa Dibuka

1. Periksa koneksi internet pada HP atau komputer Anda, lalu coba buka situs lain.
2. Bila hanya situs portal UMKM yang tidak bisa dibuka, tunggu 5–10 menit lalu muat ulang halaman.
3. Bila muncul pesan **500 Server Error** atau situs tetap tidak bisa diakses lebih dari 30 menit, catat waktu kejadian dan tangkap layar pesannya, lalu hubungi koordinator teknis KKN atau penyedia hosting dengan menyertakan informasi akun hosting kelurahan.
4. Pastikan berkas cadangan CSV terakhir sudah tersimpan aman di komputer kelurahan.
