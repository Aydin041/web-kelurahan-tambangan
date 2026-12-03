<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\Umkm;
use App\Services\QrService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class UmkmPublikController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');

        $daftarUmkm = Umkm::tayang()
            ->withCount('produk')
            ->when($cari !== '', function ($query) use ($cari): void {
                $query->where(function ($sub) use ($cari): void {
                    $sub->where('nama', 'like', "%{$cari}%")
                        ->orWhere('pemilik', 'like', "%{$cari}%")
                        ->orWhere('deskripsi', 'like', "%{$cari}%")
                        ->orWhere('alamat', 'like', "%{$cari}%");
                });
            })
            ->when($kategori !== '' && array_key_exists($kategori, Umkm::KATEGORI), function ($query) use ($kategori): void {
                $query->where('kategori', $kategori);
            })
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return view('publik.umkm-index', [
            'daftarUmkm' => $daftarUmkm,
            'cari' => $cari,
            'kategoriAktif' => $kategori,
        ]);
    }

    public function show(string $slug, QrService $qrService): View
    {
        $umkm = Umkm::tayang()
            ->with('produk')
            ->where('slug', $slug)
            ->firstOrFail();

        $kontakKelurahan = $umkm->kontak_mode === 'via_kelurahan'
            ? Pengaturan::nilai('kontak_kelurahan')
            : null;

        return view('publik.umkm-detail', [
            'umkm' => $umkm,
            'kontakKelurahan' => $kontakKelurahan,
            'qrSvg' => $qrService->buatSvg($umkm->urlQr(), 180),
        ]);
    }

    public function cetakQr(Request $request, string $slug, QrService $qrService): View|Response
    {
        $umkm = Umkm::where('slug', $slug)->first();

        if (! $umkm || ($umkm->status !== 'tayang' && ! $request->user()?->can('umkm.kelola'))) {
            return response()->view('publik.umkm-tidak-tersedia', [], 404);
        }

        return view('publik.umkm-cetak-qr', [
            'umkm' => $umkm,
            'qrSvg' => $qrService->buatSvg($umkm->urlQr(), 280),
        ]);
    }
}
