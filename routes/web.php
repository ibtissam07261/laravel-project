<?php
use App\Models\Patient;
use App\Models\RendezVous;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RendezVousController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Tableau de bord général
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'ADMIN') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'SECRETAIRE') {
        return redirect()->route('secretaire.dashboard');
    }

    if ($user->role === 'MEDECIN') {
        return redirect()->route('medecin.dashboard');
    }

    abort(403);
})->middleware(['auth', 'verified'])->name('dashboard');

// Espace administrateur
Route::middleware(['auth', 'role:ADMIN'])->group(function () {
    Route::get('/admin', function () {
        return 'Espace Administrateur';
    })->name('admin.dashboard');
});

// Espace secrétaire
// Espace secrétaire
Route::middleware(['auth', 'role:SECRETAIRE'])->group(function () {
    Route::get('/secretaire', function () {

        $totalPatients = Patient::count();

        $rendezVousAujourdHui = RendezVous::whereDate('date', today())->count();

        $rendezVousEnAttente = RendezVous::where('statut', 'EN_ATTENTE')->count();

        $rendezVousConfirmes = RendezVous::where('statut', 'CONFIRME')->count();

        return view('secretaire.dashboard', compact(
            'totalPatients',
            'rendezVousAujourdHui',
            'rendezVousEnAttente',
            'rendezVousConfirmes'
        ));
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
        ->parameters(['rendezvous' => 'rendezVous']);
});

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
