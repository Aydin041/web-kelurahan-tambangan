@extends('layouts.admin')

@section('title', 'Tambah UMKM')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-extrabold text-ink">Tambah UMKM</h1>
        <p class="text-sm text-muted mt-1">Isi data usaha warga Kelurahan Tambangan.</p>
    </div>
    <a href="{{ route('admin.umkm.index') }}" class="text-sm font-semibold text-muted hover:text-ink">&larr; Kembali</a>
</div>

<form method="POST" action="{{ route('admin.umkm.store') }}">
    @csrf
    @include('admin.umkm._form')

    <div class="mt-6 flex items-center gap-3">
        <button type="submit" class="px-6 py-3 rounded-xl bg-accent text-white text-sm font-semibold hover:bg-accent-dark transition-colors">
            Simpan UMKM
        </button>
        <a href="{{ route('admin.umkm.index') }}" class="px-5 py-3 rounded-xl border border-border text-sm font-semibold text-muted hover:bg-surface">
            Batal
        </a>
    </div>
</form>
@endsection

@push('scripts')
    @vite('resources/js/coordinate-picker.js')
@endpush
