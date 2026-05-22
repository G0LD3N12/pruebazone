<?php

namespace Database\Seeders;

use App\Models\GlobalStat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class GlobalStatSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [
            ['key' => 'total_players',     'label' => 'Jugadores totales',  'value' => '184,217', 'sort' => 1],
            ['key' => 'banned_players',    'label' => 'Cuentas baneadas',   'value' => '12,308',  'sort' => 2],
            ['key' => 'houses_sold',       'label' => 'Casas vendidas',     'value' => '4,612',   'sort' => 3],
            ['key' => 'gangs_count',       'label' => 'Bandas activas',     'value' => '87',      'sort' => 4],
            ['key' => 'territories_count', 'label' => 'Territorios',        'value' => '142',     'sort' => 5],
        ];

        foreach ($stats as $row) {
            GlobalStat::updateOrCreate(
                ['key' => $row['key']],
                [
                    'value' => $row['value'],
                    'label' => $row['label'],
                    'sort' => $row['sort'],
                    'updated_at' => Carbon::now(),
                ],
            );
        }
    }
}
