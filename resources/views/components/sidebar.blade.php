@props([
    'user' => null,
    'servers' => null,
    'playersOnline' => 0,
    'tournaments' => null,
    'globalStats' => null,
    'gangs' => null,
    'topPlayers' => null,
    'activeOption' => 'principal',
])

@php
    $user = $user ?? auth()->user();
    $servers = $servers ?? \App\Models\Server::with('latestStat')->orderBy('sort')->get();
    $tournaments = $tournaments ?? \App\Models\Tournament::with('scores')->orderBy('sort')->get();
    $globalStats = $globalStats ?? \App\Models\GlobalStat::orderBy('sort')->get();
    $gangs = $gangs ?? \App\Models\Gang::orderByDesc('points')->limit(5)->get();
    $topPlayers = $topPlayers ?? \App\Models\User::orderByDesc('oz_coins')->orderByDesc('level')->limit(5)->get();

    if (!$playersOnline) {
        $playersOnline = $servers->sum(fn ($s) => $s->latestStat?->players_online ?? 0);
    }

    $sidebarLinks = [
        ['slug' => 'principal',         'label' => 'Panel principal',        'route' => 'cuenta'],
        ['slug' => 'comprar-ropa',      'label' => 'Comprar ropa',           'route' => 'stub.comprar-ropa'],
        ['slug' => 'comprar-vehiculos', 'label' => 'Comprar vehículos',      'route' => 'stub.comprar-vehiculos'],
        ['slug' => 'cambiar-nombre',    'label' => 'Cambiar nombre',         'route' => 'stub.cambiar-nombre'],
        ['slug' => 'crear-banda',       'label' => 'Crear banda',            'route' => 'stub.crear-banda'],
        ['slug' => 'top-bandas',        'label' => 'Top bandas',             'route' => 'stub.top-bandas'],
        ['slug' => 'cc',                'label' => 'Cambiar contraseña',     'route' => 'password.edit'],
        ['slug' => 'cs',                'label' => 'Cambiar de sexo',        'route' => 'stub.cs'],
        ['slug' => 'comprar-vip',       'label' => 'Comprar membresía VIP',  'route' => 'stub.comprar-vip'],
        ['slug' => 'sorteos',           'label' => 'Sorteos semanales',      'route' => 'stub.sorteos'],
        ['slug' => 'invitar-amigo',     'label' => 'Invitar a un amigo',     'route' => 'stub.invitar-amigo'],
        ['slug' => 'comprar-prendas',   'label' => 'Comprar prendas',        'route' => 'stub.comprar-prendas'],
    ];
@endphp

