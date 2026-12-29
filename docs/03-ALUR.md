# 03. Alur Sistem

## 3.1 Konteks sistem (DFD level 0)
```mermaid
flowchart LR
  PG["Pengunjung"] -->|"cari, lihat detail, lihat peta"| SYS(("SIDIKU"))
  SYS -->|"profil UMKM, peta, tautan menu"| PG
  AD["Admin"] -->|"data UMKM, foto, koordinat, tautan menu"| SYS
  SYS -->|"dashboard, QR, kartu cetak"| AD
  SYS <-->|"baca dan tulis"| DB[("MySQL")]
  SYS <-->|"simpan dan baca foto"| ST[("Storage")]
  PG -. "scan QR" .-> GD["Google Drive"]
```

## 3.2 Alur pengunjung
```mermaid
flowchart TD
  S([Mulai]) --> A["Buka website atau scan QR"]
  A --> Q{"Datang dari QR?"}
  Q -- Ya --> D["Folder menu Google Drive terbuka"]
  D --> F["Pilih file PDF menu"]
  F --> Z([Selesai])
  Q -- Tidak --> B["Beranda"]
  B --> C["Cari atau filter UMKM"]
  C --> E["Halaman detail UMKM"]
  E --> G{"Pilih aksi"}
  G -- "Buka menu" --> D2["Folder menu Drive (tab baru)"]
  G -- "Hubungi" --> W["WhatsApp"]
  G -- "Lokasi" --> M["Peta dengan marker terfokus"]
  D2 --> Z
  W --> Z
  M --> Z
```

## 3.3 Alur admin menambah UMKM
```mermaid
flowchart TD
  S([Mulai]) --> L["Login admin"]
  L --> V{"Kredensial benar?"}
  V -- Tidak --> L
  V -- Ya --> DB["Dashboard"]
  DB --> T["Klik Tambah UMKM"]
  T --> I["Isi data usaha"]
  I --> P["Unggah foto (maks 4)"]
  P --> K["Tandai lokasi di peta"]
  K --> M["Tempel tautan folder Drive"]
  M --> VAL{"Tautan domain drive.google.com?"}
  VAL -- Tidak --> M
  VAL -- Ya --> SV["Simpan sebagai draf"]
  SV --> TS["Tes tautan menu"]
  TS --> OK{"Menu terbuka?"}
  OK -- Tidak --> M
  OK -- Ya --> PB["Terbitkan"]
  PB --> QR["Unduh QR atau cetak kartu"]
  QR --> Z([Selesai])
```

## 3.4 Alur pembuatan QR
```mermaid
sequenceDiagram
  actor Admin
  participant Web as Laravel
  participant QR as QrService
  Admin->>Web: Simpan UMKM (menu_url folder Drive)
  Web->>Web: Validasi domain drive.google.com
  Admin->>Web: Buka tab QR atau tekan Unduh
  Web->>QR: buat(menu_url, format)
  QR-->>Web: SVG atau PNG
  Web-->>Admin: Pratinjau dan berkas unduhan
```

## 3.5 Alur scan QR di warung
Website tidak terlibat. QR langsung berisi tautan folder Google Drive, sehingga tetap berfungsi walaupun website tidak aktif.
```mermaid
sequenceDiagram
  actor V as Pengunjung
  participant HP as Kamera HP
  participant GD as Google Drive
  V->>HP: Arahkan ke QR di warung
  HP->>GD: Buka tautan folder
  GD-->>V: Daftar file menu
  V->>GD: Ketuk PDF menu
  GD-->>V: Tampilkan PDF
```

## 3.6 Alur pembaruan menu oleh warga
```mermaid
flowchart TD
  A["Pemilik ingin mengubah menu"] --> B["Buka folder Drive usahanya"]
  B --> C{"Jenis perubahan"}
  C -- "Tambah menu" --> D["Unggah PDF baru ke folder"]
  C -- "Ganti menu" --> E["Unggah PDF baru, hapus PDF lama"]
  D --> F["Tautan folder tetap sama"]
  E --> F
  F --> G["QR tercetak tetap berlaku"]
  G --> H["Pengunjung melihat file terbaru"]
```
