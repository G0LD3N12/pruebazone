<?php

namespace Database\Seeders;

use App\Models\AccessLog;
use App\Models\Inventory;
use App\Models\Job;
use App\Models\User;
use App\Models\UserJobSkill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        // Replica exacta de la captura de OmegaZone (Charles_Hyckets).
        $armero = Job::where('slug', 'armero')->firstOrFail();
        $mecanico = Job::where('slug', 'mecanico')->firstOrFail();

        $user = User::updateOrCreate(
            ['username' => 'Charles_Hyckets'],
            [
                'email' => 'cmbggforthewin@gmail.com',
                'password' => 'demo1234',
                'sex' => 'M',
                'level' => 5,
                'money' => 655_872,
                'oz_coins' => 25,
                'reputation_current' => 14,
                'reputation_max' => 24,
                'arrests' => 3,
                'phone' => '594177',
                'code' => '188354',
                'health' => 96,
                'armor' => 100,
                'skin_id' => 15, // SAMP skin "Truth" / hippy — la del demo Charles_Hyckets
                'hours_played' => 14,
                'job1_id' => $armero->id,
                'job2_id' => $mecanico->id,
                'last_login_at' => Carbon::parse('2026-05-16 07:55:30'),
                'last_ip' => '190.21.45.12',
            ],
        );

        // Inventario poblado para mostrar variedad en el bloque "Inventario"
        Inventory::updateOrCreate(
            ['user_id' => $user->id],
            [
                'drugs_crack' => 0,
                'meds' => 4,
                'marihuana' => 12,
                'phone_book' => true,
                'gun_parts' => 3,
                'repair_kits' => 2,
                'radio' => true,
                'totems' => 1,
                'oz_coins_inv' => 25,
                'gun_pistol' => 84,
                'gun_shotgun' => 0,
                'gun_smg' => 120,
                'gun_assault' => 0,
                'gun_rifle' => 0,
                'melee' => true,
                'grenades' => 2,
                'gifts' => 0,
                'camera' => true,
                'lockpick' => 1,
                'bandages' => 6,
                'water_bottles' => 3,
                'food_kits' => 2,
                'mask' => false,
            ],
        );

        // Habilidades en los 10 trabajos (con focos en Armero y Mecánico)
        $skills = [
            'camionero'     => ['level' => 2, 'skill_points' => 18],
            'mecanico'      => ['level' => 5, 'skill_points' => 42],
            'basurero'      => ['level' => 1, 'skill_points' => 8],
            'minero'        => ['level' => 3, 'skill_points' => 27],
            'medico'        => ['level' => 2, 'skill_points' => 15],
            'armero'        => ['level' => 6, 'skill_points' => 47],
            'ladron'        => ['level' => 4, 'skill_points' => 32],
            'transportista' => ['level' => 3, 'skill_points' => 24],
            'pescador'      => ['level' => 2, 'skill_points' => 11],
            'distribuidor'  => ['level' => 4, 'skill_points' => 35],
        ];

        foreach ($skills as $slug => $data) {
            $job = Job::where('slug', $slug)->first();
            if (!$job) continue;
            UserJobSkill::updateOrCreate(
                ['user_id' => $user->id, 'job_id' => $job->id],
                $data,
            );
        }

        // Algunos accesos recientes para alimentar el log
        $now = Carbon::now();
        $logs = [
            ['ip' => '190.21.45.12', 'minutes_ago' => 5],
            ['ip' => '190.21.45.12', 'minutes_ago' => 60 * 12],
            ['ip' => '186.158.10.4', 'minutes_ago' => 60 * 36],
            ['ip' => '190.21.45.12', 'minutes_ago' => 60 * 72],
        ];
        AccessLog::where('user_id', $user->id)->delete();
        foreach ($logs as $log) {
            AccessLog::create([
                'user_id' => $user->id,
                'ip' => $log['ip'],
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Panel OmegaZone',
                'logged_at' => $now->copy()->subMinutes($log['minutes_ago']),
            ]);
        }
    }
}
