@props([
    'href' => '#',
    'icon' => 'zap',
    'label' => '',
])

<a href="{{ $href }}" class="oz-quick-action group" title="{{ $label }}">
    <span class="oz-qa-icon">
        <i data-lucide="{{ $icon }}" class="w-7 h-7"></i>
    </span>
    <span class="oz-qa-label">{{ $label }}</span>
</a>
