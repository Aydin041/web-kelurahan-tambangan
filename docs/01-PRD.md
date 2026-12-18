# 01. Product Requirements Document (PRD): SIDIKU

## 1. Ringkasan
SIDIKU adalah website katalog UMKM untuk Kelurahan Tambangan, Kecamatan Mijen, Kota Semarang. Website ini adalah luaran proker KKN Tematik Periode 38 Unwahas Kelompok 15. Fungsinya: menampilkan profil usaha warga, memetakan lokasinya, dan memberi akses cepat ke menu lengkap lewat folder Google Drive atau kode QR yang ditempel di warung.

## 2. Tujuan dan indikator keberhasilan
| Tujuan | Indikator |
|---|---|
| Warga dan pengunjung mudah menemukan UMKM | Semua UMKM terbit bisa dicari dan difilter dalam maksimal 3 ketukan dari beranda |
| Lokasi usaha terpetakan | Setiap UMKM yang punya koordinat tampil sebagai marker di peta |
| Menu mudah diakses | Setiap UMKM terbit yang punya tautan menu menampilkan tombol menu dan QR |
| Data mudah dikelola | Admin menambah satu UMKM lengkap (foto, koordinat, tautan menu) dalam kurang dari 5 menit |

## 3. Pengguna dan role
| Pengguna | Login | Peran |
|---|---|---|
| Pengunjung | Tidak | Menjelajah, mencari, melihat peta, membuka menu, menghubungi lewat WhatsApp |
| Admin | Ya (satu role) | Mengelola UMKM, kategori, foto, koordinat, tautan menu, dan QR |
| Warga / pemilik usaha | Tidak memakai website | Memperbarui PDF menu langsung di folder Google Drive miliknya |

Sistem hanya memiliki satu role yang login, yaitu Admin. Kebutuhan dua pengelola dipenuhi dengan dua akun Admin.

## 4. Ruang lingkup versi 1
**Termasuk:** katalog dan detail UMKM, pencarian dan filter, peta, tautan menu Drive, pembuatan QR otomatis, kartu QR siap cetak, panel admin, impor CSV.
**Di luar versi 1:** pembayaran dan QRIS pembayaran, harga produk, keranjang, registrasi UMKM mandiri, banyak role, statistik scan QR, banyak bahasa, ulasan pengunjung. Ide ini dicatat di `docs/IDE-LANJUTAN.md`.

## 5. Kebutuhan fungsional
Prioritas: **M** = Must, **S** = Should.

### Publik
| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-01 | **Beranda:** hero dengan dua tombol (Lihat Daftar UMKM, Buka Peta), angka ringkas dinamis (jumlah UMKM terbit, jumlah kategori, jumlah UMKM punya menu), 6 UMKM terbaru, cuplikan peta, bagian “Lihat menu lengkap lewat satu scan”, footer | M |
| FR-02 | **Daftar UMKM:** kartu usaha, filter kategori berupa chip, pencarian nama, paginasi 9 per halaman, URL bisa dibagikan (`?q=` dan `?kategori=`) | M |
| FR-03 | **Detail UMKM:** galeri foto (maks 4), nama, kategori, pemilik, deskripsi, alamat dengan RT/RW, jam buka, tombol WhatsApp (`wa.me`), tombol Buka menu (tab baru), kartu QR menu, peta mini, tombol Lihat di peta, 3 UMKM lain dari kategori sama | M |
| FR-04 | **Peta:** Leaflet dengan OpenStreetMap, marker semua UMKM terbit yang punya koordinat, popup (nama, kategori, tautan detail), filter kategori, parameter `?fokus=slug` memusatkan peta dan membuka popup | M |
| FR-05 | **Tentang:** penjelasan program SIDIKU, KKN Kelompok 15, kontak | M |
| FR-06 | Halaman 404 dan 500 yang ramah dan punya tombol kembali ke beranda | M |
| FR-07 | Meta SEO dasar: title, description, Open Graph, favicon | S |

### Admin
| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-10 | Login email dan password, pembatasan percobaan, logout, tanpa registrasi | M |
| FR-11 | Dashboard: total UMKM, terbit, draf, jumlah yang punya menu, 5 UMKM terakhir diubah, pintasan Tambah UMKM | M |
| FR-12 | CRUD UMKM: kategori, nama, pemilik, deskripsi, alamat, RT, RW, WhatsApp, jam buka, koordinat, tautan menu, status terbit. Slug otomatis unik. Hapus bersifat lunak | M |
| FR-13 | Upload foto: maks 4 per UMKM, jpg/png/webp maks 2 MB, dikompres dan diubah ukurannya, bisa dihapus, satu foto ditandai sampul | M |
| FR-14 | Pemilih koordinat: klik atau geser pin di peta Leaflet, plus input lat/lng manual | M |
| FR-15 | Tautan menu: wajib berupa URL `https://drive.google.com/...`, tersedia tombol Tes tautan yang membuka tab baru | M |
| FR-16 | QR otomatis dari tautan menu: pratinjau, unduh SVG dan PNG, nama berkas `qr-menu-{slug}` | M |
| FR-17 | Kartu QR siap cetak (ukuran A6): nama usaha, QR, teks “Scan untuk lihat menu”, gaya cetak khusus | S |
| FR-18 | CRUD kategori: nama, urutan. Kategori yang masih dipakai tidak bisa dihapus | M |
| FR-19 | Ubah password admin | M |
| FR-20 | Impor CSV lewat perintah `php artisan umkm:import {berkas}`. Kolom: `category, name, owner_name, description, address, rt, rw, whatsapp, opening_hours, latitude, longitude, menu_url, is_published`. Baris yang kategori atau namanya sudah ada diperbarui | S |

