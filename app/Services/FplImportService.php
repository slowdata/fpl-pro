<?php

namespace App\Services;

use App\Models\Player;
use App\Models\Team;
use App\Models\Fixture;
use App\Enums\PlayerPosition;
use Illuminate\Support\Facades\DB;

class FplImportService
{
    public function import(array $bootstrap, array $fixtures): void
    {
        DB::transaction(function () use ($bootstrap, $fixtures) {
            // Teams
            $teams = collect($bootstrap['teams'])->map(fn($t) => [
                'fpl_id'   => $t['id'],
                'name'     => $t['name'],
                'short'    => $t['short_name'],
                'str_home' => $t['strength_overall_home'],
                'str_away' => $t['strength_overall_away']
            ])->all();
            Team::upsert($teams, ['fpl_id'], ['name', 'short', 'str_home', 'str_away']);

            // Player
            $map = [
                1 => PlayerPosition::GK,
                2 => PlayerPosition::DEF,
                3 => PlayerPosition::MID,
                4 => PlayerPosition::FWD,
            ];

            $players = collect($bootstrap['elements'])->map(fn($p) => [
                'fpl_id'       => $p['id'],
                'name'         => $p['web_name'],
                'position' => $map[$p['element_type']]->value, // 1 GK, 2 DEF, 3 MID, 4 FWD
                'team_id'      => $p['team'],
                'price'        => $p['now_cost'] / 10,
                'total_points' => $p['total_points'],
                'form'         => (float)$p['form'],
                'status'       => $p['status'], // 'a' available
            ])->all();
            Player::upsert($players, ['fpl_id'], ['name', 'position', 'team_id', 'price', 'total_points', 'form', 'status']);

            // Fixtures (guarda só os futuros)
            $fix = collect($fixtures)->map(fn($f) => [
                'fpl_id'       => $f['id'],
                'event'        => $f['event'],           // pode ser null se ainda não calendarizado
                'team_h'       => $f['team_h'],
                'team_a'       => $f['team_a'],
                'kickoff_time' => $f['kickoff_time'],    // pode ser null em jogos por marcar
                'updated_at'   => now(),
                'created_at' => now(),
            ])->all();
            Fixture::upsert($fix, ['fpl_id'], ['event', 'team_h', 'team_a', 'kickoff_time', 'updated_at']);
        });
    }
}
