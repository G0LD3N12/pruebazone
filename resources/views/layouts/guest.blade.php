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
    <div class="border-b border-oz-border/50 bg-gradient-to-b from-oz-surface/80 via-oz-surface/60 to-transparent backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 h-32 flex items-center justify-center">
            <a href="/" class="flex flex-col items-center text-center select-none group">
                <span class="flex items-center gap-3 leading-none">
                    <div class="relative">
                        <svg class="w-8 h-8 text-oz-gold-400 transition-transform duration-300 group-hover:scale-110" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M3 8l4 3 5-7 5 7 4-3-2 11H5L3 8zm2.6 9h12.8" stroke="currentColor" stroke-width="0.5"/>
                        </svg>
                        <div class="absolute inset-0 bg-oz-gold-400/20 blur-xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <span class="font-display text-4xl md:text-5xl tracking-wider text-oz-gold-400 group-hover:text-oz-amber-500 transition-colors duration-300">OMEGAZONE</span>
                </span>
                <span class="font-display text-sm tracking-[0.5em] text-oz-ink-400 mt-2 group-hover:text-oz-ink-300 transition-colors duration-300">SERVIDOR ROLEPLAY</span>
            </a>
        </div>
    </div>

    {{-- Card central --}}
    <main class="flex-1 flex items-center justify-center px-4 py-16">
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </main>

    {{-- Footer slim --}}
    <footer class="border-t border-oz-border/40">
        <div class="max-w-7xl mx-auto px-4 h-14 flex items-center justify-center gap-6 text-xs text-oz-ink-500">
            <span>OmegaZone Roleplay © 2011 — {{ now()->year }}</span>
            <span class="text-oz-border">|</span>
            <a href="#" class="hover:text-oz-ink-300 transition-colors">Soporte</a>
        </div>
    </footer>
</body>
</html>

