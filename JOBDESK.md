# Jobdesk Tim Pengembang — Portal Pendamping Digital Kelurahan Tambangan

**Proyek:** Portal Pendamping Digital & UMKM Kelurahan Tambangan (`Opsi A — Pilihan 1`)  
**Tech Stack:** HTML5/CSS3/JS + Supabase (PostgreSQL, Auth, Storage) + Vercel/Netlify + Domain `.my.id`  
**Program:** KKN Tematik Periode 38 Universitas Wahid Hasyim Semarang  

## Prinsip Pembagian

- **Satu orang satu komponen utama, plus satu kontribusi pendamping di komponen orang lain.**
- **Fokus pada fitur non-duplikat** (UMKM QR/Maps, Panduan Layanan, Agenda, Galeri, Aspirasi, dan Dashboard Admin), agar tidak tumpang tindih dengan `keltambangan.semarangkota.go.id`.
- **Beban Hussain dibuat ringan & ramah pemula:** memegang penyempurnaan Dashboard Admin, QA/Testing seluruh alur, serta dokumentasi operator Kelurahan, dengan pendampingan dari Aydin dan Dzihan.

---

## Matriks Cakupan

| Topik / Komponen | Utama | Pendamping |
| :--- | :--- | :--- |
| **Arsitektur, Integrasi Supabase & Deployment Vercel** | Muhamad Aydin Alhafiz | Dzihan Zahril Musthofa |
| **Frontend Publik (UMKM QR/Maps, Layanan, Agenda, Galeri)** | Rasyid Rasidi | Muhamad Aydin Alhafiz |
| **Database Supabase (ERD), Auth 4 Role & Storage Foto** | Dzihan Zahril Musthofa | Muhamad Aydin Alhafiz |
| **Dashboard Admin & Moderasi Konten** | Hussain Abid | Muhamad Aydin Alhafiz |
| **QA/Testing, QR Fisik & Dokumentasi Operator** | Hussain Abid | Semua Anggota |

---

## 1. Muhamad Aydin Alhafiz (Utama: Integrasi & Deployment, Pendamping: Frontend & Admin)
- **Tahap 1:** Merampingkan menu website sesuai Pilihan 1 (menghapus duplikasi web Pemkot & menambah tautan ke `keltambangan.semarangkota.go.id`).
- **Tahap 2:** Menghubungkan frontend JS ke **Supabase** (mengganti `localStorage` dengan query Supabase).
- **Tahap 3:** Mengintegrasikan halaman Login & proteksi Dashboard Admin berdasarkan 4 Role.
- **Tahap 4:** Deploy ke **Vercel/Netlify**, menghubungkan domain `.my.id`, dan serah terima ke Kelurahan.

## 2. Rasyid Rasidi (Utama: Frontend Publik & UMKM, Pendamping: Integrasi)
- **Tahap 1:** Audit responsivitas halaman publik (Desktop, Tablet, Mobile).
- **Tahap 2:** Memastikan halaman Detail UMKM (Daftar Menu, QR Code, Google Maps, WhatsApp) tampil rapi dan dinamis.
- **Tahap 3:** Mengoptimasi aset foto lokal di `assets/img/` dan tampilan Galeri/Agenda.
- **Tahap 4:** Membantu pengujian tampilan setelah data tersambung ke Supabase.

## 3. Dzihan Zahril Musthofa (Utama: Database Supabase & Auth, Pendamping: Integrasi)
- **Tahap 1:** Membuat project Supabase dan menyusun tabel sesuai ERD (`users`, `umkm`, `umkm_products`, `agendas`, `gallery`, `aspirations`).
- **Tahap 2:** Mengatur Row Level Security (RLS) dan bucket Storage untuk upload foto UMKM/Galeri.
- **Tahap 3:** Menyiapkan akun awal Super Admin, Admin/Operator, dan Kontributor di Supabase Auth.
- **Tahap 4:** Memastikan validasi data (tidak ada NIK/KK yang tersimpan) dan backup skema SQL.

## 4. Hussain Abid (Utama: Dashboard Admin, QA & Dokumentasi, Pendamping: Semua Anggota)
- **Tahap 1:** Merapikan daftar kebutuhan data UMKM & layanan awal dari hasil observasi.
- **Tahap 2:** Menguji dan merapikan menu Dashboard Admin (tambah/edit/hapus UMKM, Agenda, Galeri, dan moderasi konten).
- **Tahap 3:** QA/Testing seluruh tombol, form aspirasi, QR Code, dan link Google Maps/WhatsApp.
- **Tahap 4:** Menyiapkan panduan singkat operator Kelurahan dan mencetak QR Code fisik untuk lapak UMKM/Balai RW.
