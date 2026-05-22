@props([
    'href' => '#',
    'active' => false,
])

<a href="{{ $href }}"
   @class(['oz-side-link', 'is-active' => $active])>
    <span>{{ $slot }}</span>
</a>
