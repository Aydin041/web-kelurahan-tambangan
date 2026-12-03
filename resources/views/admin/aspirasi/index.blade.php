@extends('layouts.admin')

@section('judul', 'Kelola Aspirasi Warga')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Aspirasi Warga</h1>
        <p class="section-subtitle">Baca, tandai selesai, atau hapus aspirasi yang masuk dari halaman Kontak.</p>
    </div>
</div>

<div class="filter-bar">
    <div class="chip-list" role="navigation" aria-label="Filter status aspirasi">
        <a href="{{ route('admin.aspirasi.index') }}" class="chip {{ $statusAktif === '' ? 'is-active' : '' }}">
            Semua Status
        </a>
        @foreach (\App\Models\Aspirasi::STATUS as $kode => $label)
            <a href="{{ route('admin.aspirasi.index', ['status' => $kode]) }}" class="chip {{ $statusAktif === $kode ? 'is-active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Pengirim &amp; Kategori</th>
                <th>Ringkasan Pesan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarAspirasi as $aspirasi)
                <tr>
                    <td style="white-space: nowrap;">{{ $aspirasi->created_at?->format('d/m/Y H:i') }}</td>
                    <td>
                        <strong>{{ $aspirasi->nama ?: 'Anonim' }}</strong>
                        @if ($aspirasi->rw)
                            <span class="card-meta">· RW {{ $aspirasi->rw }}</span>
                        @endif
                        <br>
                        <span class="badge badge-accent">{{ $aspirasi->kategori }}</span>
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($aspirasi->pesan, 90) }}</td>
                    <td>
                        <span class="badge {{ $aspirasi->status === 'baru' ? 'badge-warning' : ($aspirasi->status === 'dibaca' ? 'badge-accent' : 'badge-success') }}">
                            {{ $aspirasi->labelStatus() }}
                        </span>
                    </td>
                    <td>
                        <div class="actions-inline">
                            <a href="{{ route('admin.aspirasi.show', $aspirasi) }}" class="btn btn-secondary btn-sm">Baca</a>
                            @if ($aspirasi->status !== 'selesai')
                                <form action="{{ route('admin.aspirasi.selesai', $aspirasi) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-primary btn-sm">Tandai Selesai</button>
                                </form>
                            @endif
                            <form
                                action="{{ route('admin.aspirasi.destroy', $aspirasi) }}"
                                method="POST"
                                style="margin: 0;"
                                onsubmit="return confirm('Hapus aspirasi ini?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="color: var(--text-secondary);">Belum ada aspirasi warga.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($daftarAspirasi->hasPages())
    <div class="pagination-wrap">
        {{ $daftarAspirasi->links() }}
    </div>
@endif
@endsection
