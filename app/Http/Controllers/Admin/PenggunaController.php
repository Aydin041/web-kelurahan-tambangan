<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PenggunaStoreRequest;
use App\Http\Requests\Admin\PenggunaUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        $daftarPengguna = User::orderBy('role')->orderBy('name')->get();

        return view('admin.pengguna.index', [
            'daftarPengguna' => $daftarPengguna,
        ]);
    }

    public function create(): View
    {
        return view('admin.pengguna.form', [
            'pengguna' => new User(['role' => 'admin', 'aktif' => true]),
            'daftarRole' => array_keys(config('permissions.roles', [])),
        ]);
    }

    public function store(PenggunaStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
            'aktif' => $request->boolean('aktif', true),
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $pengguna): View
    {
        return view('admin.pengguna.form', [
            'pengguna' => $pengguna,
            'daftarRole' => array_keys(config('permissions.roles', [])),
        ]);
    }

    public function update(PenggunaUpdateRequest $request, User $pengguna): RedirectResponse
    {
        $data = $request->validated();
        $aktif = $request->boolean('aktif');

        if ($pengguna->id === $request->user()->id && ! $aktif) {
            return back()
                ->withInput()
                ->withErrors(['aktif' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'aktif' => $aktif,
        ];

        if ($request->filled('password')) {
            $payload['password'] = $data['password'];
        }

        $pengguna->update($payload);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', "Data akun {$pengguna->name} berhasil diperbarui.");
    }

    public function toggleStatus(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->id === $request->user()->id && $pengguna->aktif) {
            return back()->with('galat', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $pengguna->update(['aktif' => ! $pengguna->aktif]);

        $statusLabel = $pengguna->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', "Akun {$pengguna->name} berhasil {$statusLabel}.");
    }
}
