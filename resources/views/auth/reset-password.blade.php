<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-extrabold text-ink">Atur Ulang Password</h1>
        <p class="text-xs text-muted mt-1">Masukkan password baru untuk akun pengelola Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                   class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Password Baru</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-ink mb-1.5">Konfirmasi Password Baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <button type="submit" class="w-full py-3 rounded-xl bg-gold text-[#0a1431] font-bold text-sm hover:opacity-90 active:scale-[0.99] transition-all">
            Simpan Password Baru
        </button>
    </form>
</x-guest-layout>
