<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Planet extends Model
{
    protected $fillable = ['name', 'description', 'size_in_km', 'solar_system_id'];

    // Relatie: een planeet behoort tot één zonnestelsel
    public function solarSystem()
    {
        return $this->belongsTo(SolarSystem::class);
    }
}
