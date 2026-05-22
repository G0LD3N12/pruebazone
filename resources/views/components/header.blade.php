{{--
    Header FenixZone/OmegaZone:
    - usa el banner real de OmegaZone como arte principal, sin deformarlo (object-cover)
    - muestra el skin SAMP del usuario a la derecha desde public/images/skins/{skin_id}.png
    - conserva acciones de cuenta como una barra discreta integrada al banner
--}}
@php
    /** @var \App\Models\User|null $user */
    $user = auth()->user();
    $skinId = $user?->skin_id ?? 0;
@endphp

<header class="relative h-32 md:h-40 overflow-hidden bg-transparent">
    <div class="relative oz-container h-full overflow-hidden border-x border-b border-oz-border/70 bg-oz-bg/85 shadow-[0_18px_60px_rgba(0,0,0,0.35)]">
        {{-- Banner real: queda centrado en el panel, dejando ver el background en los extremos. --}}
        <img
            src="{{ asset('images/banners/omegazone-roleplay.png') }}"
            alt="OmegaZone Roleplay"
            class="absolute inset-0 h-full w-full object-cover object-[center_45%] opacity-90"
            draggable="false"
        >

        {{-- Fundidos laterales para mezclar el panel central con el background de la página. --}}
        <div class="pointer-events-none absolute inset-y-0 left-0 w-20 md:w-32 bg-gradient-to-r from-oz-bg/95 via-oz-bg/35 to-transparent"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 w-20 md:w-32 bg-gradient-to-l from-oz-bg/95 via-oz-bg/35 to-transparent"></div>
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-oz-bg/10 via-transparent to-oz-bg/40"></div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-oz-bg/85 to-transparent"></div>

        <div class="relative h-full px-4 md:px-6 flex items-center justify-between gap-4">
        {{-- Link invisible sobre el arte central del banner. --}}
        <a href="{{ route(auth()->check() ? 'cuenta' : 'login') }}"
           class="absolute inset-y-0 left-0 right-0 md:right-80"
           aria-label="Ir al panel OmegaZone"></a>

        {{-- Avatar + quick-links --}}
        @auth
            <div class="hidden md:block absolute right-4 bottom-0 z-10 pointer-events-none">
                <img
                    src="{{ asset('images/skins/'.$skinId.'.png') }}"
                    alt="Skin de {{ $user->display_name }}"
                    class="h-[154px] w-auto drop-shadow-[0_12px_20px_rgba(0,0,0,0.7)]"
                    draggable="false"
                >
            </div>

            <div class="hidden md:flex absolute right-24 top-3 z-20 items-center overflow-hidden rounded-full border border-oz-border bg-oz-surface/95 text-[11px] font-semibold uppercase tracking-wide text-oz-ink-300 shadow-[0_12px_30px_rgba(0,0,0,0.35)] ring-1 ring-black/30">
                <div class="max-w-[170px] truncate border-r border-white/10 px-4 py-2.5 text-oz-ink-50">
                    {{ $user->display_name }}
                </div>

                <a href="{{ route('cuenta') }}"
                   class="group flex items-center gap-1.5 px-3 py-2.5 transition-colors duration-150 hover:bg-white/10 hover:text-oz-ink-50">
                    <span class="text-oz-gold-400/80 transition-transform duration-150 group-hover:translate-x-0.5">›</span>
                    <span>Cuenta</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="inline border-l border-white/10">
                    @csrf
                    <button type="submit"
                            class="group flex items-center gap-1.5 px-3 py-2.5 transition-colors duration-150 hover:bg-oz-red-500/15 hover:text-oz-red-500">
                        <span class="text-oz-gold-400/80 transition-transform duration-150 group-hover:translate-x-0.5">›</span>
                        <span>Salir</span>
                    </button>
                </form>
            </div>

            {{-- Fallback compacto para mobile: nombre + menú drawer. --}}
            <div class="md:hidden ml-auto flex items-center gap-3 rounded-md border border-oz-border bg-oz-bg/75 px-3 py-2 backdrop-blur-sm">
                <div class="text-right leading-tight">
                    <div class="max-w-[150px] truncate text-[11px] font-semibold uppercase tracking-wide text-oz-ink-50">
                        {{ $user->display_name }}
                    </div>
                </div>
                <button type="button" @click="$dispatch('toggle-sidebar')"
                        class="p-1.5 text-oz-ink-50" aria-label="Abrir menú">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        @endauth
        </div>
    </div>
</header>
