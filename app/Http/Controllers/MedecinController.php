<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MedecinController extends Controller
{
    // Liste des spécialités proposées
    public const SPECIALITES = [
        'Médecine générale', 'Cardiologie', 'Dermatologie', 'Pédiatrie',
        'Gynécologie', 'Ophtalmologie', 'ORL', 'Neurologie',
        'Orthopédie', 'Psychiatrie', 'Radiologie',
    ];

    // Affichage + recherche
    public function index(Request $request)
    {
        $q = $request->input('q');

        $medecins = Medecin::with('user')
            ->when($q, function ($query) use ($q) {
                $query->where('specialite', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%")
                          ->orWhere('email', 'like', "%{$q}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('medecins.index', compact('medecins', 'q'));
    }

    // Formulaire d'ajout
    public function create()
    {
        $specialites = self::SPECIALITES;
        return view('medecins.create', compact('specialites'));
    }

    // Enregistrement
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email',
            'password'   => 'required|string|min:8',
            'specialite' => ['required', Rule::in(self::SPECIALITES)],
            'telephone'  => 'required|string|max:20',
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => $data['password'], // hashé automatiquement par le modèle
                'role'     => User::ROLE_MEDECIN,
                'actif'    => true,
            ]);

            Medecin::create([
                'user_id'    => $user->id,
                'specialite' => $data['specialite'],
                'telephone'  => $data['telephone'],
            ]);
        });

        return redirect()->route('medecins.index')->with('status', 'Médecin ajouté avec succès.');
    }

    // Formulaire de modification
    public function edit(Medecin $medecin)
    {
        $specialites = self::SPECIALITES;
        return view('medecins.edit', compact('medecin', 'specialites'));
    }

    // Mise à jour
    public function update(Request $request, Medecin $medecin)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($medecin->user_id)],
            'password'   => 'nullable|string|min:8',
            'specialite' => ['required', Rule::in(self::SPECIALITES)],
            'telephone'  => 'required|string|max:20',
        ]);

        DB::transaction(function () use ($data, $medecin) {
            $userData = ['name' => $data['name'], 'email' => $data['email']];
            if (!empty($data['password'])) {
                $userData['password'] = $data['password'];
            }
            $medecin->user->update($userData);

            $medecin->update([
                'specialite' => $data['specialite'],
                'telephone'  => $data['telephone'],
            ]);
        });

        return redirect()->route('medecins.index')->with('status', 'Médecin modifié avec succès.');
    }

    // Activer / désactiver le compte
    public function toggle(Medecin $medecin)
    {
        $medecin->user->update(['actif' => !$medecin->user->actif]);

        return back()->with('status', 'Statut du médecin mis à jour.');
    }

    // Suppression
    public function destroy(Medecin $medecin)
    {
        if ($medecin->rendezVous()->exists()) {
            return back()->with('error', 'Ce médecin a des rendez-vous : désactivez-le au lieu de le supprimer.');
        }

        $medecin->user->delete(); // supprime aussi la ligne medecins (cascade)

        return redirect()->route('medecins.index')->with('status', 'Médecin supprimé.');
    }
}