<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RendezVousController;

Route::get('/', function () {
    return view('welcome');
});

// Tableau de bord
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Espace administrateur
Route::middleware(['auth', 'role:ADMIN'])->group(function () {
    Route::get('/admin', function () {
        return 'Espace Administrateur';
    })->name('admin.dashboard');
});

// Espace secrétaire
Route::middleware(['auth', 'role:SECRETAIRE'])->group(function () {
    Route::get('/secretaire', function () {
        return 'Espace Secrétaire';
    })->name('secretaire.dashboard');
});

// Espace médecin
Route::middleware(['auth', 'role:MEDECIN'])->group(function () {
    Route::get('/medecin', function () {
        return 'Espace Médecin';
    })->name('medecin.dashboard');
});

// Gestion des patients et des rendez-vous
Route::middleware(['auth', 'role:ADMIN|SECRETAIRE'])->group(function () {
    Route::resource('patients', PatientController::class);
    Route::resource('rendezvous', RendezVousController::class)
    ->parameters(['rendezvous' => 'rendezVous']);});

// Gestion du profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';