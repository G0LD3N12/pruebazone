{{--
    Fondo decorativo: silueta GTA SA estilizada (sedan + figura humana + skyline) en SVG inline.
    Posicionado fixed con opacity 6% para no afectar legibilidad ni performance.
    Sin assets externos: paths genéricos creados a mano.
--}}
<div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
    {{-- Sedan a la izquierda --}}
    <svg class="absolute -left-12 bottom-0 w-[420px] text-oz-ink-300 opacity-[0.06]"
         viewBox="0 0 600 260" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
        <path d="M40 200 L70 130 Q90 100 130 95 L240 90 Q280 85 310 105 L380 145 L530 165 Q560 170 565 195 L568 215 L40 215 Z"/>
        <circle cx="155" cy="215" r="36" fill="#0B0F14"/>
        <circle cx="155" cy="215" r="22"/>
        <circle cx="445" cy="215" r="36" fill="#0B0F14"/>
        <circle cx="445" cy="215" r="22"/>
        <path d="M180 130 L290 110 L360 140 L180 140 Z" opacity="0.5"/>
        <rect x="295" y="130" width="60" height="3" opacity="0.4"/>
    </svg>

    {{-- Figura humana a la derecha (silueta abstracta) --}}
    <svg class="absolute -right-8 bottom-0 w-[260px] text-oz-ink-300 opacity-[0.06]"
         viewBox="0 0 200 480" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
        <circle cx="100" cy="60" r="38"/>
        <path d="M62 95 L138 95 Q160 100 165 130 L165 230 Q165 250 150 255 L130 260 L130 410 Q130 425 115 425 L100 425 Q95 350 95 290 L95 290 Q95 350 90 425 L75 425 Q60 425 60 410 L60 260 L40 255 Q25 250 25 230 L25 130 Q30 100 52 95 Z"/>
        <rect x="95" y="120" width="10" height="40" opacity="0.4"/>
    </svg>

    {{-- Skyline al fondo --}}
    <svg class="absolute inset-x-0 bottom-0 w-full text-oz-ink-300 opacity-[0.04]"
         viewBox="0 0 1600 220" preserveAspectRatio="none" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 220 L0 160 L80 160 L80 100 L140 100 L140 60 L200 60 L200 110 L280 110 L280 80 L360 80 L360 130 L440 130 L440 90 L520 90 L520 50 L580 50 L580 110 L660 110 L660 70 L740 70 L740 130 L820 130 L820 90 L900 90 L900 60 L980 60 L980 110 L1060 110 L1060 80 L1140 80 L1140 130 L1220 130 L1220 100 L1300 100 L1300 70 L1380 70 L1380 120 L1460 120 L1460 90 L1540 90 L1540 140 L1600 140 L1600 220 Z"/>
    </svg>

    {{-- Vignette sutil para pegar el contenido al fondo --}}
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-oz-bg/80"></div>
</div>
