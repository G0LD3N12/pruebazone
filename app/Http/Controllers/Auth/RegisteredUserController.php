<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Job;
use App\Models\User;
use App\Models\UserJobSkill;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Crear cuenta nueva al estilo SAMP RP: username (Charles_Hyckets), email, sex,
     * password. Inicializa inventario vacío y skills 1/0 en los 10 trabajos.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => [
                'required', 'string', 'min:3', 'max:24',
                // Letras, números y guion bajo. Estilo Charles_Hyckets recomendado.
                'regex:/^[A-Za-z][A-Za-z0-9_]{2,23}$/',
                'unique:'.User::class.',username',
            ],
            'email' => [
                'required', 'string', 'lowercase', 'email', 'max:120',
                'unique:'.User::class.',email',
            ],
            'sex' => ['required', 'in:M,F'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'username.regex' => 'El nombre debe iniciar con letra y solo puede contener letras, números y guion bajo (estilo Charles_Hyckets).',
            'username.unique' => 'Ese nombre ya está registrado.',
            'email.unique' => 'Ese email ya está registrado.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'username' => $validated['username'],
                'email' => $validated['email'],
                'sex' => $validated['sex'],
                'password' => $validated['password'], // hasheado por cast
                'level' => 1,
                'money' => 1600, // monto inicial estilo SAMP
                'oz_coins' => 0,
                'health' => 100,
                'armor' => 0,
                'reputation_max' => 7,
            ]);

            Inventory::create(['user_id' => $user->id]);

            // Inicializa skills nivel 1 / 0pts en los 10 trabajos
            Job::all()->each(function (Job $job) use ($user) {
                UserJobSkill::create([
                    'user_id' => $user->id,
                    'job_id' => $job->id,
                    'level' => 1,
                    'skill_points' => 0,
                ]);
            });

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('cuenta'));
    }
}
