<x-guest-layout :pageTitle="'Crear cuenta'">
    <div class="oz-card p-6 md:p-8 animate-fade-in-up">
        <header class="mb-6 text-center">
            <h1 class="font-display text-3xl tracking-wide text-oz-ink-50">Crear cuenta</h1>
            <p class="mt-1 text-xs text-oz-ink-300">Sumate a OmegaZone Roleplay y empezá tu historia.</p>
        </header>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label for="username" class="block text-xs uppercase tracking-wider text-oz-ink-500">
                    Nombre de personaje
                </label>
                <input id="username" name="username" type="text" required autofocus
                       autocomplete="username" maxlength="24"
                       value="{{ old('username') }}"
                       class="w-full rounded-md text-sm font-mono"
                       placeholder="Charles_Hyckets">
                <p class="text-[11px] text-oz-ink-500">
                    Letras, números y guion bajo. Estilo <span class="font-mono text-oz-ink-300">Nombre_Apellido</span>.
                </p>
                @error('username')
                    <p class="text-xs text-oz-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="email" class="block text-xs uppercase tracking-wider text-oz-ink-500">Email</label>
                <input id="email" name="email" type="email" required autocomplete="email"
                       value="{{ old('email') }}" maxlength="120"
                       class="w-full rounded-md text-sm"
                       placeholder="tucorreo@ejemplo.com">
                @error('email')
                    <p class="text-xs text-oz-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <span class="block text-xs uppercase tracking-wider text-oz-ink-500">Sexo del personaje</span>
                <div class="grid grid-cols-2 gap-2">
                    <label class="flex items-center justify-center gap-2 px-3 py-2 rounded-md border border-oz-border bg-oz-surface-2 text-sm cursor-pointer has-[:checked]:border-oz-ink-50 has-[:checked]:bg-oz-bg">
                        <input type="radio" name="sex" value="M" {{ old('sex', 'M') === 'M' ? 'checked' : '' }}
                               class="text-oz-ink-50 focus:ring-oz-ink-300 focus:ring-offset-0">
                        <i data-lucide="user" class="w-4 h-4 text-oz-ink-300"></i>
                        Masculino
                    </label>
                    <label class="flex items-center justify-center gap-2 px-3 py-2 rounded-md border border-oz-border bg-oz-surface-2 text-sm cursor-pointer has-[:checked]:border-oz-ink-50 has-[:checked]:bg-oz-bg">
                        <input type="radio" name="sex" value="F" {{ old('sex') === 'F' ? 'checked' : '' }}
                               class="text-oz-ink-50 focus:ring-oz-ink-300 focus:ring-offset-0">
                        <i data-lucide="user" class="w-4 h-4 text-oz-ink-300"></i>
                        Femenino
                    </label>
                </div>
                @error('sex')
                    <p class="text-xs text-oz-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-xs uppercase tracking-wider text-oz-ink-500">Contraseña</label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       class="w-full rounded-md text-sm">
                @error('password')
                    <p class="text-xs text-oz-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="password_confirmation" class="block text-xs uppercase tracking-wider text-oz-ink-500">
                    Confirmar contraseña
                </label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       autocomplete="new-password"
                       class="w-full rounded-md text-sm">
            </div>

            <button type="submit" class="oz-btn-primary w-full justify-center py-2.5">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                Crear mi cuenta
            </button>

            <div class="text-center text-xs text-oz-ink-500 pt-2 border-t border-oz-border">
                ¿Ya tenés cuenta?
                <a href="{{ route('login') }}" class="text-oz-ink-300 hover:text-oz-gold-400 transition-colors ml-1">
                    Iniciar sesión
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
