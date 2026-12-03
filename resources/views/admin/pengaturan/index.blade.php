@extends('layouts.admin')

@section('judul', 'Pengaturan Situs')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Pengaturan Situs</h1>
        <p class="section-subtitle">Menu khusus Super Admin (`pengaturan.kelola`).</p>
    </div>
</div>

<div class="card" style="max-width: 680px;">
    <div class="card-body" style="padding: 20px;">
        <p style="margin: 0 0 12px;">
            Formulir lengkap pengaturan situs (foto selayang pandang, kontak kelurahan, dan tautan resmi) dijadwalkan pada <strong>Fase 2</strong>.
        </p>
        <p style="margin: 0; color: var(--text-secondary);">
            Nilai kunci <code>kontak_kelurahan</code> saat ini:
            <strong>{{ $kontakKelurahan ?: 'Belum diisi' }}</strong>
        </p>
    </div>
</div>
@endsection
