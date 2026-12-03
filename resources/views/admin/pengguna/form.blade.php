@extends('layouts.admin')

@section('judul', $pengguna->exists ? 'Ubah Pengguna: ' . $pengguna->name : 'Tambah Pengguna Baru')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">
            {{ $pengguna->exists ? 'Ubah Pengguna: ' . $pengguna->name : 'Tambah Pengguna Baru' }}
        </h1>
        <p class="section-subtitle">Password minimal 10 karakter sesuai aturan keamanan sistem.</p>
    </div>
    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-secondary">&larr; Kembali</a>
</div>

<div class="card" style="max-width: 640px;">
    <div class="card-body" style="padding: 20px;">
        <form
            action="{{ $pengguna->exists ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.store') }}"
            method="POST"
        >
            @csrf
            @if ($pengguna->exists)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap *</label>
                <input id="name" type="text" name="name" value="{{ old('name', $pengguna->name) }}" class="form-control" required>
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email *</label>
                <input id="email" type="email" name="email" value="{{ old('email', $pengguna->email) }}" class="form-control" required>
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="role" class="form-label">Peran *</label>
                <select id="role" name="role" class="form-control" required>
                    @foreach ($daftarRole as $role)
                        <option value="{{ $role }}" {{ old('role', $pengguna->role) === $role ? 'selected' : '' }}>
                            {{ $role }}
                        </option>
                    @endforeach
                </select>
                @error('role') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="password" class="form-label">
                        {{ $pengguna->exists ? 'Password Baru (kosongkan jika tetap)' : 'Password * (min. 10 karakter)' }}
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        {{ $pengguna->exists ? '' : 'required' }}
                    >
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Ulangi Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        {{ $pengguna->exists ? '' : 'required' }}
                    >
                </div>
            </div>

            <div class="form-group">
                <label class="form-check">
                    <input
                        type="checkbox"
                        name="aktif"
                        value="1"
                        {{ old('aktif', $pengguna->aktif) ? 'checked' : '' }}
                    >
                    <span>Akun aktif (dapat masuk ke panel admin)</span>
                </label>
                @error('aktif') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="actions-inline">
                <button type="submit" class="btn btn-primary">
                    {{ $pengguna->exists ? 'Simpan Perubahan' : 'Buat Akun' }}
                </button>
                <a href="{{ route('admin.pengguna.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
