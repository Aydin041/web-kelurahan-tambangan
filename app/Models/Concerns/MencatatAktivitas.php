<?php

namespace App\Models\Concerns;

use App\Models\LogAktivitas;

trait MencatatAktivitas
{
    public static function bootMencatatAktivitas(): void
    {
        static::created(function ($model): void {
            $model->catatPerubahan('tambah', 'Menambah');
        });

        static::updated(function ($model): void {
            $model->catatPerubahan('ubah', 'Mengubah');
        });

        static::deleted(function ($model): void {
            $model->catatPerubahan('hapus', 'Menghapus');
        });
    }

    protected function catatPerubahan(string $aksi, string $kataKerja): void
    {
        $tabel = $this->getTable();
        $label = match ($tabel) {
            'umkm' => 'UMKM',
            'umkm_produk' => 'Produk UMKM',
            'kategori_umkm' => 'Kategori UMKM',
            'proker' => 'Proker',
            'galeri' => 'Galeri',
            'aspirasi' => 'Aspirasi',
            'users' => 'Pengguna',
            'pengaturan' => 'Pengaturan',
            default => $tabel,
        };

        $nama = match ($tabel) {
            'proker', 'galeri' => (string) ($this->judul ?? ''),
            'aspirasi' => (string) ($this->kategori ?? ''),
            'pengaturan' => (string) ($this->kunci ?? ''),
            default => (string) ($this->nama ?? $this->name ?? ''),
        };

        $ringkasan = $nama !== ''
            ? "{$kataKerja} {$label}: {$nama}"
            : "{$kataKerja} {$label}";

        LogAktivitas::catat($aksi, $tabel, $this->getKey(), $ringkasan);
    }
}
