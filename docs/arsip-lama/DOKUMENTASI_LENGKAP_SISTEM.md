# Dokumentasi Lengkap Sistem — Portal Pendamping Digital & UMKM Kelurahan Tambangan

Dokumentasi ini merangkum arsitektur, fitur, alur kerja (*flowchart*), dan struktur database (*ERD*) dari **Portal Pendamping Digital & UMKM Kelurahan Tambangan, Kecamatan Mijen, Kota Semarang** (Program Kolaborasi KKN Tematik Periode 38 Universitas Wahid Hasyim Semarang).

---

## 1. Tech Stack & Arsitektur

| Komponen | Teknologi yang Digunakan |
| :--- | :--- |
| **Frontend** | HTML5, CSS3 (Tema Crimson Maroon & Glassmorphism), Vanilla JavaScript (SPA / Single Page Application) |
| **Ikon & Font** | Font Awesome 6, Google Fonts (`Plus Jakarta Sans`) |
| **Backend & Database** | Supabase (PostgreSQL + Supabase Auth + Row Level Security / RLS) |
| **QR Code Generator** | QR Server API (`api.qrserver.com`) |
| **Hosting & Versioning** | GitHub (`Aydin041/web-kelurahan-tambangan`), siap deploy ke Vercel + Custom Domain `.my.id` |

---

## 2. Daftar Fitur Lengkap

### A. Halaman Publik (Pengunjung / Warga)
1. **Beranda**:
   - Hero section dengan tombol cepat ke Direktori UMKM, Galeri Kegiatan, dan Web Resmi Pemkot (`https://keltambangan.semarangkota.go.id/`).
   - Selayang Pandang Kelurahan Tambangan (foto dapat diganti melalui Super Admin).
   - Highlight Produk Unggulan UMKM.
   - Cuplikan Galeri Dokumentasi.
2. **Direktori UMKM & QR Menu PDF**:
   - Daftar UMKM binaan lengkap dengan kategori, pemilik, alamat, dan tombol WhatsApp.
   - Halaman Detail UMKM: Profil usaha, daftar menu & harga, lokasi Google Maps, dan **Barcode / QR Code Menu Digital**.
   - **QR Code Pintar**: Jika UMKM memiliki *Link File Menu PDF* (misalnya Google Drive PDF), scan QR langsung membuka Menu PDF; jika belum, scan QR membuka halaman Detail UMKM.
   - **Cetak QR Menu**: Mencetak 1 halaman kartu/poster QR siap tempel di meja warung/kemasan.
3. **Galeri Dokumentasi**: Filter kategori kegiatan warga.
4. **Masyarakat (Dropdown Tematik)**: Lingkungan & Sampah, Kesehatan & Posyandu, Pendidikan & Keagamaan, Olahraga & Komunitas.
5. **Kontak & Aspirasi Warga**: Formulir aspirasi warga (tanpa pengumpulan NIK/KK) yang tersimpan ke tabel `aspirations` di Supabase.
6. **Web Pemkot**: Tautan langsung ke website resmi Kelurahan Tambangan (`keltambangan.semarangkota.go.id`) agar tidak terjadi duplikasi fitur pemerintahan.

### B. Panel Admin & Sistem 3-Role (RBAC)
1. **Halaman Login Modern**:
   - Pilihan portal login (**Super Admin**, **Admin / Operator**, **Kontributor**).
   - Validasi kecocokan role akun di database dengan portal yang dipilih.
   - Ikon mata (tampilkan/sembunyikan password) dan **Captcha dinamis 5 karakter**.
   - Notifikasi **Toast Glassmorphism** di pojok kanan atas.
2. **Hak Akses 3 Role**:
   - **Super Admin**: Akses penuh ke seluruh menu (Dashboard Overview, Manajemen Galeri, Direktori UMKM, Pengajuan Konten, Manajemen Pengguna, Role & Permission, Pengaturan Website, Aspirasi Warga, Aktivitas Pengguna).
   - **Admin / Operator**: Akses manajemen konten (Galeri, UMKM, Moderasi Pengajuan Konten, Aspirasi Warga, Aktivitas Pengguna) tanpa akses manajemen akun/role/pengaturan sistem.
   - **Kontributor** (Karang Taruna / RT / RW / PKK / KKN): Hanya dapat mengakses Dashboard Overview dan mengirim **Pengajuan Konten** untuk dimoderasi oleh Admin/Super Admin.

