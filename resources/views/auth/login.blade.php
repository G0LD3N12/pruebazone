@php /** Login customizado SAMP RP — usa username (Charles_Hyckets) en vez de email. */ @endphp
<x-guest-layout :pageTitle="'Iniciar sesión'">
    <div class="oz-card p-6 md:p-8 animate-fade-in-up">
        <header class="mb-6 text-center">
            <h1 class="font-display text-3xl tracking-wide text-oz-ink-50">Iniciar sesión</h1>
            <p class="mt-1 text-xs text-oz-ink-300">
                Ingresá con tu nombre de personaje SAMP (estilo <span class="font-mono text-oz-ink-50">Charles_Hyckets</span>).
            </p>
        </header>

        @if (session('status'))
            <div class="mb-4 rounded-md border border-oz-green-500/40 bg-oz-surface-2 px-3 py-2 text-xs text-oz-ink-50">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label for="username" class="block text-xs uppercase tracking-wider text-oz-ink-500">
                    Nombre de personaje
                </label>
                <input id="username" name="username" type="text" required autofocus autocomplete="username"
                       value="{{ old('username') }}"
                       maxlength="24"
                       class="w-full rounded-md text-sm font-mono"
                       placeholder="Charles_Hyckets">
                @error('username')
                    <p class="text-xs text-oz-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-xs uppercase tracking-wider text-oz-ink-500">
                    Contraseña
                </label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="w-full rounded-md text-sm">
                @error('password')
                    <p class="text-xs text-oz-red-500">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-xs text-oz-ink-300 select-none cursor-pointer">
                <input type="checkbox" name="remember"
                       class="rounded border-oz-border bg-oz-surface-2 text-oz-ink-50 focus:ring-oz-ink-300 focus:ring-offset-0">
                Recordarme en este dispositivo
            </label>

            <button type="submit" class="oz-btn-primary w-full justify-center py-2.5">
                <i data-lucide="log-in" class="w-4 h-4"></i>
                Entrar al panel
            </button>

            <div class="text-center text-xs text-oz-ink-500 pt-2 border-t border-oz-border">
                ¿No tenés cuenta?
                <a href="{{ route('register') }}" class="text-oz-ink-300 hover:text-oz-gold-400 transition-colors ml-1">
                    Crear cuenta
                </a>
            </div>
        </form>
    </div>

    <div class="mt-4 text-center text-[11px] text-oz-ink-500">
        Demo: <span class="font-mono text-oz-ink-300">Charles_Hyckets</span> / <span class="font-mono text-oz-ink-300">demo1234</span>
    </div>
</x-guest-layout>
