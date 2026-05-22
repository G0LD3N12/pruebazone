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
    <section class="oz-card oz-card-glow overflow-hidden">
        <div class="oz-card-title flex items-center gap-2.5">
            <div class="flex items-center justify-center w-6 h-6 rounded-lg bg-oz-gold-400/10">
                <i data-lucide="wallet" class="w-4 h-4 text-oz-gold-400"></i>
            </div>
            <span>Tu cuenta</span>
        </div>
        <dl class="divide-y divide-oz-border/50">
            <div class="flex items-baseline justify-between px-4 py-4">
                <dt class="text-xs uppercase tracking-wider text-oz-ink-500">Moneda</dt>
                <dd class="flex items-baseline gap-2.5">
                    <span class="oz-badge-oz">OZ</span>
                    <span class="font-mono text-2xl text-oz-gold-400 tabular-nums">{{ number_format($user->oz_coins) }}</span>
                </dd>
            </div>
            <div class="flex items-baseline justify-between px-4 py-4">
                <dt class="text-xs uppercase tracking-wider text-oz-ink-500">Dinero</dt>
                <dd class="font-mono text-2xl text-oz-green-500 tabular-nums">${{ number_format($user->money, 0, ',', '.') }}</dd>
            </div>
            <div class="flex items-baseline justify-between px-4 py-4">
                <dt class="text-xs uppercase tracking-wider text-oz-ink-500">Nivel</dt>
                <dd class="font-mono text-2xl text-oz-ink-50 tabular-nums">{{ $user->level }}</dd>
            </div>
        </dl>
    </section>

    {{-- ═════════ Banner Comprar OZ ═════════ --}}
    <a href="{{ route('stub.comprar-oz') }}"
       class="group block oz-card relative overflow-hidden p-5 hover:bg-oz-surface-2 transition-all duration-250 ease-oz ring-1 ring-oz-gold-400/20 hover:ring-oz-gold-400/50 hover:-translate-y-0.5">
        <div class="absolute -top-12 -right-12 w-32 h-32 bg-oz-gold-400/5 rounded-full blur-2xl group-hover:bg-oz-gold-400/10 transition-colors duration-300"></div>
        <div class="flex items-center gap-4 relative">
            <span class="flex items-center justify-center w-14 h-14 rounded-xl bg-oz-bg border border-oz-gold-400/30 shadow-[0_4px_12px_rgba(245,194,75,0.1)] group-hover:border-oz-gold-400/50 transition-all duration-250">
                <svg class="w-7 h-7 text-oz-gold-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M3 8l4 3 5-7 5 7 4-3-2 11H5L3 8zm2.6 9h12.8" stroke="currentColor" stroke-width="0.5"/>
                </svg>
            </span>
            <div class="flex-1 leading-tight">
                <div class="font-display text-2xl tracking-wide text-oz-gold-400 group-hover:text-oz-amber-500 transition-colors duration-200">COMPRAR OZ</div>
                <div class="text-xs uppercase tracking-widest text-oz-ink-400 group-hover:text-oz-ink-300 transition-colors">Tienda de productos</div>
            </div>
            <i data-lucide="arrow-right" class="w-5 h-5 text-oz-ink-500 group-hover:text-oz-gold-400 group-hover:translate-x-1 transition-all duration-250"></i>
        </div>
    </a>

    {{-- ═════════ Tus opciones ═════════ --}}
    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2.5">
            <div class="flex items-center justify-center w-6 h-6 rounded-lg bg-oz-ink-300/10">
                <i data-lucide="settings-2" class="w-4 h-4 text-oz-ink-300"></i>
            </div>
            <span>Tus opciones</span>
        </div>
        <nav class="py-2">
            @foreach ($sidebarLinks as $link)
                <x-side-link :href="route($link['route'])" :active="$activeOption === $link['slug']">
                    {{ $link['label'] }}
                </x-side-link>
            @endforeach
            <div class="oz-divider my-2"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="oz-side-link w-full text-left text-oz-red-500/80 hover:text-oz-red-500 hover:bg-oz-red-500/5">
                    <span>Cerrar sesión</span>
                </button>
            </form>
        </nav>
    </section>

    {{-- ═════════ Jugadores conectados ═════════ --}}
    <section class="oz-card oz-card-glow text-center px-4 py-6">
        <div class="text-[10px] uppercase tracking-widest text-oz-ink-500 mb-2">Jugadores conectados</div>
        <div class="flex items-baseline justify-center gap-2">
            <span class="font-mono text-5xl font-semibold text-oz-ink-50 tabular-nums">{{ number_format($playersOnline) }}</span>
        </div>
        <div class="flex items-center justify-center gap-2 mt-3">
            <span class="oz-pulse-dot"></span>
            <span class="text-[11px] uppercase tracking-widest text-oz-green-500 font-medium">En vivo</span>
        </div>
    </section>

    {{-- ═════════ Estado de los servidores ═════════ --}}
    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2.5">
            <div class="flex items-center justify-center w-6 h-6 rounded-lg bg-oz-green-500/10">
                <i data-lucide="server" class="w-4 h-4 text-oz-green-500"></i>
            </div>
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
        <div class="oz-card-title flex items-center gap-2.5">
            <div class="flex items-center justify-center w-6 h-6 rounded-lg bg-oz-blue-400/10">
                <i data-lucide="bar-chart-3" class="w-4 h-4 text-oz-blue-400"></i>
            </div>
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
        <div class="oz-card-title flex items-center gap-2.5">
            <div class="flex items-center justify-center w-6 h-6 rounded-lg bg-oz-amber-500/10">
                <i data-lucide="trophy" class="w-4 h-4 text-oz-amber-500"></i>
            </div>
            <span>Torneos</span>
        </div>
        <div class="flex border-b border-oz-border/50 text-[11px] tracking-wider uppercase">
            @foreach ($tournaments as $t)
                <button type="button" @click="tab = '{{ $t->slug }}'"
                        :class="tab === '{{ $t->slug }}' ? 'text-oz-ink-50 border-oz-gold-400 bg-white/[0.03]' : 'text-oz-ink-500 border-transparent hover:text-oz-ink-300 hover:bg-white/[0.02]'"
                        class="flex-1 py-2.5 border-b-2 transition-all duration-200">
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
        <div class="oz-card-title flex items-center gap-2.5">
            <div class="flex items-center justify-center w-6 h-6 rounded-lg bg-oz-ink-300/10">
                <i data-lucide="users" class="w-4 h-4 text-oz-ink-300"></i>
            </div>
            <span>Top jugadores</span>
        </div>
        <ol>
            @foreach ($topPlayers as $i => $player)
                <li class="flex items-center gap-3 px-4 py-3 text-xs border-b border-oz-border/50 last:border-b-0 hover:bg-white/[0.02] transition-colors">
                    <span @class([
                        'flex items-center justify-center w-6 h-6 rounded-full font-mono font-semibold text-[10px]',
                        'bg-oz-gold-400 text-oz-bg' => $i === 0,
                        'bg-oz-ink-300/20 text-oz-ink-300' => $i > 0,
                    ])>{{ $i + 1 }}</span>
                    <span class="flex-1 truncate text-oz-ink-50">{{ $player->display_name }}</span>
                    <span class="oz-badge-oz text-[10px]">OZ</span>
                    <span class="font-mono text-oz-ink-300 tabular-nums shrink-0">{{ number_format($player->oz_coins) }}</span>
                </li>
            @endforeach
        </ol>
    </section>
    @endif

    {{-- ═════════ Top bandas ═════════ --}}
    @if ($gangs->isNotEmpty())
    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2.5">
            <div class="flex items-center justify-center w-6 h-6 rounded-lg bg-oz-red-500/10">
                <i data-lucide="swords" class="w-4 h-4 text-oz-red-500"></i>
            </div>
            <span>Top bandas</span>
        </div>
        <ol>
            @foreach ($gangs as $i => $gang)
                <li class="flex items-center gap-3 px-4 py-3 text-xs border-b border-oz-border/50 last:border-b-0 hover:bg-white/[0.02] transition-colors">
                    <span @class([
                        'flex items-center justify-center w-6 h-6 rounded-full font-mono font-semibold text-[10px]',
                        'bg-oz-gold-400 text-oz-bg' => $i === 0,
                        'bg-oz-ink-300/20 text-oz-ink-300' => $i > 0,
                    ])>{{ $i + 1 }}</span>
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
    <section class="oz-card p-5 flex items-start gap-4">
        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-oz-blue-400/10 shrink-0">
            <i data-lucide="info" class="w-5 h-5 text-oz-blue-400"></i>
        </div>
        <div class="text-sm text-oz-ink-300 leading-relaxed">
            <span class="text-oz-ink-50 font-medium">Servidor S5 próximamente.</span>
            <span class="block mt-1 text-xs">Mientras tanto, juega en S1 para conseguir puntos para el ranking del Maratón anual.</span>
        </div>
    </section>
</aside>
