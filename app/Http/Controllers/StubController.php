<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Renderiza la vista "Próximamente" para cualquier sub-página todavía no
 * implementada. Mantiene el layout completo (topbar, header, sub-tabs, sidebar)
 * para que la navegación se sienta consistente.
 */
class StubController extends Controller
{
    /** @var array<string, array{title:string, icon:string, group:string}> */
    public const PAGES = [
        'foro'                => ['title' => 'Foro de la comunidad',     'icon' => 'message-square',     'group' => 'principal'],
        'principal'           => ['title' => 'Pantalla principal',       'icon' => 'home',               'group' => 'principal'],
        'vehiculos'           => ['title' => 'Mis vehículos',            'icon' => 'car-front',          'group' => 'cuenta'],
        'propiedades'         => ['title' => 'Mis propiedades',          'icon' => 'building-2',         'group' => 'cuenta'],
        'gasolineras'         => ['title' => 'Mis gasolineras',          'icon' => 'fuel',               'group' => 'cuenta'],
        'estacionamientos'    => ['title' => 'Mis estacionamientos',     'icon' => 'parking-square',     'group' => 'cuenta'],
        'prendas'             => ['title' => 'Mis prendas',              'icon' => 'shirt',              'group' => 'cuenta'],
        'banco'               => ['title' => 'Cuenta bancaria',          'icon' => 'landmark',           'group' => 'cuenta'],
        'firmas'              => ['title' => 'Mis firmas',               'icon' => 'pen-line',           'group' => 'cuenta'],
        'ventas'              => ['title' => 'Historial de ventas',      'icon' => 'receipt',            'group' => 'cuenta'],
        'log-acceso'          => ['title' => 'Log de acceso',            'icon' => 'list-checks',        'group' => 'cuenta'],
        'cambio-casas'        => ['title' => 'Cambio de casas',          'icon' => 'house',              'group' => 'cuenta'],
        'cambio-autos'        => ['title' => 'Cambio de autos',          'icon' => 'car-front',          'group' => 'cuenta'],
        'cambio-items'        => ['title' => 'Cambio de items',          'icon' => 'package',            'group' => 'cuenta'],
        'cambiar-nombre'      => ['title' => 'Cambiar nombre',           'icon' => 'user-pen',           'group' => 'opciones'],
        'comprar-vehiculos'   => ['title' => 'Comprar vehículos',        'icon' => 'car-front',          'group' => 'opciones'],
        'comprar-ropa'        => ['title' => 'Comprar ropa',             'icon' => 'shirt',              'group' => 'opciones'],
        'comprar-prendas'     => ['title' => 'Comprar prendas',          'icon' => 'shopping-bag',       'group' => 'opciones'],
        'comprar-vip'         => ['title' => 'Comprar membresía VIP',    'icon' => 'crown',              'group' => 'opciones'],
        'comprar-oz'          => ['title' => 'Comprar OZ (productos)',   'icon' => 'coins',              'group' => 'opciones'],
        'cnum'                => ['title' => 'Cambiar número de teléfono', 'icon' => 'smartphone',       'group' => 'opciones'],
        'cs'                  => ['title' => 'Cambiar de sexo',          'icon' => 'user-cog',           'group' => 'opciones'],
        'crear-banda'         => ['title' => 'Crear banda',              'icon' => 'users',              'group' => 'opciones'],
        'top-bandas'          => ['title' => 'Top bandas',               'icon' => 'trophy',             'group' => 'opciones'],
        'sorteos'             => ['title' => 'Sorteos semanales',        'icon' => 'gift',               'group' => 'opciones'],
        'invitar-amigo'       => ['title' => 'Invitar a un amigo',       'icon' => 'user-plus',          'group' => 'opciones'],
    ];

    public function show(string $slug): View
    {
        $page = self::PAGES[$slug] ?? null;
        abort_unless($page, 404);

        return view('stubs.proximamente', [
            'pageTitle' => $page['title'],
            'pageIcon' => $page['icon'],
            'pageGroup' => $page['group'],
            'pageSlug' => $slug,
        ]);
    }
}
