<?php

namespace Database\Seeders;

use App\Models\Tournament;
use App\Models\TournamentScore;
use Illuminate\Database\Seeder;

class TournamentSeeder extends Seeder
{
    public function run(): void
    {
        $tournaments = [
            ['slug' => 'lv',      'name' => 'Torneo de carreras Las Venturas', 'city' => 'LV',       'sort' => 1, 'scores' => [
                ['Diego_Hernandez', 4820],
                ['Lucas_Rivera',    4310],
                ['Marcos_Vidal',    3995],
                ['Pablo_Mendez',    3702],
                ['Tomas_Ferreyra',  3450],
            ]],
            ['slug' => 'ls',      'name' => 'Torneo de carreras Los Santos',   'city' => 'LS',       'sort' => 2, 'scores' => [
                ['Andres_Peralta',  5210],
                ['Joaquin_Ruiz',    4870],
                ['Bruno_Castillo',  4520],
                ['Mateo_Aguirre',   4012],
                ['Iñaki_Cruz',      3780],
            ]],
            ['slug' => 'sf',      'name' => 'Torneo de carreras San Fierro',   'city' => 'SF',       'sort' => 3, 'scores' => [
                ['Santiago_Lopez',  4915],
                ['Federico_Soria',  4422],
                ['Nicolas_Ortega',  4180],
                ['Cristian_Vega',   3890],
                ['Adrian_Molina',   3540],
            ]],
            ['slug' => 'maraton', 'name' => 'Maratón anual de OmegaZone',      'city' => 'Maratón',  'sort' => 4, 'scores' => [
                ['Charles_Hyckets', 9820],
                ['Diego_Hernandez', 9012],
                ['Andres_Peralta',  8740],
                ['Santiago_Lopez',  8210],
                ['Lucas_Rivera',    7890],
            ]],
        ];

        foreach ($tournaments as $row) {
            $tournament = Tournament::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'name' => $row['name'],
                    'city' => $row['city'],
                    'sort' => $row['sort'],
                ],
            );

            $tournament->scores()->delete();
            foreach ($row['scores'] as $i => [$name, $points]) {
                TournamentScore::create([
                    'tournament_id' => $tournament->id,
                    'position' => $i + 1,
                    'player_name' => $name,
                    'points' => $points,
                ]);
            }
        }
    }
}