## 6. Kebutuhan non-fungsional
- **Responsif:** mobile-first, nyaman mulai lebar 360 px.
- **Performa:** gambar lazy-load dan berformat webp, skor Lighthouse mobile untuk Performance minimal 85.
- **Aksesibilitas:** kontras teks minimal WCAG AA, semua gambar punya teks alternatif, fokus keyboard terlihat.
- **Keamanan:** CSRF aktif, validasi sisi server, kata sandi di-hash, login dibatasi 5 percobaan per menit, unggahan hanya gambar, tautan menu dibatasi ke domain `drive.google.com`, tidak ada rute registrasi, `.env` tidak masuk git.
- **Bahasa dan lokal:** Bahasa Indonesia, zona waktu Asia/Jakarta.
- **Kemudahan pasang:** satu `README.md` berisi langkah pasang lokal dan deploy ke hosting PHP umum.

## 7. Aturan bisnis
| ID | Aturan |
|---|---|
| BR-01 | UMKM tampil publik hanya jika `is_published` bernilai benar dan belum dihapus |
| BR-02 | Tautan menu opsional. Tombol menu dan kartu QR hanya tampil jika tautan terisi |
| BR-03 | Koordinat opsional. Marker hanya muncul jika lat dan lng terisi |
| BR-04 | Satu UMKM memiliki maksimal 4 foto dan satu sampul |
| BR-05 | Nomor WhatsApp disimpan dalam format `628xxxx`. Input `08xxxx` dinormalisasi otomatis |
| BR-06 | Slug dibuat dari nama dan harus unik |
| BR-07 | QR dibuat dari tautan menu saat diminta dan tidak disimpan sebagai berkas |
| BR-08 | Kategori yang punya UMKM tidak bisa dihapus |
| BR-09 | Hapus UMKM bersifat lunak. Foto dihapus dari storage hanya saat hapus permanen |
| BR-10 | Tautan menu yang dicetak sebagai QR sebaiknya mengarah ke folder Drive, bukan satu berkas, agar tetap valid saat isi folder berubah |

## 8. Kriteria penerimaan (ringkas)
1. Pengunjung membuka beranda, mencari “nama usaha”, dan hasil yang sesuai muncul tanpa muat ulang halaman penuh yang rusak.
2. Memilih chip kategori hanya menampilkan UMKM kategori itu, dan URL berubah sehingga bisa dibagikan.
3. Halaman detail UMKM tanpa tautan menu tidak menampilkan tombol menu atau QR.
4. Admin yang belum login tidak bisa membuka rute `/admin` apa pun dan diarahkan ke login.
5. Admin menambah UMKM dengan koordinat dan tautan menu, menerbitkannya, dan UMKM itu muncul di daftar publik dan peta.
6. Tautan menu selain domain `drive.google.com` ditolak dengan pesan yang jelas.
7. QR hasil unduhan, jika dipindai dengan kamera HP, membuka tautan Drive yang sama dengan yang tersimpan.
8. Unggahan berkas non-gambar atau lebih dari 2 MB ditolak.
9. Menghapus kategori yang dipakai ditolak dengan pesan yang jelas.
10. `php artisan test` hijau dan `npm run build` berhasil.

## 9. Risiko dan mitigasi
| Risiko | Dampak | Mitigasi |
|---|---|---|
| Waktu hanya 2-3 minggu | Fitur tidak selesai | Prioritas Must lebih dulu, fitur Should dikerjakan di minggu 3, ide lain masuk IDE-LANJUTAN |
| Tautan Drive tidak dibagikan publik | Pengunjung melihat “Minta akses” | Panduan singkat di README dan tombol Tes tautan di admin |
| PDF dihapus lalu diunggah ulang | Tautan berkas berubah, QR cetak mati | QR memakai tautan folder (BR-10) |
| Data awal tidak lengkap | Katalog tampak kosong | Impor CSV dan foto placeholder yang rapi untuk UMKM tanpa foto |
| Hosting belum jelas | Deploy tertunda | Jalur deploy hosting PHP umum di README |

## 10. Rencana 3 minggu
- **Minggu 1:** timpa proyek lama, fondasi, autentikasi, basis data, panel admin inti.
- **Minggu 2:** halaman publik, peta, foto, QR, kartu cetak.
- **Minggu 3:** impor data nyata, pengujian, perbaikan, aksesibilitas, dokumentasi, deploy.

## 11. Glosarium
**UMKM:** usaha mikro, kecil, dan menengah. **Slug:** bagian URL yang ramah dibaca. **Marker:** penanda lokasi di peta. **Hapus lunak:** data ditandai terhapus tetapi masih ada di basis data.
