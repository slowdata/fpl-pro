<?php

namespace App\Http\Controllers;

use App\Models\Fixture;
use App\Models\Player;
use App\Services\FplPickerService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SuggestController extends Controller
{
    public function index(FplPickerService $picker)
    {
        $squad = [5, 6, 38, 64, 236, 253, 266, 270, 370, 373, 449, 488, 499, 600, 681];
        $gw = \App\Models\Fixture::where('kickoff_time', '>=', now())->min('event')
            ?? \App\Models\Fixture::min('event');

        $suggestions = app(FplPickerService::class)->pickXI($squad, $gw);


        return Inertia::render('Suggest/Index', [
            'gw'         => $gw,
            'xi'         => $suggestions['xi']->map(fn(Player $p) => [
                'name'    => $p->name,
                'position' => $p->position->name,
                'price'   => $p->price,
                'xp'      => $p->xp,
                'fixture' => $p->fixture,
            ]),
            'captain'    => $suggestions['captain']?->name,
            'vice'       => $suggestions['vice']?->name,
        ]);
    }
}
