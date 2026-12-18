# 02. Sitemap, Role, dan Use Case

## Sitemap
```mermaid
flowchart TD
  A["Beranda /"] --> B["Daftar UMKM /umkm"]
  B --> C["Detail UMKM /umkm/slug"]
  A --> D["Peta /peta"]
  A --> E["Tentang /tentang"]
  C --> D
  A --> F["Login Admin /login"]
  F --> G["Dashboard /admin"]
  G --> H["Kelola UMKM /admin/umkm"]
  H --> H1["Tambah atau Ubah UMKM"]
  H1 --> H2["Foto, Koordinat, Tautan Menu"]
  H --> H3["QR dan Kartu Cetak"]
  G --> I["Kelola Kategori /admin/kategori"]
  G --> J["Ubah Password /admin/akun"]
```

## Matriks akses
| Fitur | Pengunjung | Admin |
|---|:---:|:---:|
| Lihat beranda, daftar, detail, peta, tentang | ✓ | ✓ |
| Buka menu, WhatsApp | ✓ | ✓ |
| Login | | ✓ |
| Dashboard | | ✓ |
| CRUD UMKM, foto, koordinat, tautan menu | | ✓ |
| Unduh QR dan kartu cetak | | ✓ |
| CRUD kategori | | ✓ |
| Ubah password | | ✓ |

## Diagram use case
```mermaid
flowchart LR
  P(["Pengunjung"])
  A(["Admin"])
  W(["Warga / Pemilik Usaha"])
  subgraph S["Sistem SIDIKU"]
    U1["Jelajah dan cari UMKM"]
    U2["Lihat detail UMKM"]
    U3["Lihat peta UMKM"]
    U4["Hubungi lewat WhatsApp"]
    U5["Buka menu lengkap"]
    U6["Login"]
    U7["Kelola UMKM"]
    U8["Kelola foto dan koordinat"]
    U9["Isi tautan menu"]
    U10["Buat dan unduh QR"]
    U11["Cetak kartu QR"]
    U12["Kelola kategori"]
  end
  X["Perbarui PDF menu di Google Drive (di luar website)"]
  P --> U1
  P --> U2
  P --> U3
  P --> U4
  P --> U5
  A --> U6
  A --> U7
  A --> U8
  A --> U9
  A --> U10
  A --> U11
  A --> U12
  W --> X
  X -. "QR tetap sama" .-> U5
```
