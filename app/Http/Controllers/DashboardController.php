<?php

namespace App\Http\Controllers;

use App\Models\Fixture;
use App\Services\FplPickerService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // TODO: substituir pelo teu plantel guardado na DB
        $squad = [5, 6, 38, 64, 236, 253, 266, 270, 370, 373, 449, 488, 499, 600, 681];

        $now = now();
        $gw = Fixture::where('kickoff_time', '>=', $now)->min('event') ?? Fixture::min('event');

        $suggestions = app(FplPickerService::class)->pickXI($squad, $gw);

        // dd(collect($suggestions['xi'])->first()['player']->name);
        // “achatar” objetos para o frontend
        $xi = collect($suggestions['xi'])->map(fn($r) => [
            'name'    => $r->name,
            'position' => $r->position instanceof \App\Enums\PlayerPosition
                ? 
                $r->position->name
                :
                (string)$r->position,
            'price'   => $r->price,
            'xp'      => $r['xp'],
            'fixture' => $r['fixture'] ?? null,
        ])->values();

        $captain = $suggestions['captain'] ? [
            'name' => $suggestions['captain']->name,
            'xp'   => $suggestions['captain']['xp'],
            'fixture' => $suggestions['captain']['fixture'] ?? null,
        ] : null;

        $vice = $suggestions['vice'] ? [
            'name' => $suggestions['vice']->name,
            'xp'   => $suggestions['vice']['xp'],
            'fixture' => $suggestions['vice']['fixture'] ?? null,
        ] : null;

        return Inertia::render('Dashboard/Index', [
            'gw'        => $gw,
            'xi'        => $xi,
            'captain'   => $captain,
            'vice'      => $vice,
        ]);
    }
}
