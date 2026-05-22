@props(['active' => 'cuenta'])

@php
    $tabs = [
        ['slug' => 'cuenta',           'label' => 'Tu cuenta',        'route' => 'cuenta'],
        ['slug' => 'vehiculos',        'label' => 'Vehículos',        'route' => 'stub.vehiculos'],
        ['slug' => 'propiedades',      'label' => 'Propiedades',      'route' => 'stub.propiedades'],
        ['slug' => 'gasolineras',      'label' => 'Gasolineras',      'route' => 'stub.gasolineras'],
        ['slug' => 'estacionamientos', 'label' => 'Estacionamientos', 'route' => 'stub.estacionamientos'],
        ['slug' => 'prendas',          'label' => 'Prendas',          'route' => 'stub.prendas'],
        ['slug' => 'banco',            'label' => 'Banco',            'route' => 'stub.banco'],
        ['slug' => 'firmas',           'label' => 'Firmas',           'route' => 'stub.firmas'],
        ['slug' => 'ventas',           'label' => 'Ventas',           'route' => 'stub.ventas'],
        ['slug' => 'log-acceso',       'label' => 'Log de acceso',    'route' => 'stub.log-acceso'],
        ['slug' => 'cambio-casas',     'label' => 'Cambio de casas',  'route' => 'stub.cambio-casas'],
        ['slug' => 'cambio-autos',     'label' => 'Cambio de autos',  'route' => 'stub.cambio-autos'],
        ['slug' => 'cambio-items',     'label' => 'Cambio de items',  'route' => 'stub.cambio-items'],
    ];
@endphp

<div class="oz-subtabs-bar">
    <ul class="flex flex-wrap items-center gap-1.5">
        @foreach ($tabs as $tab)
            <li>
                <a href="{{ route($tab['route']) }}"
                   @class(['oz-subtab', 'is-active' => $active === $tab['slug']])>
                    {{ $tab['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</div>
