<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\RendezVous;
use Illuminate\Http\Request;

class EspaceMedecinController extends Controller
{
    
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

            
    public function rendezVous(Request $request)
    {
        $medecin = Auth::user()->medecin;
        abort_if(!$medecin, 403, "Aucun profil médecin n'est associé à ce compte.");

        $statut = $request->input('statut');

        $rendezVous = $medecin->rendezVous()->with('patient')
            ->when($statut, fn ($q) => $q->where('statut', $statut))
            ->orderByDesc('date')
            ->orderBy('heure')
            ->paginate(10)
            ->withQueryString();

        return view('medecin.rendezvous', compact('rendezVous', 'statut'));
    }

    
    public function confirmer(RendezVous $rendezVous)
    {
        $this->verifierProprietaire($rendezVous);

        if ($rendezVous->statut !== 'EN_ATTENTE') {
            return back()->with('error', "Seul un rendez-vous en attente peut être confirmé.");
        }

        $rendezVous->update(['statut' => 'CONFIRME']);

        return back()->with('status', 'Rendez-vous confirmé.');
    }

    
    public function terminer(RendezVous $rendezVous)
    {
        $this->verifierProprietaire($rendezVous);

        if ($rendezVous->statut !== 'CONFIRME') {
            return back()->with('error', "Seul un rendez-vous confirmé peut être marqué comme terminé.");
        }

        $rendezVous->update(['statut' => 'TERMINE']);

        return back()->with('status', 'Rendez-vous marqué comme terminé.');
    }

    
    private function verifierProprietaire(RendezVous $rendezVous): void
    {
        $medecin = Auth::user()->medecin;
        abort_if(!$medecin || $rendezVous->medecin_id !== $medecin->id, 403);
    }
}
