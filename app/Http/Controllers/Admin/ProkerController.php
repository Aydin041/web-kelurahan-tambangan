<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProkerRequest;
use App\Models\Proker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProkerController extends Controller
{
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');
        $status = (string) $request->query('status', '');

        $daftarProker = Proker::query()
            ->withCount('galeri')
            ->when($cari !== '', function ($query) use ($cari): void {
                $query->where(function ($sub) use ($cari): void {
                    $sub->where('judul', 'like', "%{$cari}%")
                        ->orWhere('ringkasan', 'like', "%{$cari}%");
                });
            })
            ->when($kategori !== '' && array_key_exists($kategori, Proker::KATEGORI), function ($query) use ($kategori): void {
                $query->where('kategori', $kategori);
            })
            ->when($status !== '' && array_key_exists($status, Proker::STATUS), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.proker.index', [
            'daftarProker' => $daftarProker,
            'cari' => $cari,
            'kategoriAktif' => $kategori,
            'statusAktif' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.proker.form', [
            'proker' => new Proker([
                'status' => 'draf',
                'urutan' => (Proker::max('urutan') ?? 0) + 1,
            ]),
        ]);
    }

    public function store(ProkerRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $fotoPath = null;
        if ($request->hasFile('foto_sampul')) {
            $fotoPath = Storage::disk('uploads')->putFile('proker', $request->file('foto_sampul'));
        }

        $proker = Proker::create([
            'slug' => filled($data['slug'] ?? null)
                ? $data['slug']
                : Proker::generateSlugUnik($data['judul']),
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'ringkasan' => $data['ringkasan'],
            'tujuan' => $data['tujuan'],
            'isi' => $data['isi'],
            'foto_sampul' => $fotoPath,
            'tanggal_mulai' => $data['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $data['tanggal_selesai'] ?? null,
            'urutan' => $data['urutan'] ?? ((Proker::max('urutan') ?? 0) + 1),
            'status' => $data['status'],
            'is_dummy' => false,
        ]);

        return redirect()
            ->route('admin.proker.index')
            ->with('sukses', "Proker {$proker->judul} berhasil ditambahkan.");
    }

    public function edit(Proker $proker): View
    {
        return view('admin.proker.form', [
            'proker' => $proker,
        ]);
    }

    public function update(ProkerRequest $request, Proker $proker): RedirectResponse
    {
        $data = $request->validated();
        $fotoPath = $proker->foto_sampul;

        if ($request->boolean('hapus_foto') && filled($fotoPath)) {
            if (! str_starts_with($fotoPath, 'img/')) {
                Storage::disk('uploads')->delete($fotoPath);
            }
            $fotoPath = null;
        }

        if ($request->hasFile('foto_sampul')) {
            if (filled($fotoPath) && ! str_starts_with($fotoPath, 'img/')) {
                Storage::disk('uploads')->delete($fotoPath);
            }
            $fotoPath = Storage::disk('uploads')->putFile('proker', $request->file('foto_sampul'));
        }

        $proker->update([
            'slug' => filled($data['slug'] ?? null)
                ? $data['slug']
                : Proker::generateSlugUnik($data['judul'], $proker->id),
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'ringkasan' => $data['ringkasan'],
            'tujuan' => $data['tujuan'],
            'isi' => $data['isi'],
            'foto_sampul' => $fotoPath,
            'tanggal_mulai' => $data['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $data['tanggal_selesai'] ?? null,
            'urutan' => $data['urutan'] ?? $proker->urutan,
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('admin.proker.index')
            ->with('sukses', "Proker {$proker->judul} berhasil diperbarui.");
    }

    public function destroy(Proker $proker): RedirectResponse
    {
        if (filled($proker->foto_sampul) && ! str_starts_with($proker->foto_sampul, 'img/')) {
            Storage::disk('uploads')->delete($proker->foto_sampul);
        }

        $judul = $proker->judul;
        $proker->delete();

        return redirect()
            ->route('admin.proker.index')
            ->with('sukses', "Proker {$judul} berhasil dihapus.");
    }
}
