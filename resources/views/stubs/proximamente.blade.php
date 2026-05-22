@php
    /** @var string $pageTitle */
    /** @var string $pageIcon */
    /** @var string $pageGroup */
    /** @var string $pageSlug */

    $activeTab = match ($pageGroup) {
        'principal' => $pageSlug, // foro o principal
        default     => 'cuenta',
    };
    $activeSubtab = $pageGroup === 'cuenta' ? $pageSlug : null;
    $activeOption = $pageGroup === 'opciones' ? $pageSlug : 'principal';

    // En las páginas de "principal/foro" no tiene sentido mostrar quick-actions ni sub-tabs
    // (esos son específicos del context "Tu cuenta"). En cuenta/opciones se mantienen para
    // que la navegación se sienta consistente.
    $showAccountWidgets = $pageGroup !== 'principal';
@endphp

<x-app-layout
    :pageTitle="$pageTitle"
    :activeTab="$activeTab"
    :activeSubtab="$activeSubtab"
    :activeOption="$activeOption"
    :showSubTabs="$showAccountWidgets"
    :showQuickActions="$showAccountWidgets">

    <section class="oz-card flex flex-col items-center text-center px-6 py-16 md:py-24">
        <div class="flex items-center justify-center w-20 h-20 rounded-2xl bg-oz-surface-2 border border-oz-border text-oz-ink-300 mb-6">
            <i data-lucide="{{ $pageIcon }}" class="w-10 h-10" stroke-width="1"></i>
        </div>

        <h1 class="font-display text-4xl md:text-5xl tracking-wide text-oz-ink-50">
            {{ $pageTitle }}
        </h1>

        <p class="mt-3 max-w-md text-sm text-oz-ink-300 leading-relaxed">
            Esta sección estará disponible próximamente. Estamos trabajando para traerte la mejor
            experiencia de OmegaZone Roleplay 2026.
        </p>

        <div class="flex items-center gap-2 mt-8">
            <a href="{{ route('cuenta') }}" class="oz-btn-primary">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Volver a Tu cuenta
            </a>
            <a href="https://samp://s1.omegazone.net" class="oz-btn">
                <i data-lucide="play" class="w-4 h-4"></i>
                Conectar al servidor
            </a>
        </div>

        <div class="mt-10 flex items-center gap-1.5 text-[10px] uppercase tracking-widest text-oz-ink-500">
            <span class="oz-pulse-dot"></span>
            En desarrollo activo
        </div>
    </section>
</x-app-layout>
