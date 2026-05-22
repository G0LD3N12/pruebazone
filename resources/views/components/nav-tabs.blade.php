@props(['active' => 'cuenta'])

<nav class="oz-main-tabs-wrap" aria-label="Navegación principal">
    <div class="oz-container">
        <ul class="oz-main-tabs">
            <li>
                <a href="{{ route('stub.principal') }}"
                   @class(['oz-tab', 'is-active' => $active === 'principal'])>
                    Principal
                </a>
            </li>
            <li>
                <a href="{{ route('stub.foro') }}"
                   @class(['oz-tab', 'is-active' => $active === 'foro'])>
                    Foro
                </a>
            </li>
            <li>
                <a href="{{ route('cuenta') }}"
                   @class(['oz-tab', 'is-active' => $active === 'cuenta'])>
                    Tu cuenta
                </a>
            </li>
        </ul>
    </div>
</nav>
