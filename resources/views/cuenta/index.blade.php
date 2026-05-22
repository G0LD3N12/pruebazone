@php
    /** @var \App\Models\User $user */
    /** @var \Illuminate\Support\Collection $servers */
    /** @var int $playersOnline */

    $inv = $user->inventory;

    // Inventario en grid 2 columnas (24 ítems estilo OmegaZone)
    $inventoryLeft = [
        ['asset' => 'crack.png',            'label' => 'Crack',             'value' => $inv->drugs_crack . 'g.', 'has' => $inv->drugs_crack > 0],
        ['asset' => 'pildora.png',          'label' => 'Medicamentos',      'value' => $inv->meds, 'has' => $inv->meds > 0],
        ['asset' => 'marihuana.png',        'label' => 'Marihuana',         'value' => $inv->marihuana . 'g.', 'has' => $inv->marihuana > 0],
        ['asset' => 'guia.png',             'label' => 'Guía telefónica',   'value' => $inv->phone_book ? 'Sí' : 'No tiene', 'has' => $inv->phone_book],
        ['asset' => 'piezas.png',           'label' => 'Piezas de armas',   'value' => $inv->gun_parts, 'has' => $inv->gun_parts > 0],
        ['asset' => 'herramientas.png',     'label' => 'Repuestos',         'value' => $inv->repair_kits, 'has' => $inv->repair_kits > 0],
        ['asset' => 'radiocomunicador.png', 'label' => 'Radio comunicador', 'value' => $inv->radio ? 'Sí' : 'No tiene', 'has' => $inv->radio],
        ['asset' => 'totemx16.png',         'label' => 'Tótems',            'value' => $inv->totems, 'has' => $inv->totems > 0],
        ['asset' => 'dinero.png',           'label' => 'Monedas OZ',        'value' => number_format($inv->oz_coins_inv), 'has' => $inv->oz_coins_inv > 0],
        ['asset' => 'herramientas.png',     'label' => 'Ganzúas',           'value' => $inv->lockpick, 'has' => $inv->lockpick > 0],
        ['asset' => 'pildora.png',          'label' => 'Vendas',            'value' => $inv->bandages, 'has' => $inv->bandages > 0],
        ['asset' => 'regalos.png',          'label' => 'Botellas de agua',  'value' => $inv->water_bottles, 'has' => $inv->water_bottles > 0],
    ];

    $inventoryRight = [
        ['asset' => 'pistolas.png',       'label' => 'Pistola',     'value' => $inv->gun_pistol > 0 ? $inv->gun_pistol . ' balas' : 'No tiene', 'has' => $inv->gun_pistol > 0],
        ['asset' => 'escopeta.png',       'label' => 'Escopeta',    'value' => $inv->gun_shotgun > 0 ? $inv->gun_shotgun . ' balas' : 'No tiene', 'has' => $inv->gun_shotgun > 0],
        ['asset' => 'subfusil.png',       'label' => 'Subfusil',    'value' => $inv->gun_smg > 0 ? $inv->gun_smg . ' balas' : 'No tiene', 'has' => $inv->gun_smg > 0],
        ['asset' => 'asalto.png',         'label' => 'Asalto',      'value' => $inv->gun_assault > 0 ? $inv->gun_assault . ' balas' : 'No tiene', 'has' => $inv->gun_assault > 0],
        ['asset' => 'rifle.png',          'label' => 'Rifle',       'value' => $inv->gun_rifle > 0 ? $inv->gun_rifle . ' balas' : 'No tiene', 'has' => $inv->gun_rifle > 0],
        ['asset' => 'armas-blancas.png',  'label' => 'Arma blanca', 'value' => $inv->melee ? 'Sí' : 'No tiene', 'has' => $inv->melee],
        ['asset' => 'granada.png',        'label' => 'Granadas',    'value' => $inv->grenades, 'has' => $inv->grenades > 0],
        ['asset' => 'regalos.png',        'label' => 'Regalos',     'value' => $inv->gifts, 'has' => $inv->gifts > 0],
        ['asset' => 'camara.png',         'label' => 'Cámara',      'value' => $inv->camera ? 'Sí' : 'No tiene', 'has' => $inv->camera],
        ['asset' => 'armas-blancas.png',  'label' => 'Máscara',     'value' => $inv->mask ? 'Sí' : 'No tiene', 'has' => $inv->mask],
        ['asset' => 'regalos.png',        'label' => 'Kits de comida', 'value' => $inv->food_kits, 'has' => $inv->food_kits > 0],
        ['asset' => 'herramientas.png',   'label' => 'Items varios', 'value' => 'Ver inventario', 'has' => false],
    ];

    // Habilidades en 2 columnas (10 trabajos)
    $skills = $user->jobSkills->sortBy('job.sort');
    $skillsLeft = $skills->take(5);
    $skillsRight = $skills->skip(5);

    // Algunos trabajos no tienen PNG con el mismo slug exacto en el asset pack.
    $jobIconAssets = [
        'camionero' => 'camionero.png',
        'mecanico' => 'mecanico.png',
        'basurero' => 'basurero.png',
        'minero' => 'minero.png',
        'medico' => 'pildora.png',
        'armero' => 'armero.png',
        'ladron' => 'ladron.png',
        'transportista' => 'transportista.png',
        'pescador' => 'pescador.png',
        'distribuidor' => 'transportista.png',
    ];
    $jobIcon = fn (?string $slug) => $jobIconAssets[$slug] ?? 'herramientas.png';
