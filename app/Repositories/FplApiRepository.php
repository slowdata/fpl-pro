<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class FplApiRepository
{
    protected string $base = 'https://fantasy.premierleague.com/api';

    public function bootstrap(): array
    {
        return Cache::remember('fpl:bootstrap', 900, function () {
            return Http::timeout(20)->retry(2, 300)
                ->get($this->base . '/bootstrap-static/')
                ->throw()->json();
        });
    }

    public function fixtures(): array
    {
        return Cache::remember('fpl:fixtures', 900, function () {
            return Http::timeout(20)->retry(2, 300)
                ->get($this->base . '/fixtures/')
                ->throw()->json();
        });
    }

    public function playerSummary(int $playerId): array
    {
        return Http::timeout(20)->retry(2, 300)
            ->get($this->base . "/element-summary/{$playerId}/")
            ->throw()->json();
    }
}