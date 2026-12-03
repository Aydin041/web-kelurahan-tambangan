@extends('layouts.admin')

@section('judul', 'Log Aktivitas')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Log Aktivitas</h1>
        <p class="section-subtitle">Catatan perubahan data dan aktivitas masuk panel admin (hanya baca).</p>
    </div>
</div>

<div class="filter-bar">
    <form action="{{ route('admin.log.index') }}" method="GET" class="actions-inline">
        <select name="aksi" class="form-control" style="max-width: 220px;" aria-label="Filter aksi">
            <option value="">Semua Aksi</option>
            @foreach (\App\Models\LogAktivitas::AKSI as $kode => $label)
                <option value="{{ $kode }}" {{ $aksiAktif === $kode ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <select name="objek" class="form-control" style="max-width: 240px;" aria-label="Filter objek">
            <option value="">Semua Objek</option>
            @foreach ($daftarObjek as $objek)
                <option value="{{ $objek }}" {{ $objekAktif === $objek ? 'selected' : '' }}>{{ $objek }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if ($aksiAktif !== '' || $objekAktif !== '')
            <a href="{{ route('admin.log.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Pengguna</th>
                <th>Aksi</th>
                <th>Objek</th>
                <th>Ringkasan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarLog as $log)
                <tr>
                    <td style="white-space: nowrap;">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $log->user?->name ?? 'Sistem / Terhapus' }}</td>
                    <td>
                        <span class="badge {{ $log->aksi === 'hapus' ? 'badge-danger' : ($log->aksi === 'tambah' ? 'badge-success' : 'badge-accent') }}">
                            {{ \App\Models\LogAktivitas::AKSI[$log->aksi] ?? ucfirst($log->aksi) }}
                        </span>
                    </td>
                    <td><code>{{ $log->objek }}</code></td>
                    <td>{{ $log->ringkasan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="color: var(--text-secondary);">Belum ada catatan aktivitas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($daftarLog->hasPages())
    <div class="pagination-wrap">
        {{ $daftarLog->links() }}
    </div>
@endif
@endsection
