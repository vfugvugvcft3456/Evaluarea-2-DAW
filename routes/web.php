<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

// Această linie creează automat rutele pentru index, create, store și destroy
Route::resource('projects', ProjectController::class);

// Opțional: Redirecționează pagina principală către proiecte
Route::get('/', function () {
    return redirect('/projects');
});