<?php

namespace Database\Seeders;

use App\Models\Job;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            ['name' => 'Camionero',     'slug' => 'camionero'],
            ['name' => 'Mecánico',      'slug' => 'mecanico'],
            ['name' => 'Basurero',      'slug' => 'basurero'],
            ['name' => 'Minero',        'slug' => 'minero'],
            ['name' => 'Médico',        'slug' => 'medico'],
            ['name' => 'Armero',        'slug' => 'armero'],
            ['name' => 'Ladrón',        'slug' => 'ladron'],
            ['name' => 'Transportista', 'slug' => 'transportista'],
            ['name' => 'Pescador',      'slug' => 'pescador'],
            ['name' => 'Distribuidor',  'slug' => 'distribuidor'],
        ];

        foreach ($jobs as $i => $row) {
            Job::updateOrCreate(
                ['slug' => $row['slug']],
                ['name' => $row['name'], 'sort' => $i + 1],
            );
        }
    }
}
