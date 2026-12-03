# Laporan Progress Minggu Ke-1
## Pengembangan Portal Pendamping Digital & UMKM Kelurahan Tambangan

**Program:** KKN Tematik Periode 38 Universitas Wahid Hasyim Semarang  
**Mitra:** Pemerintah Kelurahan Tambangan, Kec. Mijen, Kota Semarang  
**Repository GitHub:** `https://github.com/Aydin041/web-kelurahan-tambangan`  
**Tech Stack:** HTML5, CSS3, Vanilla JavaScript, Supabase (PostgreSQL + Auth)  

---

## 1. Ringkasan Capaian Minggu Ke-1
Pada minggu pertama, fokus pengerjaan adalah menyelaraskan arsitektur website dengan kondisi lapangan (Kelurahan Tambangan telah memiliki web resmi Pemkot `keltambangan.semarangkota.go.id`) sehingga portal ini diposisikan sebagai **Portal Pendamping Digital & UMKM** yang tidak tumpang tindih, serta menyelesaikan integrasi database dan sistem hak akses nyata.

## 2. Daftar Pekerjaan yang Telah Diselesaikan

### A. Penyelarasan Arsitektur & Halaman Publik (`Pilihan 1`)
- Menghapus toolbar prototype dan top strip yang menumpuk agar tampilan bersih seperti website resmi.
- Merampingkan navigasi utama menjadi: **Beranda, Layanan, Agenda, UMKM, Galeri, Masyarakat, Kontak**, serta menambahkan tautan langsung **Web Pemkot** (`https://keltambangan.semarangkota.go.id/`).
- Menyambungkan **Produk Unggulan UMKM** dan **Statistik Wilayah** di Beranda agar dinamis (mengambil data terbaru dari database & pengaturan Super Admin).

### B. Integrasi Database Supabase (`portal-tambangan`)
- Membuat skema database PostgreSQL (`supabase_schema.sql`) untuk tabel: `umkm`, `umkm_products`, `agendas`, `gallery`, `aspirations`, dan `profiles`.
- Menyambungkan CRUD **Direktori UMKM** (Tambah, Edit, Hapus) beserta **Daftar Menu Terstruktur** (Nama Menu, Harga otomatis format `Rp`, Deskripsi isi menu) dan **Upload Foto Usaha**.
- Menyambungkan CRUD **Agenda Kegiatan**, **Galeri Foto**, serta **Formulir Aspirasi Warga** ke Supabase.

### C. Sistem Autentikasi & Hak Akses 3 Role Staf
- Membangun halaman **Login Modern** (split-card) dilengkapi **Ikon Mata (lihat/sembunyikan password)** dan **Captcha Dinamis** yang berganti setiap pengajuan.
- Membuat dropdown **Login → Pilih Portal** (`Super Admin`, `Admin / Operator`, `Kontributor`) dengan **validasi role** saat login agar akun tidak bisa masuk melalui portal yang bukan haknya.
- Mengunci tupoksi masing-masing role di Dashboard Admin:
  - **Super Admin:** Akses penuh seluruh 14 menu, termasuk **Pengaturan Website** (edit statistik & ganti foto Beranda) dan **Kelola Akun**.
  - **Admin / Operator:** Mengelola konten publik (UMKM, Agenda, Galeri, Layanan, Profil), membaca **Aspirasi Warga**, dan memoderasi usulan Kontributor.
  - **Kontributor:** Mengakses Dashboard Overview dan mengajukan usulan konten baru ke antrian review Admin.
- Membangun fitur **Kelola Akun** di Dashboard Super Admin: Tambah akun baru (semua role), Ubah Role (dengan konfirmasi), Reset Password (modal + auto-generate), dan Hapus Akun (konfirmasi ketik `HAPUS`).

---

## 3. Rencana Minggu Ke-2 (Tahap Finalisasi & Online)
1. Mengaktifkan **Row Level Security (RLS)** di Supabase untuk keamanan produksi.
2. Melakukan **Deployment ke Vercel** dan menghubungkan custom domain **`.my.id`**.
3. Menginput data UMKM nyata warga Kelurahan Tambangan serta mencetak **QR Code Menu** fisik untuk lapak UMKM.
