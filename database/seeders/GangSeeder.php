<?php

namespace Database\Seeders;

use App\Models\Gang;
use Illuminate\Database\Seeder;

class GangSeeder extends Seeder
{
    public function run(): void
    {
        $gangs = [
            ['name' => 'Grove Street Families', 'tag' => 'GSF',  'points' => 84_510, 'territories_count' => 28, 'members_count' => 42],
            ['name' => 'Los Santos Vagos',      'tag' => 'LSV',  'points' => 78_920, 'territories_count' => 24, 'members_count' => 38],
            ['name' => 'Ballas',                'tag' => 'BLLS', 'points' => 71_340, 'territories_count' => 21, 'members_count' => 35],
            ['name' => 'San Fierro Rifa',       'tag' => 'SFR',  'points' => 64_180, 'territories_count' => 18, 'members_count' => 30],
            ['name' => 'La Cosa Nostra',        'tag' => 'LCN',  'points' => 58_640, 'territories_count' => 15, 'members_count' => 27],
        ];

        foreach ($gangs as $row) {
            Gang::updateOrCreate(['name' => $row['name']], $row);
        }
    }
}
