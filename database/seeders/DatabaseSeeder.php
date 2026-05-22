<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            JobSeeder::class,        // Trabajos primero (referenciado por DemoUser y UserJobSkill)
            ServerSeeder::class,     // Servers + ServerStats
            GlobalStatSeeder::class, // Estadísticas globales
            TournamentSeeder::class, // Torneos LV/LS/SF/Maratón + scores
            GangSeeder::class,       // Top bandas
            DemoUserSeeder::class,   // Charles_Hyckets demo (depende de jobs)
        ]);
    }
}
