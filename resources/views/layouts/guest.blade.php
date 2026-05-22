<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle ?? 'Iniciar sesión' }} · {{ config('app.name', 'OmegaZone Roleplay') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen flex flex-col">

    <x-gta-silhouette />

    {{-- Header reducido (solo logo, sin avatar/quick-links porque es guest) --}}
    <div class="border-b border-oz-border bg-gradient-to-b from-oz-bg via-oz-surface to-oz-bg">
        <div class="max-w-7xl mx-auto px-4 h-28 flex items-center justify-center">
            <a href="/" class="flex flex-col items-center text-center select-none">
                <span class="flex items-center gap-2 leading-none">
                    <svg class="w-6 h-6 text-oz-gold-400 -mt-1" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M3 8l4 3 5-7 5 7 4-3-2 11H5L3 8zm2.6 9h12.8" stroke="currentColor" stroke-width="0.5"/>
                    </svg>
                    <span class="font-display text-4xl md:text-5xl tracking-wider text-oz-gold-400">OMEGAZONE</span>
                </span>
                <span class="font-display text-sm tracking-[0.5em] text-oz-ink-300 mt-1">SERVIDOR ROLEPLAY</span>
            </a>
        </div>
    </div>

    {{-- Card central --}}
    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </main>

    {{-- Footer slim --}}
    <footer class="border-t border-oz-border">
        <div class="max-w-7xl mx-auto px-4 h-12 flex items-center justify-center text-xs text-oz-ink-500">
            <span>OmegaZone Roleplay © 2011 — {{ now()->year }}</span>
        </div>
    </footer>
</body>
</html>

