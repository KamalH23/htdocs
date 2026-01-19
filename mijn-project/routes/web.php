<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlanetController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SolarSystemController;



Route::get('/planets', [PlanetController::class, 'index'])->name('planets.index');
Route::get('/planets/{id}', [PlanetController::class, 'show'])->whereNumber('id')->name('planets.show');


Route::get('/solarsystems', [SolarSystemController::class, 'index'])->name('solarsystems.index');
Route::get('/solarsystems/{id}', [SolarSystemController::class, 'show'])->whereNumber('id')->name('solarsystems.show');
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
