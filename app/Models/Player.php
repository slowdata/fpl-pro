<?php

namespace App\Models;

use App\Enums\PlayerPosition;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $casts = [
        'position' => PlayerPosition::class,
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    
}
