<?php

namespace App\Console\Commands;

use App\Models\Fixture;
use App\Models\Player;
use App\Services\FplPickerService;
use App\Services\GwService;
use Illuminate\Console\Command;

class FplTestPicker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fpl:test-picker';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa o picker XI com um squad fixo';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $squad = [5, 6, 38, 64, 236, 253, 266, 270, 370, 373, 449, 488, 499, 600, 681];

        $now = now();

        [$currentGw, $nextGw] = (function () {
            $gw = app(GwService::class)->currentAndNext();
            return [$gw['current'], $gw['next']];
        })();

        $gwToUse = $currentGw ?? $nextGw; // se estás a meio da GW, usa a current
        $suggestions = app(FplPickerService::class)->pickXI($squad, $gwToUse);

        $xi = $suggestions['xi']->map(fn($r) => [
            'name' => $r['player']->name,
            'pos'  => $r['player']->position,
            'xp'   => round($r['xp'], 2),
            'fixture' => $r['fixture'] ?? '-',
        ])->toArray();

        $captain = $suggestions['captain']
            ? [
                'name' => $suggestions['captain']['player']->name,
                'xp'   => round($suggestions['captain']['xp'], 2),
            ]
            : null;

        $vice = $suggestions['vice']
            ? [
                'name' => $suggestions['vice']['player']->name,
                'xp'   => round($suggestions['vice']['xp'], 2),
            ]
            : null;

        $output = [
            'gw'      => $nextGw,
            'xi'      => $xi,
            'captain' => $captain,
            'vice'    => $vice,
        ];

        $this->line(print_r($output, true));
    }
}
