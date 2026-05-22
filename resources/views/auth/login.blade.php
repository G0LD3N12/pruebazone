@php /** Login customizado SAMP RP — usa username (Charles_Hyckets) en vez de email. */ @endphp
<x-guest-layout :pageTitle="'Iniciar sesión'">
    <div class="oz-card p-8 md:p-10 animate-fade-in-up relative overflow-hidden">
        {{-- Glow effect --}}
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-64 h-64 bg-oz-gold-400/10 rounded-full blur-3xl pointer-events-none"></div>
        
        <header class="mb-8 text-center relative">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-oz-surface-2 border border-oz-border/70 mb-4 shadow-lg">
                <i data-lucide="log-in" class="w-7 h-7 text-oz-gold-400"></i>
            </div>
            <h1 class="font-display text-3xl md:text-4xl tracking-wide text-oz-ink-50">Iniciar sesión</h1>
            <p class="mt-2 text-sm text-oz-ink-300">
                Ingresa con tu nombre de personaje SAMP
            </p>
        </header>

        @if (session('status'))
            <div class="mb-6 rounded-xl border border-oz-green-500/40 bg-oz-green-500/10 px-4 py-3 text-sm text-oz-ink-50 flex items-center gap-3">
                <i data-lucide="check-circle" class="w-5 h-5 text-oz-green-500 shrink-0"></i>
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5 relative">
            @csrf

            <div class="space-y-2">
                <label for="username" class="block text-xs uppercase tracking-wider text-oz-ink-400 font-medium">
                    Nombre de personaje
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                        <i data-lucide="user" class="w-4 h-4 text-oz-ink-500"></i>
                    </div>
                    <input id="username" name="username" type="text" required autofocus autocomplete="username"
                           value="{{ old('username') }}"
                           maxlength="24"
                           class="w-full rounded-xl text-sm font-mono pl-10 py-3 bg-oz-surface-2 border-oz-border/70 focus:border-oz-gold-400/50 focus:ring-oz-gold-400/20 transition-all duration-200"
                           placeholder="Charles_Hyckets">
                </div>
                @error('username')
                    <p class="text-xs text-oz-red-500 flex items-center gap-1.5 mt-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="password" class="block text-xs uppercase tracking-wider text-oz-ink-400 font-medium">
                    Contraseña
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                        <i data-lucide="lock" class="w-4 h-4 text-oz-ink-500"></i>
                    </div>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="w-full rounded-xl text-sm pl-10 py-3 bg-oz-surface-2 border-oz-border/70 focus:border-oz-gold-400/50 focus:ring-oz-gold-400/20 transition-all duration-200">
                </div>
                @error('password')
                    <p class="text-xs text-oz-red-500 flex items-center gap-1.5 mt-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <label class="flex items-center gap-2.5 text-sm text-oz-ink-300 select-none cursor-pointer py-1">
                <input type="checkbox" name="remember"
                       class="rounded-md border-oz-border bg-oz-surface-2 text-oz-gold-400 focus:ring-oz-gold-400/30 focus:ring-offset-0 w-4 h-4">
                <span>Recordarme en este dispositivo</span>
            </label>

            <button type="submit" class="oz-btn-gold w-full justify-center py-3 text-base shadow-[0_4px_14px_rgba(245,194,75,0.25)] hover:shadow-[0_6px_20px_rgba(245,194,75,0.35)] transition-all duration-200">
                <i data-lucide="log-in" class="w-5 h-5"></i>
                Entrar al panel
            </button>

            <div class="relative py-4">
                <div class="oz-divider"></div>
            </div>
            
            <p class="text-center text-sm text-oz-ink-400">
                ¿No tienes cuenta?
                <a href="{{ route('register') }}" class="text-oz-gold-400 hover:text-oz-amber-500 font-medium transition-colors ml-1">
                    Crear cuenta
                </a>
            </p>
        </form>
    </div>

    <div class="mt-6 text-center">
        <div class="inline-flex items-center gap-3 px-4 py-2.5 rounded-xl bg-oz-surface/80 border border-oz-border/50 text-xs text-oz-ink-400">
            <span>Demo:</span>
            <code class="font-mono text-oz-ink-300 bg-oz-surface-2 px-2 py-0.5 rounded">Charles_Hyckets</code>
            <span class="text-oz-ink-500">/</span>
            <code class="font-mono text-oz-ink-300 bg-oz-surface-2 px-2 py-0.5 rounded">demo1234</code>
        </div>
    </div>
</x-guest-layout>
