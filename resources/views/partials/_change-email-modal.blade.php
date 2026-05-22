{{-- Modal Alpine "Cambiar correo" — abierto por trigger global con $dispatch('open-email-modal') --}}
<div x-data="{ open: false }"
     @open-email-modal.window="open = true"
     @keydown.escape.window="open = false"
     x-show="open" x-cloak
     class="fixed inset-0 z-[100] flex items-center justify-center p-4">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-oz-bg/80 backdrop-blur-sm"
         x-show="open"
         x-transition.opacity
         @click="open = false"></div>

    {{-- Card --}}
    <div class="relative w-full max-w-md oz-card overflow-hidden"
         x-show="open"
         x-transition:enter="transition ease-oz duration-200"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2">

        <div class="oz-card-title flex items-center justify-between">
            <span class="flex items-center gap-2">
                <i data-lucide="mail" class="w-4 h-4 text-oz-ink-300"></i>
                Cambiar dirección de correo
            </span>
            <button type="button" @click="open = false"
                    class="text-oz-ink-500 hover:text-oz-ink-50 transition-colors"
                    aria-label="Cerrar">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('email.update') }}" class="p-5 space-y-4">
            @csrf
            @method('PATCH')

            <p class="text-xs text-oz-ink-300 leading-relaxed">
                Por seguridad, ingresá tu contraseña actual antes de cambiar tu correo electrónico.
            </p>

            <div class="space-y-1.5">
                <label for="modal_current_password" class="block text-xs uppercase tracking-wider text-oz-ink-500">
                    Contraseña actual
                </label>
                <input id="modal_current_password" name="current_password" type="password" required
                       autocomplete="current-password"
                       class="w-full rounded-md text-sm">
                @error('current_password')
                    <p class="text-xs text-oz-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label for="modal_email" class="block text-xs uppercase tracking-wider text-oz-ink-500">
                    Nuevo email
                </label>
                <input id="modal_email" name="email" type="email" required
                       value="{{ old('email', auth()->user()->email) }}"
                       autocomplete="email"
                       class="w-full rounded-md text-sm">
                @error('email')
                    <p class="text-xs text-oz-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" @click="open = false" class="oz-btn">Cancelar</button>
                <button type="submit" class="oz-btn-primary">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Auto-abrir modal si hay error de validación al actualizar email --}}
@if ($errors->has('current_password') || $errors->has('email'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.dispatchEvent(new CustomEvent('open-email-modal'));
        });
    </script>
@endif
