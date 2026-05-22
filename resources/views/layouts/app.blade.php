@php
    /** @var string $pageTitle */
    /** @var string $activeTab */
    /** @var string|null $activeSubtab */
    /** @var string|null $activeOption */
    /** @var bool $showSubTabs */
    /** @var bool $showQuickActions */

    $servers = \App\Models\Server::with('latestStat')->orderBy('sort')->get();
@endphp
<!DOCTYPE html>
<html lang="es" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle ?? 'Tu cuenta' }} · {{ config('app.name', 'OmegaZone Roleplay') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen flex flex-col"
      x-data="{ sidebarOpen: false }"
      @keydown.escape.window="sidebarOpen = false"
      @toggle-sidebar.window="sidebarOpen = !sidebarOpen">

    {{-- Background visible en los extremos del panel central, independiente del fondo del body. --}}
    <div aria-hidden="true"
         class="pointer-events-none fixed inset-0 z-0 bg-cover bg-top bg-no-repeat opacity-70"
         style="background-image: url('{{ asset('images/backgrounds/omegazone-skyline.jpg') }}')"></div>
    <div aria-hidden="true"
         class="pointer-events-none fixed inset-0 z-0 bg-gradient-to-b from-oz-bg/25 via-oz-bg/55 to-oz-bg/85"></div>

    <div class="relative z-10 flex min-h-screen flex-col">
    <x-topbar :servers="$servers" />
    <x-header />
    <x-nav-tabs :active="$activeTab" />

    <main class="flex-1 w-full px-3 py-4 sm:px-4 sm:py-5">
        <div class="oz-page-shell">
        <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_300px] gap-5 items-start">

            {{-- Columna principal --}}
            <div class="space-y-5 min-w-0">

                @if ($showQuickActions)
                    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                        <x-quick-action :href="route('stub.cambiar-nombre')"    icon="user-pen"   label="Cambiar nombre" />
                        <x-quick-action :href="route('stub.comprar-vehiculos')" icon="car-front"  label="Comprar vehículos" />
                        <x-quick-action :href="route('stub.comprar-ropa')"      icon="shirt"      label="Comprar ropa" />
                        <x-quick-action :href="route('stub.cnum')"              icon="smartphone" label="Cambiar número" />
                    </section>
                @endif

                @if ($showSubTabs)
                    <x-sub-tabs :active="$activeSubtab" />
                @endif

                {{-- Slot principal --}}
                {{ $slot }}
            </div>

            {{-- Sidebar derecho: sticky desktop, drawer mobile --}}
            <div class="hidden xl:block">
                <div class="sticky top-4">
                    <x-sidebar :activeOption="$activeOption" />
                </div>
            </div>

            {{-- Drawer mobile --}}
            <div class="xl:hidden fixed inset-0 z-50" x-show="sidebarOpen" x-cloak
                 x-transition.opacity>
                <div class="absolute inset-0 bg-oz-bg/80 backdrop-blur-sm" @click="sidebarOpen = false"></div>
                <div class="absolute inset-y-0 right-0 w-[88%] max-w-sm bg-oz-bg border-l border-oz-border overflow-y-auto p-4"
                     x-show="sidebarOpen"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="translate-x-full">
                    <button type="button" @click="sidebarOpen = false"
                            class="ml-auto flex items-center justify-center w-9 h-9 rounded-md text-oz-ink-300 hover:bg-oz-surface-2"
                            aria-label="Cerrar">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                    <x-sidebar :activeOption="$activeOption" />
                </div>
            </div>

        </div>
        </div>
    </main>

    {{-- Footer slim --}}
    <footer class="border-t border-oz-border/40 mt-12 bg-oz-surface/30 backdrop-blur-sm">
        <div class="oz-container px-4 h-14 flex items-center justify-between text-xs text-oz-ink-500">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-oz-gold-400/60" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M3 8l4 3 5-7 5 7 4-3-2 11H5L3 8zm2.6 9h12.8" stroke="currentColor" stroke-width="0.5"/>
                </svg>
                <span>OmegaZone Roleplay © 2011 — {{ now()->year }}</span>
            </span>
            <div class="flex items-center gap-6">
                <a href="#" class="hover:text-oz-ink-300 transition-colors">Términos</a>
                <a href="#" class="hover:text-oz-ink-300 transition-colors">Privacidad</a>
                <a href="#" class="hover:text-oz-gold-400 transition-colors font-medium">Soporte</a>
            </div>
        </div>
    </footer>

        @auth
            @include('partials._change-email-modal')
        @endauth
    </div>
</body>
</html>
