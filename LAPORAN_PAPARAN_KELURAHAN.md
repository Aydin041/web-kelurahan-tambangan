# LAPORAN PENGEMBANGAN & ARSITEKTUR SISTEM (FINAL)
## PORTAL PENDAMPING DIGITAL & UMKM KELURAHAN TAMBANGAN

**Program:** KKN Tematik Periode 38 Universitas Wahid Hasyim Semarang  
**Mitra:** Pemerintah Kelurahan Tambangan, Kec. Mijen, Kota Semarang  
**Website Resmi Pemkot:** `https://keltambangan.semarangkota.go.id/`  
**Arsitektur:** Portal Pendamping Independen (Supabase + Vercel/Netlify + Domain `.my.id`)  

---

## 1. Latar Belakang & Posisi Portal
Kelurahan Tambangan telah memiliki website resmi bawaan Diskominfo Kota Semarang (`keltambangan.semarangkota.go.id`) yang memuat profil dinas dan berita pemerintahan. Agar **tidak tumpang tindih**, portal yang dikembangkan tim KKN ini diposisikan sebagai **Portal Pendamping Inovasi Digital & Pemberdayaan Warga** yang berfokus pada:
1. **Direktori UMKM Digital** (Daftar Menu & Harga, QR Code Menu Otomatis, Google Maps, dan WhatsApp).
2. **Panduan Layanan Administrasi** (Katalog syarat & prosedur pengurusan surat).
3. **Agenda Kegiatan & Galeri Warga** (Karang Taruna, Posyandu, Lingkungan, Keagamaan).
4. **Kanal Aspirasi Warga** (Tanpa meminta NIK/KK).
5. **Dashboard Admin & Moderasi Konten** (4 Role: Super Admin, Admin/Operator, Kontributor, Masyarakat).

> **Integrasi:** Portal ini dapat diakses langsung melalui domain `.my.id` (serta QR Code fisik di lapak UMKM/Balai RW), dan memiliki tautan menuju `keltambangan.semarangkota.go.id` untuk informasi dinas resmi Pemkot.

---

## 2. Alur-Alur Sistem (System Flows)

### A. Alur Direktori UMKM Digital
```mermaid
flowchart LR
    A["Admin / Operator Input Data UMKM"] --> B["Simpan ke Database Supabase"]
    B --> C["Tampil di Direktori UMKM"]
    C --> D["Warga Scan QR / Klik Kartu UMKM"]
    D --> E["Halaman Detail UMKM"]
    E --> F["Daftar Menu & Harga"]
    E --> G["QR Code Menu Otomatis"]
    E --> H["Tautan Google Maps"]
    E --> I["Tombol Order WhatsApp"]
```

### B. Alur Moderasi Konten (4 Role Pengguna)
```mermaid
flowchart TD
    K["Role 3: Kontributor (Karang Taruna / RW / PKK / KKN)"] -->|Ajukan Agenda / Galeri / UMKM| M["Antrian Moderasi (Menunggu Pemeriksaan)"]
    M --> A["Role 2: Admin / Operator Kelurahan"]
    A -->|Setujui| P["Terbit Otomatis di Portal Publik"]
    A -->|Tolak + Catatan| R["Dikembalikan ke Kontributor untuk Revisi"]
    S["Role 1: Super Admin (Lurah / Sekkel)"] -->|Akses Penuh| A
    S -->|Kelola Akun & Role| U["Manajemen Pengguna"]
    P --> W["Role 4: Masyarakat Umum (Akses Tanpa Login)"]
```

---

## 3. Entity Relationship Diagram (ERD) — Database Supabase (PostgreSQL)

```mermaid
erDiagram
    USERS {
        uuid id PK
        string name
        string email
        enum role "super_admin, admin, kontributor"
        enum status "aktif, nonaktif"
        timestamp created_at
    }
    UMKM {
        bigint id PK
        string name
        string category
        string owner
        string phone
        string address
        string maps_url
        string operational_hours
        string image_url
        text description
        uuid created_by FK
    }
    UMKM_PRODUCTS {
        bigint id PK
        bigint umkm_id FK
        string product_name
        string price
        string description
    }
    AGENDAS {
        bigint id PK
        string title
        string category
        string date_str
        string time_str
        string location
        string organizer
        string image_url
        uuid created_by FK
    }
    GALLERY {
        bigint id PK
        string title
        string tag
        string image_url
        uuid uploaded_by FK
        timestamp uploaded_at
    }
    ASPIRATIONS {
        bigint id PK
        string sender_name
        string rw_area
        string category
        text message
        timestamp created_at
    }

    USERS ||--o{ UMKM : "menginput"
    USERS ||--o{ AGENDAS : "mengelola"
    USERS ||--o{ GALLERY : "mengunggah"
    UMKM ||--o{ UMKM_PRODUCTS : "memiliki"
```

---

## 4. Tech Stack Final (Opsi A — Gratis & Siap Produksi)

| Komponen | Teknologi yang Dipakai | Keterangan |
| :--- | :--- | :--- |
| **Frontend** | HTML5, CSS3, Vanilla JavaScript | Ringan, cepat, responsif (Desktop, Tablet, Mobile). |
| **Database & Auth** | **Supabase** (PostgreSQL + Auth + Storage) | Gratis (*Free Tier*), menangani login 4 Role & upload foto. |
| **Hosting** | **Vercel / Netlify** | Gratis (*Free Tier*), deploy otomatis dari GitHub. |
| **Domain** | **`.my.id`** (Custom Domain) | Mudah diingat warga (~Rp15.000–25.000/tahun). |
| **QR Code** | `api.qrserver.com` / JS QR Generator | Menghasilkan QR Code menu UMKM secara otomatis. |
