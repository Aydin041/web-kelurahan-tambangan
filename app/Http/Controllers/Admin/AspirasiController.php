<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AspirasiController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');

        $daftarAspirasi = Aspirasi::query()
            ->when($status !== '' && array_key_exists($status, Aspirasi::STATUS), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.aspirasi.index', [
            'daftarAspirasi' => $daftarAspirasi,
            'statusAktif' => $status,
        ]);
    }

    public function show(Aspirasi $aspirasi): View
    {
        if ($aspirasi->status === 'baru') {
            $aspirasi->update(['status' => 'dibaca']);
        }

        return view('admin.aspirasi.show', [
            'aspirasi' => $aspirasi,
        ]);
    }

    public function selesai(Aspirasi $aspirasi): RedirectResponse
    {
        $aspirasi->update(['status' => 'selesai']);

        return redirect()
            ->route('admin.aspirasi.show', $aspirasi)
            ->with('sukses', 'Aspirasi ditandai selesai.');
    }

    public function destroy(Aspirasi $aspirasi): RedirectResponse
    {
        $aspirasi->delete();

        return redirect()
            ->route('admin.aspirasi.index')
            ->with('sukses', 'Aspirasi berhasil dihapus.');
    }
}
