@extends('layouts.publik')

@section('judul', 'Masuk Admin — Portal UMKM Kelurahan Tambangan')

@section('konten')
<section class="section">
    <div class="container" style="max-width: 460px;">
        <div class="card">
            <div class="card-body" style="padding: 24px;">
                <h1 style="margin: 0 0 6px; font-size: 1.45rem;">Masuk Panel Admin</h1>
                <p style="margin: 0 0 18px; color: var(--text-secondary); font-size: 0.94rem;">
                    Gunakan akun admin atau Super Admin Kelurahan Tambangan.
                </p>

                <x-flash />

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control"
                            required
                            autofocus
                            autocomplete="email"
                        >
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control"
                            required
                            autocomplete="current-password"
                        >
                        @error('password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-check">
                            <input type="checkbox" name="ingat" value="1" {{ old('ingat') ? 'checked' : '' }}>
                            <span>Ingat sesi masuk saya di perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Masuk ke Panel Admin
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
