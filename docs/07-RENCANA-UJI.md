# 07. Rencana Uji

## Pengujian fitur otomatis (PHPUnit)
| Area | Skenario |
|---|---|
| Autentikasi | Tamu diarahkan dari `/admin` ke login, login benar masuk dashboard, login salah ditolak, rute registrasi tidak ada, login dibatasi setelah 5 kali gagal |
| UMKM publik | Hanya UMKM terbit dan belum terhapus yang tampil di `/umkm`, `/peta/data`, dan beranda |
| Pencarian dan filter | `?q=` dan `?kategori=` menyaring hasil, kombinasi keduanya bekerja |
| Detail | Tombol menu dan kartu QR hanya muncul jika `menu_url` terisi, slug tak dikenal menghasilkan 404 |
| CRUD UMKM | Tambah, ubah, hapus lunak, terbit atau jadikan draf, slug unik, normalisasi WhatsApp |
| Validasi tautan menu | Menerima `https://drive.google.com/...`, menolak domain lain dan URL tidak valid |
| Foto | Menerima jpg/png/webp ≤ 2 MB, menolak berkas lain atau lebih besar, menolak foto kelima, hanya satu sampul |
| Koordinat | Menolak nilai di luar rentang |
| QR | Rute `qr.svg` dan `qr.png` mengembalikan tipe konten benar dan hanya untuk admin |
| Kategori | Tambah, ubah, hapus, hapus ditolak jika dipakai |
| Impor CSV | Baris valid masuk, baris ganda diperbarui, baris rusak dilaporkan |

## Uji manual (daftar periksa)
- [ ] Tampilan nyaman di lebar 360, 768, dan 1280 px
- [ ] Peta memuat marker dan popup, `?fokus=slug` memusatkan peta
- [ ] Pemilih koordinat di admin menyimpan titik yang benar
- [ ] QR hasil unduhan terbaca kamera HP dan membuka folder Drive yang benar
- [ ] Tautan folder Drive diatur “Siapa saja yang memiliki link: Pelihat” dan terbuka dari HP yang tidak login
- [ ] Kartu QR tercetak rapi di A6
- [ ] Skor Lighthouse mobile: Performance ≥ 85, Accessibility ≥ 90
- [ ] Halaman 404 dan 500 tampil ramah
- [ ] Ganti password admin berfungsi

## Perintah penutup
```
php artisan test
./vendor/bin/pint --test
npm run build
```
