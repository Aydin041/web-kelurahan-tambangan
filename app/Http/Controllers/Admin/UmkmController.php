<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UmkmRequest;
use App\Models\KategoriUmkm;
use App\Models\Pengaturan;
use App\Models\Umkm;
use App\Services\QrService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UmkmController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');
        $status = (string) $request->query('status', '');

        $daftarUmkm = Umkm::query()
            ->with('kategori')
            ->withCount('produk')
            ->when($cari !== '', function ($query) use ($cari): void {
                $query->where(function ($sub) use ($cari): void {
                    $sub->where('nama', 'like', "%{$cari}%")
                        ->orWhere('pemilik', 'like', "%{$cari}%")
                        ->orWhere('kode', 'like', "%{$cari}%");
                });
            })
            ->when($kategori !== '', function ($query) use ($kategori): void {
                $query->where('kategori_id', $kategori);
            })
            ->when($status !== '' && array_key_exists($status, Umkm::STATUS), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.umkm.index', [
            'daftarUmkm' => $daftarUmkm,
            'daftarKategori' => KategoriUmkm::terurut()->get(),
            'cari' => $cari,
            'kategoriAktif' => $kategori,
            'statusAktif' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.umkm.form', [
            'umkm' => new Umkm([
                'kontak_mode' => 'lokasi_saja',
                'status' => 'draf',
                'persetujuan_pemilik' => false,
            ]),
            'daftarKategori' => KategoriUmkm::aktif()->terurut()->get(),
            'qrSvg' => null,
            'kontakKelurahan' => Pengaturan::nilai('kontak_kelurahan'),
        ]);
    }

    public function store(UmkmRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $fotoPath = null;
        if ($request->hasFile('foto_utama')) {
            $fotoPath = Storage::disk('uploads')->putFile('umkm', $request->file('foto_utama'));
        }

        $umkm = Umkm::create([
            'kode' => Umkm::generateKodeUnik(),
            'slug' => filled($data['slug'] ?? null)
                ? $data['slug']
                : Umkm::generateSlugUnik($data['nama']),
            'nama' => $data['nama'],
            'kategori_id' => $data['kategori_id'],
            'pemilik' => $data['pemilik'],
            'deskripsi' => $data['deskripsi'],
            'alamat' => $data['alamat'],
            'rt' => $data['rt'] ?? null,
            'rw' => $data['rw'] ?? null,
            'maps_url' => $data['maps_url'] ?? null,
            'jam_operasional' => $data['jam_operasional'] ?? null,
            'foto_utama' => $fotoPath,
            'kontak_mode' => $data['kontak_mode'],
            'wa_nomor' => $data['kontak_mode'] === 'whatsapp' ? ($data['wa_nomor'] ?? null) : null,
            'menu_pdf_url' => $data['menu_pdf_url'] ?? null,
            'persetujuan_pemilik' => $request->boolean('persetujuan_pemilik'),
            'status' => $data['status'],
            'is_dummy' => false,
        ]);

        return redirect()
            ->route('admin.umkm.edit', $umkm)
            ->with('sukses', "UMKM {$umkm->nama} berhasil ditambahkan. Anda dapat mengelola produk di bawah.");
    }

    public function edit(Umkm $umkm, QrService $qrService): View
    {
        $umkm->load('produk');

        return view('admin.umkm.form', [
            'umkm' => $umkm,
            'daftarKategori' => KategoriUmkm::query()
                ->where('aktif', true)
                ->orWhere('id', $umkm->kategori_id)
                ->terurut()
                ->get(),
            'qrSvg' => $qrService->buatSvg($umkm->urlQr(), 180),
            'kontakKelurahan' => Pengaturan::nilai('kontak_kelurahan'),
        ]);
    }

    public function update(UmkmRequest $request, Umkm $umkm): RedirectResponse
    {
        $data = $request->validated();
        $fotoPath = $umkm->foto_utama;

        if ($request->boolean('hapus_foto') && filled($fotoPath)) {
            if (! str_starts_with($fotoPath, 'img/')) {
                Storage::disk('uploads')->delete($fotoPath);
            }
            $fotoPath = null;
        }

        if ($request->hasFile('foto_utama')) {
            if (filled($fotoPath) && ! str_starts_with($fotoPath, 'img/')) {
                Storage::disk('uploads')->delete($fotoPath);
            }
            $fotoPath = Storage::disk('uploads')->putFile('umkm', $request->file('foto_utama'));
        }

        $umkm->update([
            'slug' => filled($data['slug'] ?? null)
                ? $data['slug']
                : Umkm::generateSlugUnik($data['nama'], $umkm->id),
            'nama' => $data['nama'],
            'kategori_id' => $data['kategori_id'],
            'pemilik' => $data['pemilik'],
            'deskripsi' => $data['deskripsi'],
            'alamat' => $data['alamat'],
            'rt' => $data['rt'] ?? null,
            'rw' => $data['rw'] ?? null,
            'maps_url' => $data['maps_url'] ?? null,
            'jam_operasional' => $data['jam_operasional'] ?? null,
            'foto_utama' => $fotoPath,
            'kontak_mode' => $data['kontak_mode'],
            'wa_nomor' => $data['kontak_mode'] === 'whatsapp' ? ($data['wa_nomor'] ?? null) : null,
            'menu_pdf_url' => $data['menu_pdf_url'] ?? null,
            'persetujuan_pemilik' => $request->boolean('persetujuan_pemilik'),
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('admin.umkm.edit', $umkm)
            ->with('sukses', "Perubahan pada {$umkm->nama} berhasil disimpan.");
    }

    public function destroy(Umkm $umkm): RedirectResponse
    {
        $umkm->load('produk');

        if (filled($umkm->foto_utama) && ! str_starts_with($umkm->foto_utama, 'img/')) {
            Storage::disk('uploads')->delete($umkm->foto_utama);
        }

        foreach ($umkm->produk as $produk) {
            if (filled($produk->foto) && ! str_starts_with($produk->foto, 'img/')) {
                Storage::disk('uploads')->delete($produk->foto);
            }
        }

        $nama = $umkm->nama;
        $umkm->delete();

        return redirect()
            ->route('admin.umkm.index')
            ->with('sukses', "UMKM {$nama} beserta seluruh produknya berhasil dihapus.");
    }

    public function unduhQr(Umkm $umkm, QrService $qrService): Response
    {
        $svg = $qrService->buatSvg($umkm->urlQr(), 400, false);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-'.$umkm->slug.'.svg"',
        ]);
    }
}
