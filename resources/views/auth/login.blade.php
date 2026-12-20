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
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-semibold text-ink">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-accent hover:text-gold transition-colors">
                        Lupa Password?
                    </a>
                @endif
            </div>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="w-full rounded-xl border-border text-sm pr-11 focus:border-accent focus:ring-accent">
                <button type="button" id="toggle-password" aria-label="Tampilkan atau sembunyikan password"
                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-muted hover:text-ink transition-colors">
                    <svg id="eye-open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg id="eye-closed" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                        <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                        <line x1="2" y1="2" x2="22" y2="22"/>
                    </svg>
                </button>
            </div>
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

        <button type="submit" class="w-full py-3 rounded-xl bg-gold text-[#0a1431] font-bold text-sm hover:opacity-90 active:scale-[0.99] transition-all">
            Masuk ke Dashboard
        </button>
    </form>

    <script>
        document.getElementById('toggle-password')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isHidden);
            eyeClosed.classList.toggle('hidden', !isHidden);
        });
    </script>
</x-guest-layout>
