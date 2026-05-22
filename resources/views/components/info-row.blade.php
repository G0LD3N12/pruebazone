@props([
    'icon' => null,        // Lucide icon name (fallback, e.g. "wallet")
    'asset' => null,       // PNG filename inside public/images/icons/panel (e.g. "dinero.png")
    'label' => '',
    'valueColor' => null,  // Tailwind class extra para el valor (ej. text-oz-green-500)
])

<div {{ $attributes->merge(['class' => 'oz-info-row']) }}>
    <div class="oz-info-label">
        @if ($asset)
            <img src="{{ asset('images/icons/panel/'.$asset) }}"
                 alt=""
                 class="w-4 h-4 object-contain opacity-90"
                 loading="lazy"
                 draggable="false">
        @elseif ($icon)
            <i data-lucide="{{ $icon }}" class="w-4 h-4 text-oz-ink-500"></i>
        @endif
        <span>{{ $label }}</span>
    </div>
    <div @class(['oz-info-value', $valueColor])>
        {{ $slot }}
    </div>
</div>
