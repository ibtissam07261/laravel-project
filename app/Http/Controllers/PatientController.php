<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // Afficher la liste des patients avec recherche
    public function index(Request $request)
    {
        $recherche = $request->input('recherche');

        $patients = Patient::query()
            ->when($recherche, function ($query, $recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('nom', 'like', "%{$recherche}%")
                      ->orWhere('prenom', 'like', "%{$recherche}%")
                      ->orWhere('telephone', 'like', "%{$recherche}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', compact('patients', 'recherche'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('patients.create');
    }

    // Enregistrer un patient
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'date_naissance' => 'required|date',
        ]);

        Patient::create($validated);

        return redirect()->route('patients.index')
            ->with('success', 'Patient ajouté avec succès.');
    }

    // Afficher les détails d'un patient
    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    // Afficher le formulaire de modification
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    // Modifier un patient
    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'date_naissance' => 'required|date',
        ]);

        $patient->update($validated);

        return redirect()->route('patients.index')
            ->with('success', 'Patient modifié avec succès.');
    }

    // Supprimer un patient
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', 'Patient supprimé avec succès.');
    }
}
