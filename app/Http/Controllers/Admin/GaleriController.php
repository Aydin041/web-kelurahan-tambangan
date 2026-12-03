<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GaleriRequest;
use App\Models\Galeri;
use App\Models\Proker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');
        $status = (string) $request->query('status', '');

        $daftarGaleri = Galeri::query()
            ->with('proker')
            ->when($cari !== '', fn ($query) => $query->where('judul', 'like', "%{$cari}%"))
            ->when($kategori !== '' && array_key_exists($kategori, Galeri::KATEGORI), fn ($query) => $query->where('kategori', $kategori))
            ->when($status !== '' && array_key_exists($status, Galeri::STATUS), fn ($query) => $query->where('status', $status))
            ->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.galeri.index', [
            'daftarGaleri' => $daftarGaleri,
            'cari' => $cari,
            'kategoriAktif' => $kategori,
            'statusAktif' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.galeri.form', [
            'galeri' => new Galeri(['status' => 'tayang']),
            'daftarProker' => Proker::orderBy('urutan')->orderBy('judul')->get(),
        ]);
    }

    public function store(GaleriRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $fotoPath = Storage::disk('uploads')->putFile('galeri', $request->file('foto'));

        Galeri::create([
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'proker_id' => $data['proker_id'] ?? null,
            'foto' => $fotoPath,
            'tanggal_kegiatan' => $data['tanggal_kegiatan'] ?? null,
            'status' => $data['status'],
            'is_dummy' => false,
        ]);

        return redirect()
            ->route('admin.galeri.index')
            ->with('sukses', 'Foto galeri baru berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri): View
    {
        return view('admin.galeri.form', [
            'galeri' => $galeri,
            'daftarProker' => Proker::orderBy('urutan')->orderBy('judul')->get(),
        ]);
    }

    public function update(GaleriRequest $request, Galeri $galeri): RedirectResponse
    {
        $data = $request->validated();
        $fotoPath = $galeri->foto;

        if ($request->hasFile('foto')) {
            if (filled($fotoPath) && ! str_starts_with($fotoPath, 'img/')) {
                Storage::disk('uploads')->delete($fotoPath);
            }
            $fotoPath = Storage::disk('uploads')->putFile('galeri', $request->file('foto'));
        }

        $galeri->update([
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'proker_id' => $data['proker_id'] ?? null,
            'foto' => $fotoPath,
            'tanggal_kegiatan' => $data['tanggal_kegiatan'] ?? null,
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('admin.galeri.index')
            ->with('sukses', "Foto galeri {$galeri->judul} berhasil diperbarui.");
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        if (filled($galeri->foto) && ! str_starts_with($galeri->foto, 'img/')) {
            Storage::disk('uploads')->delete($galeri->foto);
        }

        $judul = $galeri->judul;
        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('sukses', "Foto galeri {$judul} berhasil dihapus.");
    }
}
