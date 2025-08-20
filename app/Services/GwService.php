<?php
namespace App\Services;

// Num pequeno helper (p.ex. App\Services\GwService.php)
use App\Repositories\FplApiRepository;

class GwService
{
    public function currentAndNext(): array
    {
        $boot = app(FplApiRepository::class)->bootstrap();
        $events = collect($boot['events']);

        $current = optional($events->firstWhere('is_current', true))['id']
            ?? $events->firstWhere(fn($e) => now()->between(
                \Carbon\Carbon::parse($e['deadline_time'])->subHours(2), // margem opcional
                \Carbon\Carbon::parse($e['deadline_time'])->addWeek()
            ))['id']
            ?? null;

        $next = optional($events->firstWhere('is_next', true))['id']
            ?? ($current ? $current + 1 : null);

        return ['current' => $current, 'next' => $next];
    }
}