@endphp

<x-app-layout
    pageTitle="Tu cuenta"
    activeTab="cuenta"
    activeSubtab="cuenta"
    activeOption="principal">

    {{-- ═════════ Card "Información de tu cuenta" ═════════ --}}
    <section class="oz-card oz-card-glow overflow-hidden">
        <div class="oz-card-title flex items-center gap-2.5">
            <div class="flex items-center justify-center w-6 h-6 rounded-lg bg-oz-gold-400/10">
                <img src="{{ asset('images/icons/panel/tarjeta.png') }}" alt="" class="w-4 h-4 object-contain" loading="lazy" draggable="false">
            </div>
            <span>Información de tu cuenta</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 md:divide-x divide-oz-border/50">
            {{-- Columna izquierda --}}
            <div>
                <x-info-row asset="tarjeta.png" label="Nombre completo">
                    <a href="#" class="text-oz-blue-400 hover:underline">{{ $user->display_name }}</a>
                </x-info-row>
                <x-info-row asset="dinero.png" label="Dinero" valueColor="text-oz-green-500">
                    ${{ number_format($user->money, 0, ',', '.') }}
                </x-info-row>
                <x-info-row asset="nivel2.png" label="Nivel">{{ $user->level }}</x-info-row>
                <x-info-row asset="nivel2.png" label="Reputación">
                    <span class="font-mono">{{ $user->reputation_current }}/{{ $user->reputation_max }}</span>
                </x-info-row>
                <x-info-row asset="arrestado.png" label="Arrestado">
                    @if ($user->arrests > 0)
                        <span>{{ $user->arrests }} {{ $user->arrests === 1 ? 'vez' : 'veces' }}</span>
                    @else
                        <span class="text-oz-ink-500 italic">Nunca</span>
                    @endif
                </x-info-row>
                <x-info-row :asset="$jobIcon($user->job1?->slug)" label="Trabajo 1">
                    @if ($user->job1)
                        <span class="text-oz-ink-50">{{ $user->job1->name }}</span>
                    @else
                        <span class="text-oz-ink-500 italic">Sin trabajo</span>
                    @endif
                </x-info-row>
                <x-info-row asset="tarjeta.png" label="#Cod">
                    <span class="font-mono">{{ $user->code ?: '—' }}</span>
                </x-info-row>
            </div>
            {{-- Columna derecha --}}
            <div>
                <x-info-row asset="tiempo.png" label="Horas de juego">
                    <span class="font-mono">{{ $user->hours_played }}</span>
                </x-info-row>
                <x-info-row asset="guia.png" label="Teléfono">
                    @if ($user->phone)
                        <span class="font-mono">{{ $user->phone }}</span>
                    @else
                        <span class="text-oz-ink-500 italic">No tiene</span>
                    @endif
                </x-info-row>
                {{-- Email con hover-reveal Alpine --}}
                <div class="oz-info-row" x-data="{ revealed: false }">
                    <div class="oz-info-label">
                        <img src="{{ asset('images/icons/panel/email.png') }}" alt="" class="w-4 h-4 object-contain opacity-90" loading="lazy" draggable="false">
                        <span>E-Mail</span>
                    </div>
                    <div class="oz-info-value flex items-center gap-2">
                        <span class="font-mono text-xs select-none cursor-default"
                              @mouseenter="revealed = true"
                              @mouseleave="revealed = false">
                            <span x-show="!revealed">{{ $user->masked_email }}</span>
                            <span x-show="revealed" x-cloak class="text-oz-ink-50">{{ $user->email }}</span>
                        </span>
                        <button type="button"
                                @click="$dispatch('open-email-modal')"
                                class="text-oz-ink-500 hover:text-oz-ink-50 transition-colors"
                                title="Cambiar email">
                            <img src="{{ asset('images/icons/panel/herramientas.png') }}" alt="" class="w-3.5 h-3.5 object-contain opacity-70 hover:opacity-100" loading="lazy" draggable="false">
                        </button>
                    </div>
                </div>
                <x-info-row :asset="$jobIcon($user->job2?->slug)" label="Trabajo 2">
                    @if ($user->job2)
                        <span class="text-oz-ink-50">{{ $user->job2->name }}</span>
                    @else
                        <span class="text-oz-ink-500 italic">Sin trabajo</span>
                    @endif
                </x-info-row>
                {{-- Salud con barra de progreso --}}
                <div class="oz-info-row">
                    <div class="oz-info-label">
                        <img src="{{ asset('images/icons/panel/corazon.png') }}" alt="" class="w-4 h-4 object-contain opacity-90" loading="lazy" draggable="false">
                        <span>Salud</span>
                    </div>
                    <div class="flex items-center gap-2 w-1/2">
                        <x-progress-bar :value="$user->health" :max="100" />
                        <span class="text-xs font-mono text-oz-ink-300 tabular-nums whitespace-nowrap">{{ $user->health }}/100</span>
                    </div>
                </div>
                {{-- Chaleco --}}
                <div class="oz-info-row">
                    <div class="oz-info-label">
                        <img src="{{ asset('images/icons/panel/blindaje.png') }}" alt="" class="w-4 h-4 object-contain opacity-90" loading="lazy" draggable="false">
                        <span>Chaleco antibalas</span>
                    </div>
                    <div class="flex items-center gap-2 w-1/2">
                        <x-progress-bar :value="$user->armor" :max="100" color="bg-oz-blue-400" />
                        <span class="text-xs font-mono text-oz-ink-300 tabular-nums whitespace-nowrap">{{ $user->armor }}/100</span>
                    </div>
                </div>
                <x-info-row asset="tiempo.png" label="Último acceso">
                    <span class="font-mono text-xs">
                        {{ $user->last_login_at?->format('d/m/Y H:i:s') ?? '—' }}
                    </span>
                </x-info-row>
            </div>
        </div>
    </section>

    {{-- ═════════ Card "Inventario" ═════════ --}}
    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2.5">
            <div class="flex items-center justify-center w-6 h-6 rounded-lg bg-oz-amber-500/10">
                <img src="{{ asset('images/icons/panel/herramientas.png') }}" alt="" class="w-4 h-4 object-contain" loading="lazy" draggable="false">
            </div>
            <span>Inventario</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 md:divide-x divide-oz-border/50">
            <div>
                @foreach ($inventoryLeft as $item)
                    <x-info-row :asset="$item['asset']" :label="$item['label']">
                        <span @class([
                            'font-mono text-xs',
                            'text-oz-ink-50' => $item['has'],
                            'text-oz-ink-500 italic' => ! $item['has'],
                        ])>{{ $item['value'] }}</span>
                    </x-info-row>
                @endforeach
            </div>
            <div>
                @foreach ($inventoryRight as $item)
                    <x-info-row :asset="$item['asset']" :label="$item['label']">
                        <span @class([
                            'font-mono text-xs',
                            'text-oz-ink-50' => $item['has'],
                            'text-oz-ink-500 italic' => ! $item['has'],
                        ])>{{ $item['value'] }}</span>
                    </x-info-row>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ═════════ Card "Habilidades en trabajos" ═════════ --}}
    <section class="oz-card overflow-hidden">
        <div class="oz-card-title flex items-center gap-2.5">
            <div class="flex items-center justify-center w-6 h-6 rounded-lg bg-oz-blue-400/10">
                <img src="{{ asset('images/icons/panel/herramientas.png') }}" alt="" class="w-4 h-4 object-contain" loading="lazy" draggable="false">
            </div>
            <span>Habilidades en trabajos</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 md:divide-x divide-oz-border/50">
            <div>
                <div class="grid grid-cols-[1fr_auto_minmax(0,140px)] gap-3 px-4 py-2.5 text-[11px] uppercase tracking-wider text-oz-ink-500 border-b border-oz-border/50 bg-oz-surface-2/30">
                    <span>Trabajo</span>
                    <span class="text-center">Nivel</span>
                    <span class="text-right">Habilidad</span>
                </div>
                @foreach ($skillsLeft as $s)
                    <div class="grid grid-cols-[1fr_auto_minmax(0,140px)] gap-3 px-4 h-11 items-center text-sm border-b border-oz-border/50 last:border-b-0 hover:bg-white/[0.02] transition-colors">
                        <span class="flex items-center gap-2.5 text-oz-ink-50 truncate">
                            <img src="{{ asset('images/icons/panel/'.$jobIcon($s->job->slug)) }}" alt="" class="w-4 h-4 object-contain shrink-0" loading="lazy" draggable="false">
                            <span class="truncate">{{ $s->job->name }}</span>
                        </span>
                        <span class="font-mono text-oz-ink-300 tabular-nums w-6 text-center">{{ $s->level }}</span>
                        <div class="flex items-center gap-2">
                            <x-progress-bar :value="$s->skill_points" :max="50" color="bg-oz-blue-400" />
                            <span class="text-[10px] font-mono text-oz-ink-500 tabular-nums whitespace-nowrap">{{ $s->skill_points }}/50</span>
                        </div>
                    </div>
                @endforeach
            </div>
            <div>
                <div class="grid grid-cols-[1fr_auto_minmax(0,140px)] gap-3 px-4 py-2.5 text-[11px] uppercase tracking-wider text-oz-ink-500 border-b border-oz-border/50 bg-oz-surface-2/30">
                    <span>Trabajo</span>
                    <span class="text-center">Nivel</span>
                    <span class="text-right">Habilidad</span>
                </div>
                @foreach ($skillsRight as $s)
                    <div class="grid grid-cols-[1fr_auto_minmax(0,140px)] gap-3 px-4 h-11 items-center text-sm border-b border-oz-border/50 last:border-b-0 hover:bg-white/[0.02] transition-colors">
                        <span class="flex items-center gap-2.5 text-oz-ink-50 truncate">
                            <img src="{{ asset('images/icons/panel/'.$jobIcon($s->job->slug)) }}" alt="" class="w-4 h-4 object-contain shrink-0" loading="lazy" draggable="false">
                            <span class="truncate">{{ $s->job->name }}</span>
                        </span>
                        <span class="font-mono text-oz-ink-300 tabular-nums w-6 text-center">{{ $s->level }}</span>
                        <div class="flex items-center gap-2">
                            <x-progress-bar :value="$s->skill_points" :max="50" color="bg-oz-blue-400" />
                            <span class="text-[10px] font-mono text-oz-ink-500 tabular-nums whitespace-nowrap">{{ $s->skill_points }}/50</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Flash de éxito al cambiar email --}}
    @if (session('status') === 'email-updated')
        <div class="oz-card p-4 flex items-center gap-4 border-oz-green-500/30 bg-oz-green-500/5"
             x-data="{ visible: true }" x-show="visible"
             x-init="setTimeout(() => visible = false, 5000)">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-oz-green-500/10">
                <i data-lucide="check-circle" class="w-5 h-5 text-oz-green-500"></i>
            </div>
            <span class="text-sm text-oz-ink-50 flex-1">Tu correo electrónico fue actualizado correctamente.</span>
            <button @click="visible = false" class="p-2 text-oz-ink-500 hover:text-oz-ink-50 hover:bg-white/5 rounded-lg transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif
</x-app-layout>