<aside class="space-y-4">

    {{-- ═════════ Card hero "Tu cuenta" ═════════ --}}
    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2">
            <i data-lucide="wallet" class="w-4 h-4 text-oz-ink-300"></i>
            <span>Tu cuenta</span>
        </div>
        <dl class="divide-y divide-oz-border">
            <div class="flex items-baseline justify-between px-4 py-3">
                <dt class="text-xs uppercase tracking-wider text-oz-ink-500">Moneda</dt>
                <dd class="flex items-baseline gap-2">
                    <span class="oz-badge-oz">OZ</span>
                    <span class="font-mono text-2xl text-oz-gold-400 tabular-nums">{{ number_format($user->oz_coins) }}</span>
                </dd>
            </div>
            <div class="flex items-baseline justify-between px-4 py-3">
                <dt class="text-xs uppercase tracking-wider text-oz-ink-500">Dinero</dt>
                <dd class="font-mono text-2xl text-oz-ink-50 tabular-nums">${{ number_format($user->money, 0, ',', '.') }}</dd>
            </div>
            <div class="flex items-baseline justify-between px-4 py-3">
                <dt class="text-xs uppercase tracking-wider text-oz-ink-500">Nivel</dt>
                <dd class="font-mono text-2xl text-oz-ink-50 tabular-nums">{{ $user->level }}</dd>
            </div>
        </dl>
    </section>

    {{-- ═════════ Banner Comprar OZ ═════════ --}}
    <a href="{{ route('stub.comprar-oz') }}"
       class="block oz-card relative overflow-hidden p-4 hover:bg-oz-surface-2 transition-colors duration-150 ease-oz group ring-1 ring-oz-gold-400/30 hover:ring-oz-gold-400/60">
        <div class="flex items-center gap-3">
            <span class="flex items-center justify-center w-12 h-12 rounded-lg bg-oz-bg border border-oz-gold-400/40">
                <svg class="w-6 h-6 text-oz-gold-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M3 8l4 3 5-7 5 7 4-3-2 11H5L3 8zm2.6 9h12.8" stroke="currentColor" stroke-width="0.5"/>
                </svg>
            </span>
            <div class="flex-1 leading-tight">
                <div class="font-display text-2xl tracking-wide text-oz-gold-400">OZ</div>
                <div class="text-xs uppercase tracking-widest text-oz-ink-300 group-hover:text-oz-ink-50">Comprar productos</div>
            </div>
            <i data-lucide="arrow-right" class="w-4 h-4 text-oz-ink-500 group-hover:text-oz-gold-400 group-hover:translate-x-0.5 transition-all"></i>
        </div>
    </a>

    {{-- ═════════ Tus opciones ═════════ --}}
    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2">
            <i data-lucide="settings-2" class="w-4 h-4 text-oz-ink-300"></i>
            <span>Tus opciones</span>
        </div>
        <nav class="py-2">
            @foreach ($sidebarLinks as $link)
                <x-side-link :href="route($link['route'])" :active="$activeOption === $link['slug']">
                    {{ $link['label'] }}
                </x-side-link>
            @endforeach
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="oz-side-link w-full text-left">
                    <span>Salir</span>
                </button>
            </form>
        </nav>
    </section>

    {{-- ═════════ Jugadores conectados ═════════ --}}
    <section class="oz-card text-center px-4 py-5">
        <div class="text-[10px] uppercase tracking-widest text-oz-ink-500 mb-1">Jugadores conectados</div>
        <div class="flex items-baseline justify-center gap-2">
            <span class="font-mono text-4xl font-semibold text-oz-ink-50 tabular-nums">{{ number_format($playersOnline) }}</span>
        </div>
        <div class="flex items-center justify-center gap-1.5 mt-1.5">
            <span class="oz-pulse-dot"></span>
            <span class="text-[10px] uppercase tracking-widest text-oz-green-500 font-medium">En vivo</span>
        </div>
    </section>

    {{-- ═════════ Estado de los servidores ═════════ --}}
    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2">
            <i data-lucide="server" class="w-4 h-4 text-oz-ink-300"></i>
            <span>Estado de los servidores</span>
        </div>
        <div>
            @foreach ($servers as $server)
                <x-server-row :server="$server" />
            @endforeach
        </div>
    </section>

    {{-- ═════════ Estadísticas globales ═════════ --}}
    @if ($globalStats->isNotEmpty())
    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2">
            <i data-lucide="bar-chart-3" class="w-4 h-4 text-oz-ink-300"></i>
            <span>Estadísticas globales</span>
        </div>
        <dl>
            @foreach ($globalStats as $stat)
                <div class="oz-info-row">
                    <dt class="oz-info-label">
                        <span>{{ $stat->label }}</span>
                    </dt>
                    <dd class="oz-info-value">{{ $stat->value }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
    @endif

    {{-- ═════════ Torneos LV/LS/SF/Maratón ═════════ --}}
    @if ($tournaments->isNotEmpty())
    <section class="oz-card overflow-hidden" x-data="{ tab: '{{ $tournaments->first()->slug }}' }">
        <div class="oz-card-title flex items-center gap-2">
            <i data-lucide="trophy" class="w-4 h-4 text-oz-ink-300"></i>
            <span>Torneos</span>
        </div>
        <div class="flex border-b border-oz-border text-[11px] tracking-wider uppercase">
            @foreach ($tournaments as $t)
                <button type="button" @click="tab = '{{ $t->slug }}'"
                        :class="tab === '{{ $t->slug }}' ? 'text-oz-ink-50 border-oz-ink-50' : 'text-oz-ink-500 border-transparent hover:text-oz-ink-300'"
                        class="flex-1 py-2 border-b-2 transition-colors duration-150">
                    {{ $t->city }}
                </button>
            @endforeach
        </div>
        @foreach ($tournaments as $t)
            <ol x-show="tab === '{{ $t->slug }}'" x-cloak class="px-3 py-2 space-y-1.5">
                @forelse ($t->scores->take(5) as $score)
                    <li class="flex items-center gap-3 text-xs">
                        <span @class([
                            'flex items-center justify-center w-6 h-6 rounded-full font-mono font-semibold shrink-0',
                            'bg-oz-gold-400 text-oz-bg' => $score->position === 1,
                            'bg-oz-surface-2 text-oz-ink-50' => $score->position === 2,
                            'bg-oz-surface-2 text-oz-ink-300' => $score->position >= 3,
                        ])>{{ $score->position }}</span>
                        <span class="flex-1 truncate text-oz-ink-50">{{ str_replace('_', ' ', $score->player_name) }}</span>
                        <span class="font-mono text-oz-ink-300 tabular-nums">{{ number_format($score->points) }}</span>
                    </li>
                @empty
                    <li class="text-xs text-oz-ink-500 italic px-2 py-3 text-center">Sin datos</li>
                @endforelse
            </ol>
        @endforeach
    </section>
    @endif

    {{-- ═════════ Top jugadores ═════════ --}}
    @if ($topPlayers->isNotEmpty())
    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2">
            <i data-lucide="users" class="w-4 h-4 text-oz-ink-300"></i>
            <span>Top jugadores</span>
        </div>
        <ol>
            @foreach ($topPlayers as $i => $player)
                <li class="flex items-center gap-3 px-4 py-2.5 text-xs border-b border-oz-border last:border-b-0">
                    <span class="font-mono text-oz-ink-500 w-5 text-right">{{ $i + 1 }}</span>
                    <span class="flex-1 truncate text-oz-ink-50">{{ $player->display_name }}</span>
                    <span class="oz-badge-oz">OZ</span>
                    <span class="font-mono text-oz-ink-300 tabular-nums shrink-0">{{ number_format($player->oz_coins) }}</span>
                </li>
            @endforeach
        </ol>
    </section>
    @endif

    {{-- ═════════ Top bandas ═════════ --}}
    @if ($gangs->isNotEmpty())
    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2">
            <i data-lucide="swords" class="w-4 h-4 text-oz-ink-300"></i>
            <span>Top bandas</span>
        </div>
        <ol>
            @foreach ($gangs as $i => $gang)
                <li class="flex items-center gap-3 px-4 py-2.5 text-xs border-b border-oz-border last:border-b-0">
                    <span class="font-mono text-oz-ink-500 w-5 text-right">{{ $i + 1 }}</span>
                    <span class="flex-1 truncate">
                        <span class="text-oz-ink-500 font-mono">[{{ $gang->tag }}]</span>
                        <span class="text-oz-ink-50 ml-1">{{ $gang->name }}</span>
                    </span>
                    <span class="font-mono text-oz-ink-300 tabular-nums shrink-0">{{ number_format($gang->points) }}</span>
                </li>
            @endforeach
        </ol>
    </section>
    @endif

    {{-- ═════════ Anuncio --}}
    <section class="oz-card p-4 flex items-start gap-3">
        <i data-lucide="info" class="w-5 h-5 text-oz-ink-300 mt-0.5 shrink-0"></i>
        <div class="text-xs text-oz-ink-300 leading-relaxed">
            <span class="text-oz-ink-50 font-medium">Servidor S5 próximamente.</span>
            Mientras tanto, jugá en S1 para conseguir puntos para el ranking del Maratón anual.
        </div>
    </section>
</aside>
