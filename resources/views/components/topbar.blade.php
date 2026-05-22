@props(['servers' => collect()])

@php
    // Si no se pasaron servers, hacer fallback a un fetch en el componente.
    $servers = $servers->isEmpty()
        ? \App\Models\Server::orderBy('sort')->get()
        : $servers;
@endphp

<div class="bg-oz-surface-2/80 border-b border-oz-border/50 backdrop-blur-sm">
    <div class="oz-container px-4">
        <div class="flex items-center justify-between h-10 text-xs">
            {{-- IPs estilo FenixZone: text-based con separadores | --}}
            <div class="flex items-center gap-2 min-w-0">
                <span class="oz-pulse-dot shrink-0" title="Servidores en línea"></span>

                {{-- Desktop: lista inline --}}
                <div class="hidden md:flex items-center gap-2 text-oz-ink-300 truncate">
                    @foreach ($servers as $i => $server)
                        @if (! $loop->first)
                            <span class="text-oz-ink-500 select-none">|</span>
                        @endif
                        <span class="whitespace-nowrap">
                            <span class="text-oz-ink-500">IP {{ $server->label }}:</span>
                            <a href="{{ $server->sampUrl() }}"
                               class="text-oz-ink-50 hover:text-oz-gold-400 transition-colors duration-150 font-medium ml-1">
                                {{ $server->ip }}
                            </a>
                        </span>
                    @endforeach
                </div>

                {{-- Mobile: dropdown Alpine --}}
                <div class="md:hidden relative" x-data="{ open: false }">
                    <button @click="open = !open"
                            class="flex items-center gap-1.5 text-oz-ink-50 font-medium">
                        <span>Servidores</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" ::class="open && 'rotate-180'"></i>
                    </button>
                    <div x-show="open" @click.outside="open = false" x-transition.opacity x-cloak
                         class="absolute top-full left-0 mt-2 w-64 bg-oz-surface border border-oz-border rounded-lg shadow-xl py-2 z-50">
                        @foreach ($servers as $server)
                            <a href="{{ $server->sampUrl() }}"
                               class="flex items-center justify-between px-3 py-2 text-xs hover:bg-oz-surface-2">
                                <span class="text-oz-ink-300">{{ $server->label }}</span>
                                <span class="text-oz-ink-50 font-mono">{{ $server->ip }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Sociales (Lucide 14px) --}}
            <div class="flex items-center gap-0.5 shrink-0 ml-3">
                <a href="#" target="_blank" rel="noopener" title="Discord oficial"
                   class="p-2 text-oz-ink-300 hover:text-oz-gold-400 hover:bg-white/[0.04] rounded-lg transition-all duration-150">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                </a>
                <a href="#" target="_blank" rel="noopener" title="Facebook"
                   class="p-2 text-oz-ink-300 hover:text-oz-gold-400 hover:bg-white/[0.04] rounded-lg transition-all duration-150">
                    <i data-lucide="facebook" class="w-4 h-4"></i>
                </a>
                <a href="#" target="_blank" rel="noopener" title="YouTube"
                   class="p-2 text-oz-ink-300 hover:text-oz-gold-400 hover:bg-white/[0.04] rounded-lg transition-all duration-150">
                    <i data-lucide="youtube" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </div>
</div>
