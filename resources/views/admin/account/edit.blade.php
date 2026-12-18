@extends('layouts.admin')

@section('title', 'Ubah Password')

@section('content')
<div class="max-w-lg">
    <h1 class="text-2xl font-extrabold text-ink mb-1">Ubah Password</h1>
    <p class="text-sm text-muted mb-6">Perbarui password akun admin Anda.</p>

    <form method="POST" action="{{ route('admin.akun.update') }}" class="bg-surface border border-border rounded-2xl p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="current_password" class="block text-sm font-semibold text-ink mb-1.5">Password Saat Ini</label>
            <input type="password" id="current_password" name="current_password" required class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            @error('current_password') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Password Baru</label>
            <input type="password" id="password" name="password" required class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            @error('password') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-ink mb-1.5">Konfirmasi Password Baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
        </div>

        <button type="submit" class="px-6 py-3 rounded-xl bg-accent text-white text-sm font-semibold hover:bg-accent-dark transition-colors">
            Simpan Password
        </button>
    </form>
</div>
@endsection