---

## 3. Diagram Alur Sistem (Flowchart)

### A. Alur Pengunjung Publik & Scan QR Menu UMKM
```mermaid
flowchart TD
    A["Pengunjung Buka Website / Scan QR"] --> B{"Dari Scan QR UMKM?"}
    B -- "Ya" --> C{"UMKM Punya Link Menu PDF?"}
    C -- "Ya" --> D["Buka File Menu PDF Langsung"]
    C -- "Tidak" --> E["Buka Halaman Detail UMKM (Menu & Harga, WA, Maps)"]
    B -- "Tidak" --> F["Masuk Halaman Beranda"]
    F --> G["Jelajahi UMKM / Galeri / Masyarakat / Kontak"]
    G --> H["Kirim Aspirasi Warga"] --> I[("Simpan ke Supabase: aspirations")]
```

### B. Alur Autentikasi & Hak Akses (RBAC)
```mermaid
flowchart TD
    L["Klik Login -> Pilih Portal (Super Admin / Admin / Kontributor)"] --> M["Isi Email, Password, & Captcha"]
    M --> N{"Captcha Benar?"}
    N -- "Tidak" --> O["Toast Error + Refresh Captcha"]
    N -- "Ya" --> P["Verifikasi ke Supabase Auth"]
    P --> Q{"Kredensial Valid & Role Cocok?"}
    Q -- "Tidak" --> O
    Q -- "Ya" --> R{"Cek Role Pengguna"}
    R -- "super_admin" --> S["Dashboard Penuh + Kelola Akun & Pengaturan"]
    R -- "admin" --> T["Dashboard Konten + Moderasi + Aspirasi"]
    R -- "kontributor" --> U["Dashboard Overview + Form Pengajuan Konten"]
```

### C. Alur Moderasi Konten
```mermaid
flowchart LR
    K["Kontributor Ajukan Konten"] --> Q["Antrian Moderasi (Status: Menunggu)"]
    Q --> A{"Admin / Super Admin Review"}
    A -- "Setujui" --> P["Tayang di Halaman Publik"]
    A -- "Tolak" --> R["Ditolak / Tidak Ditayangkan"]
```

---

## 4. Diagram Struktur Database (ERD)

```mermaid
erDiagram
    umkm ||--o{ umkm_products : "memiliki"
    umkm {
        bigint id PK
        text name
        text category
        text owner
        text phone
        text address
        text maps_url
        text menu_pdf_url
        text operational_hours
        text image_url
        text description
        timestamptz created_at
    }
    umkm_products {
        bigint id PK
        bigint umkm_id FK
        text product_name
        text price
        text description
    }
    gallery {
        bigint id PK
        text title
        text tag
        text image_url
        timestamptz uploaded_at
    }
    aspirations {
        bigint id PK
        text sender_name
        text rw_area
        text category
        text message
        timestamptz created_at
    }
    profiles {
        uuid id PK
        text email
        text full_name
        text role
        timestamptz created_at
    }
```

---

## 5. Struktur File Proyek

- `index.html` — Entry point aplikasi, memuat CSS, Font Awesome, dan seluruh modul JS.
- `assets/css/style.css` — Master stylesheet (tema Crimson Maroon, Glassmorphism, responsif, dan Toast UI).
- `assets/js/supabase.js` — Koneksi Supabase, CRUD database, autentikasi, dan `showToast()`.
- `assets/js/views.js` — Kerangka layout utama (Navbar, Mobile Drawer, Footer) & router halaman.
- `assets/js/page_home.js` — Halaman Beranda.
- `assets/js/page_info.js` — Direktori UMKM, Detail UMKM, QR Code & Cetak Kartu QR, serta halaman Masyarakat & Kontak.
- `assets/js/page_articles.js` — Halaman Galeri Dokumentasi.
- `assets/js/page_admin.js` — Halaman Login (dengan Captcha) & Dashboard Admin (Galeri, UMKM, Pengajuan Konten, Pengaturan Website, Aspirasi).
- `assets/js/page_roles.js` — Manajemen Akun Pengguna, Role & Permission, Reset Password, dan Hapus Akun.
- `supabase_schema.sql` & `supabase_rls.sql` — Skema tabel PostgreSQL dan aturan keamanan Row Level Security (RLS).
