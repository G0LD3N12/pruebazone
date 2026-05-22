<?php

namespace App\Http\Controllers;

use App\Models\Gang;
use App\Models\GlobalStat;
use App\Models\Server;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Pantalla principal "Tu cuenta": carga el usuario con sus relaciones,
     * más los datos de la barra lateral (servers, torneos, top bandas, stats).
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user()->loadMissing([
            'inventory',
            'jobSkills.job',
            'job1',
            'job2',
            'accessLogs',
        ]);

        // Asegurarse de que existan ambas estructuras incluso para usuarios viejos
        if (!$user->inventory) {
            $user->inventory()->create([]);
            $user->load('inventory');
        }

        $servers = Server::with('latestStat')->orderBy('sort')->get();
        $playersOnline = $servers->sum(fn ($s) => $s->latestStat?->players_online ?? 0);

        $tournaments = Tournament::with('scores')->orderBy('sort')->get();
        $globalStats = GlobalStat::orderBy('sort')->get();
        $gangs = Gang::orderByDesc('points')->limit(5)->get();
        $topPlayers = User::orderByDesc('oz_coins')->orderByDesc('level')->limit(5)->get();

        return view('cuenta.index', compact(
            'user', 'servers', 'playersOnline', 'tournaments',
            'globalStats', 'gangs', 'topPlayers',
        ));
    }

    /**
     * Endpoint del modal Alpine "cambiar correo": pide password actual + email nuevo.
     */
    public function updateEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'email' => [
                'required', 'string', 'lowercase', 'email', 'max:120',
                'unique:users,email,'.$request->user()->id,
            ],
        ], [
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'email.unique' => 'Ese email ya está registrado en otra cuenta.',
        ]);

        $request->user()->forceFill(['email' => $validated['email']])->save();

        return redirect()
            ->route('cuenta')
            ->with('status', 'email-updated');
    }
}
