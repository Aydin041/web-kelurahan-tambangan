<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk Pengelola — SIDIKU</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-ink antialiased min-h-screen flex flex-col justify-center items-center px-4 py-8" style="background: radial-gradient(ellipse at 70% 20%, #1a3672 0%, #0a1431 70%);">
    <div class="mb-6 animate-fade-up">
        <a href="{{ route('home') }}" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded-lg inline-block">
            <x-brand-logo :dark="true" />
        </a>
    </div>

    <div class="w-full sm:max-w-md bg-surface border border-border px-6 py-7 sm:px-8 sm:py-8 shadow-2xl rounded-2xl animate-fade-up-delay-1">
        {{ $slot }}
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-300 hover:text-gold transition-colors">
            &larr; Kembali ke Beranda SIDIKU
        </a>
    </div>
</body>
</html>
