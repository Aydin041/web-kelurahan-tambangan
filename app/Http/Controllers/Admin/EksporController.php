<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\UmkmProduk;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EksporController extends Controller
{
    public function index(): View
    {
        return view('admin.ekspor.index', [
            'jumlahUmkm' => Umkm::count(),
            'jumlahProduk' => UmkmProduk::count(),
        ]);
    }

    public function umkm(): StreamedResponse
    {
        $namaBerkas = 'umkm-tambangan-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'kode',
                'slug',
                'nama',
                'kategori',
                'pemilik',
                'deskripsi',
                'alamat',
                'rt',
                'rw',
                'maps_url',
                'jam_operasional',
                'foto_utama',
                'kontak_mode',
                'wa_nomor',
                'menu_pdf_url',
                'persetujuan_pemilik',
                'status',
                'is_dummy',
                'created_at',
                'updated_at',
            ]);

            Umkm::with('kategori')->orderBy('id')->chunk(200, function ($daftarUmkm) use ($handle): void {
                foreach ($daftarUmkm as $umkm) {
                    fputcsv($handle, [
                        $this->amanCsv($umkm->kode),
                        $this->amanCsv($umkm->slug),
                        $this->amanCsv($umkm->nama),
                        $this->amanCsv($umkm->kategori?->nama ?? ''),
                        $this->amanCsv($umkm->pemilik),
                        $this->amanCsv($umkm->deskripsi),
                        $this->amanCsv($umkm->alamat),
                        $this->amanCsv($umkm->rt),
                        $this->amanCsv($umkm->rw),
                        $this->amanCsv($umkm->maps_url),
                        $this->amanCsv($umkm->jam_operasional),
                        $this->amanCsv($umkm->foto_utama),
                        $this->amanCsv($umkm->kontak_mode),
                        $this->amanCsv($umkm->wa_nomor),
                        $this->amanCsv($umkm->menu_pdf_url),
                        $umkm->persetujuan_pemilik ? 'ya' : 'tidak',
                        $this->amanCsv($umkm->status),
                        $umkm->is_dummy ? 'ya' : 'tidak',
                        $umkm->created_at?->toDateTimeString() ?? '',
                        $umkm->updated_at?->toDateTimeString() ?? '',
                    ]);
                }
            });

            fclose($handle);
        }, $namaBerkas, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function produk(): StreamedResponse
    {
        $namaBerkas = 'produk-umkm-tambangan-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'umkm',
                'kode_umkm',
                'nama_produk',
                'harga',
                'keterangan',
                'foto',
                'urutan',
                'created_at',
                'updated_at',
            ]);

            UmkmProduk::with('umkm')->orderBy('umkm_id')->orderBy('urutan')->chunk(200, function ($daftarProduk) use ($handle): void {
                foreach ($daftarProduk as $produk) {
                    fputcsv($handle, [
                        $this->amanCsv($produk->umkm?->nama ?? ''),
                        $this->amanCsv($produk->umkm?->kode ?? ''),
                        $this->amanCsv($produk->nama),
                        $produk->harga,
                        $this->amanCsv($produk->keterangan),
                        $this->amanCsv($produk->foto),
                        $produk->urutan,
                        $produk->created_at?->toDateTimeString() ?? '',
                        $produk->updated_at?->toDateTimeString() ?? '',
                    ]);
                }
            });

            fclose($handle);
        }, $namaBerkas, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Lindungi sel teks CSV dari injeksi rumus (=, +, -, @).
     */
    private function amanCsv(?string $nilai): string
    {
        if ($nilai === null || $nilai === '') {
            return '';
        }

        if (in_array($nilai[0], ['=', '+', '-', '@'], true)) {
            return "'".$nilai;
        }

        return $nilai;
    }
}
