@props([
    'value' => 0,         // 0..max
    'max' => 100,
    'color' => null,      // null = auto (verde→ámbar→rojo según %); o clase Tailwind como "bg-oz-blue-400"
    'showText' => false,  // mostrar "X/Y" superpuesto
    'height' => 'h-1.5',  // altura de la barra
])

@php
    $pct = $max > 0 ? min(100, max(0, (int) round(($value / $max) * 100))) : 0;
    if ($color === null) {
        $color = match (true) {
            $pct >= 70 => 'bg-oz-green-500',
            $pct >= 35 => 'bg-oz-amber-500',
            default    => 'bg-oz-red-500',
        };
    }
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-2 w-full']) }}>
    <div class="flex-1 {{ $height }} bg-oz-surface-2 rounded-full overflow-hidden ring-1 ring-oz-border">
        <div class="{{ $height }} {{ $color }} rounded-full transition-all duration-300 ease-oz"
             style="width: {{ $pct }}%"></div>
    </div>
    @if ($showText)
        <span class="text-xs font-mono text-oz-ink-300 tabular-nums whitespace-nowrap">{{ $value }}/{{ $max }}</span>
    @endif
</div>
