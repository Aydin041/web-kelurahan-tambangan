@extends('layouts.admin')

@section('judul', 'Baca Aspirasi Warga')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Detail Aspirasi</h1>
        <p class="section-subtitle">Diterima pada {{ $aspirasi->created_at?->format('d M Y, H:i') }} WIB.</p>
    </div>
    <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-secondary">&larr; Kembali</a>
</div>

<div class="card" style="max-width: 760px;">
    <div class="card-body" style="padding: 22px; gap: 12px;">
        <div class="actions-inline">
            <span class="badge badge-accent">{{ $aspirasi->kategori }}</span>
            <span class="badge {{ $aspirasi->status === 'baru' ? 'badge-warning' : ($aspirasi->status === 'dibaca' ? 'badge-accent' : 'badge-success') }}">
                Status: {{ $aspirasi->labelStatus() }}
            </span>
        </div>

        <div>
            <strong>Pengirim:</strong> {{ $aspirasi->nama ?: 'Anonim' }}
            @if ($aspirasi->rw)
                (RW {{ $aspirasi->rw }})
            @endif
        </div>

        <div style="border-top: 1px solid var(--border-card); padding-top: 14px; white-space: pre-line; line-height: 1.7;">
            {{ $aspirasi->pesan }}
        </div>

        <div class="actions-inline" style="padding-top: 10px; border-top: 1px solid var(--border-card);">
            @if ($aspirasi->status !== 'selesai')
                <form action="{{ route('admin.aspirasi.selesai', $aspirasi) }}" method="POST" style="margin: 0;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-primary">Tandai Selesai</button>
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
                <button type="submit" class="btn btn-danger">Hapus Aspirasi</button>
            </form>
        </div>
    </div>
</div>
@endsection
