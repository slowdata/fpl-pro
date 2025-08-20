<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fixture extends Model
{
    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'team_h', 'fpl_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'team_a', 'fpl_id');
    }
}
