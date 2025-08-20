<?php

namespace App\Enums;

enum PlayerPosition: string
{
    case GK = 'GK';
    case DEF = 'DEF';
    case MID = 'MID';
    case FWD = 'FWD';

    public function label(): string
    {
        return match ($this) {
            self::GK => 'Goalkeeper',
            self::DEF => 'Defender',
            self::MID => 'Midfielder',
            self::FWD => 'Forward',
        };
    }
}
