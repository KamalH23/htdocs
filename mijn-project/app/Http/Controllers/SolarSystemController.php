<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SolarSystem;

class SolarSystemController extends Controller
{
    
    public function index()
    {
        
        $systems = SolarSystem::withCount('planets')->get();

        return view('solarsystems.index', compact('systems'));
    }

    
    public function show($id)
    {
        
        $system = SolarSystem::with('planets')->findOrFail($id);
        return view('solarsystems.show', compact('system'));
    }
}
