<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-extrabold text-ink">Lupa Password</h1>
        <p class="text-xs text-muted mt-1 leading-relaxed">
            Masukkan email akun admin Anda. Kami akan mengirimkan tautan untuk mengatur ulang password.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <button type="submit" class="w-full py-3 rounded-xl bg-gold text-[#0a1431] font-bold text-sm hover:opacity-90 active:scale-[0.99] transition-all">
            Kirim Tautan Reset Password
        </button>

        <div class="text-center pt-2">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-accent hover:underline">
                &larr; Kembali ke halaman login
            </a>
        </div>
    </form>
</x-guest-layout>
