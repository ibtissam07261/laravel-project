<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class EspaceMedecinController extends Controller
{
    // Tableau de bord du médecin connecté
    public function dashboard()
    {
        $medecin = Auth::user()->medecin;
        abort_if(!$medecin, 403, "Aucun profil médecin n'est associé à ce compte.");

        $aujourdhui = today()->toDateString();

        $stats = [
            'aujourdhui' => $medecin->rendezVous()
                ->whereDate('date', $aujourdhui)->where('statut', '!=', 'ANNULE')->count(),
            'en_attente' => $medecin->rendezVous()->where('statut', 'EN_ATTENTE')->count(),
            'confirmes'  => $medecin->rendezVous()->where('statut', 'CONFIRME')->count(),
            'termines'   => $medecin->rendezVous()->where('statut', 'TERMINE')->count(),
        ];

        $rdvDuJour = $medecin->rendezVous()->with('patient')
            ->whereDate('date', $aujourdhui)
            ->where('statut', '!=', 'ANNULE')
            ->orderBy('heure')
            ->get();

        $prochains = $medecin->rendezVous()->with('patient')
            ->whereDate('date', '>', $aujourdhui)
            ->whereIn('statut', ['EN_ATTENTE', 'CONFIRME'])
            ->orderBy('date')->orderBy('heure')
            ->limit(5)
            ->get();

        return view('medecin.dashboard', compact('medecin', 'stats', 'rdvDuJour', 'prochains'));
    }
}
