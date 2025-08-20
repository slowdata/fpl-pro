<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    public function players()
    {
        return $this->hasMany(Player::class);
    }

    public function homeFixtures()
    {
        return $this->hasMany(Fixture::class, 'team_h', 'fpl_id');
    }

    public function awayFixtures()
    {
        return $this->hasMany(Fixture::class, 'team_h', 'fpl_id');
    }
}
