@extends('layouts.admin')

@section('judul', 'Kelola Pengguna')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Kelola Pengguna Admin</h1>
        <p class="section-subtitle">Khusus Super Admin: tambah akun, ubah peran, reset password, atau nonaktifkan akses.</p>
    </div>
    <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Peran</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftarPengguna as $pengguna)
                <tr>
                    <td>
                        <strong>{{ $pengguna->name }}</strong>
                        @if ($pengguna->id === auth()->id())
                            <span class="badge">Anda</span>
                        @endif
                    </td>
                    <td>{{ $pengguna->email }}</td>
                    <td>
                        <span class="badge badge-accent">{{ $pengguna->role }}</span>
                    </td>
                    <td>
                        <span class="badge {{ $pengguna->aktif ? 'badge-success' : 'badge-danger' }}">
                            {{ $pengguna->aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
                        <div class="actions-inline">
                            <a href="{{ route('admin.pengguna.edit', $pengguna) }}" class="btn btn-secondary btn-sm">Ubah / Reset Password</a>
                            @if ($pengguna->id !== auth()->id())
                                <form action="{{ route('admin.pengguna.toggle', $pengguna) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn {{ $pengguna->aktif ? 'btn-danger' : 'btn-secondary' }} btn-sm">
                                        {{ $pengguna->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
