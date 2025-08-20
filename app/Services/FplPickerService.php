<?php

namespace App\Services;

use App\Models\Fixture;
use App\Models\Player;
use App\Models\Team;
use App\Enums\PlayerPosition;

class FplPickerService
{
    // Dificuldade simples: menor é melhor para o atacante, maior é melhor para o defensor
    public function fdrForTeam(int $teamId, int $opponentId, bool $isHome): float
    {
        $team     = Team::where('fpl_id', $teamId)->first();
        $opponent = Team::where('fpl_id', $opponentId)->first();

        if (!$team || !$opponent) return 3.0;

        $oppStrength = $isHome ? $opponent->str_away : $opponent->str_home;
        // normaliza para 1..5
        return max(1, min(5, 1 + ($oppStrength / 20)));
    }

    public function expectedPoints(Player $p, int $gw): float
    {
        $fixture = Fixture::where('event', $gw)
            ->where(fn($q) => $q->where('team_h', $p->team_id)->orWhere('team_a', $p->team_id))
            ->first();

        if (!$fixture) return 0.0;

        $isHome = $fixture->team_h == $p->team_id;
        $oppId  = $isHome ? $fixture->team_a : $fixture->team_h;
        $fdr    = $this->fdrForTeam($p->team_id, $oppId, $isHome);

        $pos = $this->posCode($p->position); // usa o helper para enum/string
        $minutesProb = $p->status === 'a' ? 0.9 : 0.6;
        $attackProxy = ($pos >= 3) ? (0.6 + (float)$p->form / 10) : (0.2 + (float)$p->form / 20);
        $csProxy     = ($pos <= 2) ? (1.2 / max(0.1, $fdr)) : (0.2 / max(0.1, $fdr));

        return round((2 + 3 * $attackProxy + 2 * $csProxy) * $minutesProb, 2);
    }

    public function pickXI(array $squadFplIds, int $gw): array
    {
        $players = Player::whereIn('fpl_id', $squadFplIds)->get();

        $scored = $players->map(function (Player $p) use ($gw) {
            $proj = $this->expectedPoints($p, $gw);
            $p->setAttribute('xp', (float)$proj);
            $p->setAttribute('fixture', $this->fixtureString($p, $gw));
            return $p;
        });

        // escolhe 3-4-3 (simples)
        $gk  = $scored->filter(fn($r) => $this->posCode($r->position) === 1)
            ->sortByDesc('xp')->take(1);
        $def = $scored->filter(fn($r) => $this->posCode($r->position) === 2)
            ->sortByDesc('xp')->take(3);
        $mid = $scored->filter(fn($r) => $this->posCode($r->position) === 3)
            ->sortByDesc('xp')->take(4);
        $fwd = $scored->filter(fn($r) => $this->posCode($r->position) === 4)
            ->sortByDesc('xp')->take(3);

        $xi = $gk->concat($def)->concat($mid)->concat($fwd)->values();

        $captain = $xi->sortByDesc('xp')->first();
        $vice    = $xi->sortByDesc('xp')->skip(1)->first();

        return compact('xi', 'captain', 'vice');
    }

    private function posCode($position): int
    {
        // Se usares cast para enum no modelo
        if ($position instanceof PlayerPosition) {
            $position = $position->value; // 'GK','DEF','MID','FWD'
        }

        // Se vier string
        if (is_string($position)) {
            return match ($position) {
                'GK' => 1,
                'DEF' => 2,
                'MID' => 3,
                'FWD' => 4,
                default => 0,
            };
        }

        // Se já for numérico (1..4)
        return (int) $position;
    }

    /**
     * Helper para mostrar adversário no formato "vs MUN (H)"
     */
    private function fixtureString(Player $p, int $gw): ?string
    {
        $fixture = Fixture::where('event', $gw)
            ->where(fn($q) => $q->where('team_h', $p->team_id)->orWhere('team_a', $p->team_id))
            ->first();

        if (!$fixture) return null;

        $isHome  = $fixture->team_h == $p->team_id;
        $oppId   = $isHome ? $fixture->team_a : $fixture->team_h;
        // usa colunas da tua tabela (ajusta se for 'short' vs 'short_name')
        $opp     = Team::where('fpl_id', $oppId)->value('short')
            ?? Team::where('fpl_id', $oppId)->value('name')
            ?? '—';
        $venue   = $isHome ? 'H' : 'A';

        return "vs {$opp} ({$venue})";
    }
}
