# 04. ERD dan Kamus Data

## Diagram
```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        smallint sort_order
        timestamp created_at
        timestamp updated_at
    }
    UMKMS {
        bigint id PK
        bigint category_id FK
        string name
        string slug UK
        string owner_name
        text description
        string address
        string rt
        string rw
        string whatsapp
        string opening_hours
        decimal latitude
        decimal longitude
        string menu_url
        boolean is_published
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }
    UMKM_PHOTOS {
        bigint id PK
        bigint umkm_id FK
        string path
        string caption
        boolean is_cover
        smallint sort_order
        timestamp created_at
        timestamp updated_at
    }
    CATEGORIES ||--o{ UMKMS : "mengelompokkan"
    UMKMS ||--o{ UMKM_PHOTOS : "memiliki"
```
Tabel `USERS` berdiri sendiri: semua akun yang login berperan sebagai Admin, sehingga tidak ada tabel role. Tabel bawaan Laravel (`sessions`, `password_reset_tokens`, `cache`, `jobs`, `migrations`) tidak digambar.

## Kamus data

### users
| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint unsigned | PK, auto increment |
| name | varchar(100) | wajib |
| email | varchar(150) | wajib, unik |
| password | varchar(255) | wajib, di-hash |
| remember_token | varchar(100) | nullable |

### categories
| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint unsigned | PK |
| name | varchar(60) | wajib, unik |
| slug | varchar(80) | wajib, unik |
| sort_order | smallint | default 0 |

### umkms
| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint unsigned | PK |
| category_id | bigint unsigned | FK ke categories.id, `restrictOnDelete` |
| name | varchar(120) | wajib |
| slug | varchar(150) | wajib, unik |
| owner_name | varchar(100) | wajib |
| description | text | wajib, maks 1000 karakter |
| address | varchar(255) | wajib |
| rt | varchar(3) | nullable |
| rw | varchar(3) | nullable |
| whatsapp | varchar(20) | nullable, format `628xxxx` |
| opening_hours | varchar(120) | nullable |
| latitude | decimal(10,7) | nullable, antara -90 dan 90 |
| longitude | decimal(10,7) | nullable, antara -180 dan 180 |
| menu_url | varchar(500) | nullable, harus diawali `https://drive.google.com/` |
| is_published | boolean | default false |
| deleted_at | timestamp | nullable (hapus lunak) |

Indeks: `slug` (unik), `category_id`, `is_published`, indeks gabungan `(is_published, deleted_at)`.

### umkm_photos
| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint unsigned | PK |
| umkm_id | bigint unsigned | FK ke umkms.id, `cascadeOnDelete` |
| path | varchar(255) | wajib, relatif terhadap disk `public` |
| caption | varchar(150) | nullable |
| is_cover | boolean | default false, tepat satu per UMKM |
| sort_order | smallint | default 0 |

## Relasi
- Satu kategori memiliki banyak UMKM, satu UMKM milik satu kategori.
- Satu UMKM memiliki 0 sampai 4 foto.

## Seeder
1. `CategorySeeder`: Kuliner, Minuman, Kerajinan, Jasa, Pertanian, Lainnya.
2. `AdminSeeder`: membaca `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` dari `.env`.
3. `DemoUmkmSeeder`: 6 UMKM contoh, hanya saat `APP_ENV=local`.
