<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use App\Models\Patient;
use App\Models\Medecin;
use Illuminate\Http\Request;

class RendezVousController extends Controller
{
    // Liste des rendez-vous
    
public function index(Request $request)
{
    $query = RendezVous::with(['patient', 'medecin.user']);

    // Filtrer par date si une date est sélectionnée
    if ($request->filled('date')) {
        $query->whereDate('date', $request->date);
    }

    $rendezVous = $query
        ->orderBy('date', 'asc')
        ->orderBy('heure', 'asc')
        ->paginate(10)
        ->withQueryString();

    return view('rendezvous.index', compact('rendezVous'));
}


    // Formulaire de création
    public function create()
    {
        $patients = Patient::all();
        $medecins = Medecin::with('user')->get();

        return view('rendezvous.create', compact('patients', 'medecins'));
    }

    // Enregistrer un rendez-vous
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'date' => 'required|date|after_or_equal:today',
            'heure' => 'required|date_format:H:i',
            'motif' => 'required|string|max:255',
        ]);

        $validated['statut'] = 'EN_ATTENTE';

        RendezVous::create($validated);

        return redirect()->route('rendezvous.index')
            ->with('success', 'Rendez-vous ajouté avec succès.');
    }

    // Détails d'un rendez-vous
    public function show(RendezVous $rendezVous)
    {
        $rendezVous->load(['patient', 'medecin.user']);

        return view('rendezvous.show', compact('rendezVous'));
    }

    // Formulaire de modification
    public function edit(RendezVous $rendezVous)
    {
        $patients = Patient::all();
        $medecins = Medecin::with('user')->get();

        return view('rendezvous.edit', compact(
            'rendezVous',
            'patients',
            'medecins'
        ));
    }

    // Modifier un rendez-vous
    public function update(Request $request, RendezVous $rendezVous)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'date' => 'required|date|after_or_equal:today',
            'heure' => 'required|date_format:H:i',
            'motif' => 'required|string|max:255',
            'statut' => 'required|in:EN_ATTENTE,CONFIRME,TERMINE,ANNULE',
        ]);

        $rendezVous->update($validated);

        return redirect()->route('rendezvous.index')
            ->with('success', 'Rendez-vous modifié avec succès.');
    }

    // Annuler un rendez-vous
    public function destroy(RendezVous $rendezVous)
    {
        $rendezVous->update([
            'statut' => 'ANNULE'
        ]);

        return redirect()->route('rendezvous.index')
            ->with('success', 'Rendez-vous annulé avec succès.');
    }
}