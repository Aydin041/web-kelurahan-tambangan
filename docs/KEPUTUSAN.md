# Catatan Keputusan Teknis (KEPUTUSAN.md)

1. **Basis data pengujian & pengembangan lokal:** Di lingkungan Windows/Laragon saat build, layanan MySQL belum berjalan dan ekstensi `pdo_sqlite` tidak aktif secara default di `php.ini`. Pengujian dan migrasi lokal dijalankan dengan `php -d extension=pdo_sqlite` serta SQLite, sementara konfigurasi produksi tetap mendukung MySQL 8 sesuai `docs/05-ARSITEKTUR.md`.
2. **Konfigurasi SIDIKU:** Variabel `ADMIN_*`, `MAP_DEFAULT_*`, dan `CONTACT_WHATSAPP` dibaca melalui `config/sidiku.php` agar aman saat `php artisan config:cache` dijalankan di produksi.
3. **Intervention Image v3/v4:** Paket yang terpasang adalah `intervention/image` v4.x, menggunakan `ImageManager::gd()` untuk kompresi foto ke format WebP.
