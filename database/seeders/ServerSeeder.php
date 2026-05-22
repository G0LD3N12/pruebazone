<?php

namespace Database\Seeders;

use App\Models\Server;
use App\Models\ServerStat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ServerSeeder extends Seeder
{
    public function run(): void
    {
        $servers = [
            ['slug' => 's1', 'label' => 'S1',           'ip' => 's1.omegazone.net', 'port' => 7777, 'max_players' => 900, 'is_private' => false, 'sort' => 1, 'players_online' => 843],
            ['slug' => 's2', 'label' => 'S2',           'ip' => 's2.omegazone.net', 'port' => 7777, 'max_players' => 700, 'is_private' => false, 'sort' => 2, 'players_online' => 102],
            ['slug' => 's3', 'label' => 'S3 (Privado)', 'ip' => 's3.omegazone.net', 'port' => 7777, 'max_players' => 300, 'is_private' => true,  'sort' => 3, 'players_online' => 14],
            ['slug' => 's4', 'label' => 'S4',           'ip' => 's4.omegazone.net', 'port' => 7777, 'max_players' => 700, 'is_private' => false, 'sort' => 4, 'players_online' => 6],
        ];

        foreach ($servers as $row) {
            $server = Server::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'label' => $row['label'],
                    'ip' => $row['ip'],
                    'port' => $row['port'],
                    'max_players' => $row['max_players'],
                    'is_private' => $row['is_private'],
                    'sort' => $row['sort'],
                ],
            );

            ServerStat::updateOrCreate(
                ['server_id' => $server->id],
                [
                    'players_online' => $row['players_online'],
                    'is_online' => true,
                    'updated_at' => Carbon::now(),
                ],
            );
        }
    }
}
