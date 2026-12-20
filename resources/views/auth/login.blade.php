<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-extrabold text-ink">Masuk Panel Pengelola</h1>
        <p class="text-xs text-muted mt-1">Kelola data UMKM, foto, lokasi peta, dan QR menu.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="bg-bg border border-border rounded-xl p-3.5">
            <label for="captcha" class="block text-xs font-semibold text-ink mb-1.5">
                Verifikasi Keamanan: Berapa hasil dari <span class="text-accent font-extrabold">{{ $captchaQuestion ?? '...' }}</span>?
            </label>
            <input id="captcha" type="number" name="captcha" required autocomplete="off" placeholder="Masukkan angka jawaban"
                   class="w-full rounded-lg border-border text-sm focus:border-accent focus:ring-accent">
            <x-input-error :messages="$errors->get('captcha')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-border text-accent focus:ring-accent">
                <span class="ms-2 text-xs font-semibold text-muted">Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="w-full py-3 rounded-xl bg-gold text-[#0a1431] font-bold text-sm hover:opacity-90 transition-opacity">
            Masuk ke Dashboard
        </button>
    </form>
</x-guest-layout>
