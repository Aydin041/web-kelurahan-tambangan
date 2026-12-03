<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogAktivitasController extends Controller
{
    public function __invoke(Request $request): View
    {
        $aksi = (string) $request->query('aksi', '');
        $objek = (string) $request->query('objek', '');

        $daftarObjek = LogAktivitas::query()
            ->select('objek')
            ->distinct()
            ->orderBy('objek')
            ->pluck('objek');

        $daftarLog = LogAktivitas::query()
            ->with('user')
            ->when($aksi !== '' && array_key_exists($aksi, LogAktivitas::AKSI), fn ($q) => $q->where('aksi', $aksi))
            ->when($objek !== '', fn ($q) => $q->where('objek', $objek))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.log.index', [
            'daftarLog' => $daftarLog,
            'daftarObjek' => $daftarObjek,
            'aksiAktif' => $aksi,
            'objekAktif' => $objek,
        ]);
    }
}
