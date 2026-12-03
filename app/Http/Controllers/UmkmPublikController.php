<?php

namespace App\Http\Controllers;

use App\Models\KategoriUmkm;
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

        $daftarKategori = KategoriUmkm::aktif()
            ->whereHas('umkm', fn ($query) => $query->tayang())
            ->terurut()
            ->get();

        $daftarUmkm = Umkm::tayang()
            ->with('kategori')
            ->withCount('produk')
            ->when($cari !== '', function ($query) use ($cari): void {
                $query->where(function ($sub) use ($cari): void {
                    $sub->where('nama', 'like', "%{$cari}%")
                        ->orWhere('pemilik', 'like', "%{$cari}%")
                        ->orWhere('deskripsi', 'like', "%{$cari}%")
                        ->orWhere('alamat', 'like', "%{$cari}%");
                });
            })
            ->when($kategori !== '', function ($query) use ($kategori): void {
                $query->whereHas('kategori', function ($sub) use ($kategori): void {
                    $sub->where('slug', $kategori)->where('aktif', true);
                });
            })
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return view('publik.umkm-index', [
            'daftarUmkm' => $daftarUmkm,
            'daftarKategori' => $daftarKategori,
            'cari' => $cari,
            'kategoriAktif' => $kategori,
        ]);
    }

    public function show(string $slug, QrService $qrService): View
    {
        $umkm = Umkm::tayang()
            ->with(['kategori', 'produk'])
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
