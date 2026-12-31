<?php

use App\Http\Controllers\EspaceMedecinController;
use App\Http\Controllers\MedecinController;
use Illuminate\Support\Facades\Route;

// Gestion des médecins (administrateur)
Route::middleware(['auth', 'role:ADMIN'])->group(function () {
    Route::resource('medecins', MedecinController::class)->except(['show']);
    Route::patch('medecins/{medecin}/toggle', [MedecinController::class, 'toggle'])->name('medecins.toggle');
});


// Espace médecin
Route::middleware(['auth', 'role:MEDECIN'])->prefix('medecin')->name('medecin.')->group(function () {
    Route::get('/', [EspaceMedecinController::class, 'dashboard'])->name('dashboard');
    Route::get('/rendez-vous', [EspaceMedecinController::class, 'rendezVous'])->name('rendezvous');
    Route::patch('/rendez-vous/{rendezVous}/confirmer', [EspaceMedecinController::class, 'confirmer'])->name('rendezvous.confirmer');
    Route::patch('/rendez-vous/{rendezVous}/terminer', [EspaceMedecinController::class, 'terminer'])->name('rendezvous.terminer');
        Route::get('/planning', [EspaceMedecinController::class, 'planning'])->name('planning');
});