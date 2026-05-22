<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\StubController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => redirect()->route(auth()->check() ? 'cuenta' : 'login'));

/*
|--------------------------------------------------------------------------
| Rutas autenticadas (panel completo)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Cuenta principal y endpoints
    Route::get('/cuenta', [AccountController::class, 'index'])->name('cuenta');
    Route::patch('/email', [AccountController::class, 'updateEmail'])->name('email.update');

    // Stubs "Próximamente" — un único controller resuelve todos los slugs registrados
    foreach (array_keys(StubController::PAGES) as $slug) {
        Route::get('/'.$slug, fn () => app(StubController::class)->show($slug))
            ->name('stub.'.$slug);
    }
});

/*
|--------------------------------------------------------------------------
| Auth (Breeze customizado)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

