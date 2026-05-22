@props([
    'server',  // App\Models\Server con relación latestStat
])

@php
    $stat = $server->latestStat;
    $online = $stat?->is_online ?? false;
    $players = $stat?->players_online ?? 0;
    $max = $server->max_players;
    $pct = $max > 0 ? ($players / $max) * 100 : 0;
    $playersColor = match (true) {
        $pct >= 95 => 'text-oz-red-500',
        $pct >= 80 => 'text-oz-amber-500',
        default    => 'text-oz-ink-50',
    };
@endphp

<a href="{{ $server->sampUrl() }}"
   class="flex items-center gap-3 px-4 py-2.5 text-sm border-b border-oz-border last:border-b-0 transition-colors duration-150 ease-oz hover:bg-oz-surface-2 group">
    <span class="font-display tracking-wide text-oz-ink-50 w-12 shrink-0">{{ $server->label }}</span>
    <span class="flex-1 truncate text-xs text-oz-ink-300 font-mono group-hover:text-oz-ink-50">{{ $server->ip }}</span>
    <span class="flex items-center gap-1.5 shrink-0">
        @if ($online)
            <span class="oz-pulse-dot"></span>
        @else
            <span class="inline-block w-1.5 h-1.5 rounded-full bg-oz-red-500"></span>
        @endif
        <span class="font-mono text-xs tabular-nums {{ $playersColor }}">{{ $players }}</span>
        <span class="font-mono text-xs text-oz-ink-500">/ {{ $max }}</span>
    </span>
</a>
