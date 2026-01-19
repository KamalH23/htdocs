<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolarSystem extends Model
{
    protected $fillable = ['name'];

    // Relatie: een zonnestelsel heeft veel planeten
    public function planets()
    {
        return $this->hasMany(Planet::class);
    }
}
