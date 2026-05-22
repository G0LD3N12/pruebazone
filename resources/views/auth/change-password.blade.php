<x-app-layout
    pageTitle="Cambiar contraseña"
    activeTab="cuenta"
    :activeSubtab="null"
    activeOption="cc">

    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2">
            <i data-lucide="lock-keyhole" class="w-4 h-4 text-oz-ink-300"></i>
            <span>Cambiar contraseña</span>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="p-5 md:p-6 space-y-4 max-w-md">
            @csrf
            @method('PUT')

            <p class="text-xs text-oz-ink-300 leading-relaxed">
                Por seguridad, ingresá tu contraseña actual antes de configurar la nueva.
            </p>

            <div class="space-y-1.5">
                <label for="current_password" class="block text-xs uppercase tracking-wider text-oz-ink-500">
                    Contraseña actual
                </label>
                <input id="current_password" name="current_password" type="password" required
                       autocomplete="current-password" class="w-full rounded-md text-sm">
                @error('current_password', 'updatePassword')
                    <p class="text-xs text-oz-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-xs uppercase tracking-wider text-oz-ink-500">
                    Nueva contraseña
                </label>
                <input id="password" name="password" type="password" required
                       autocomplete="new-password" class="w-full rounded-md text-sm">
                @error('password', 'updatePassword')
                    <p class="text-xs text-oz-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="password_confirmation" class="block text-xs uppercase tracking-wider text-oz-ink-500">
                    Confirmar contraseña
                </label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       autocomplete="new-password" class="w-full rounded-md text-sm">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="oz-btn-primary">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Actualizar contraseña
                </button>
                @if (session('status') === 'password-updated')
                    <span class="text-xs text-oz-green-500 flex items-center gap-1.5"
                          x-data="{ shown: true }" x-show="shown"
                          x-init="setTimeout(() => shown = false, 4000)">
                        <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                        Contraseña actualizada.
                    </span>
                @endif
            </div>
        </form>
    </section>
</x-app-layout>
