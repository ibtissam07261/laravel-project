<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Patient;
use App\Models\Medecin;
use App\Models\RendezVous;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RendezVousTest extends TestCase
{
    use RefreshDatabase;

    private function creerSecretaire(): User
    {
        return User::factory()->create([
            'role' => 'SECRETAIRE',
            'actif' => true,
        ]);
    }

    private function creerPatient(): Patient
    {
        return Patient::create([
            'nom' => 'Test',
            'prenom' => 'Patient',
            'telephone' => '0600000000',
            'email' => 'patient@test.com',
            'date_naissance' => '2000-01-01',
        ]);
    }

    private function creerMedecin(): Medecin
    {
        $user = User::factory()->create([
            'role' => 'MEDECIN',
            'actif' => true,
        ]);

        return Medecin::create([
            'user_id' => $user->id,
            'specialite' => 'Cardiologie',
            'telephone' => '0611111111',
        ]);
    }

    private function creerRendezVous(): RendezVous
    {
        $patient = $this->creerPatient();
        $medecin = $this->creerMedecin();

        return RendezVous::create([
            'patient_id' => $patient->id,
            'medecin_id' => $medecin->id,
            'date' => '2027-01-15',
            'heure' => '10:00',
            'motif' => 'Consultation générale',
            'statut' => 'EN_ATTENTE',
        ]);
    }

    public function test_un_utilisateur_non_connecte_ne_peut_pas_voir_les_rendez_vous(): void
    {
        $response = $this->get('/rendezvous');

        $response->assertRedirect('/login');
    }

    public function test_une_secretaire_peut_voir_la_liste_des_rendez_vous(): void
    {
        $user = $this->creerSecretaire();

        $response = $this->actingAs($user)->get('/rendezvous');

        $response->assertStatus(200);
    }

    public function test_une_secretaire_peut_creer_un_rendez_vous(): void
    {
        $user = $this->creerSecretaire();
        $patient = $this->creerPatient();
        $medecin = $this->creerMedecin();

        $response = $this->actingAs($user)->post('/rendezvous', [
            'patient_id' => $patient->id,
            'medecin_id' => $medecin->id,
            'date' => '2027-01-15',
            'heure' => '10:00',
            'motif' => 'Consultation générale',
        ]);

        $response->assertRedirect(route('rendezvous.index'));

        $this->assertDatabaseHas('rendez_vouses', [
            'patient_id' => $patient->id,
            'medecin_id' => $medecin->id,
            'motif' => 'Consultation générale',
            'statut' => 'EN_ATTENTE',
        ]);
    }

    public function test_une_secretaire_peut_modifier_un_rendez_vous(): void
    {
        $user = $this->creerSecretaire();
        $rdv = $this->creerRendezVous();

        $response = $this->actingAs($user)->put(
            route('rendezvous.update', $rdv),
            [
                'patient_id' => $rdv->patient_id,
                'medecin_id' => $rdv->medecin_id,
                'date' => '2027-01-20',
                'heure' => '11:00',
                'motif' => 'Consultation modifiée',
                'statut' => 'CONFIRME',
            ]
        );

        $response->assertRedirect(route('rendezvous.index'));

        $this->assertDatabaseHas('rendez_vouses', [
            'id' => $rdv->id,
            'motif' => 'Consultation modifiée',
            'statut' => 'CONFIRME',
        ]);
    }

    public function test_une_secretaire_peut_annuler_un_rendez_vous(): void
    {
        $user = $this->creerSecretaire();
        $rdv = $this->creerRendezVous();

        $response = $this->actingAs($user)->delete(
            route('rendezvous.destroy', $rdv)
        );

        $response->assertRedirect(route('rendezvous.index'));

        $this->assertDatabaseHas('rendez_vouses', [
            'id' => $rdv->id,
            'statut' => 'ANNULE',
        ]);
    }

    public function test_une_secretaire_ne_peut_pas_creer_un_rendez_vous_dans_le_passe(): void
    {
        $user = $this->creerSecretaire();
        $patient = $this->creerPatient();
        $medecin = $this->creerMedecin();

        $response = $this->actingAs($user)->post('/rendezvous', [
            'patient_id' => $patient->id,
            'medecin_id' => $medecin->id,
            'date' => now()->subDay()->toDateString(),
            'heure' => '10:00',
            'motif' => 'Consultation générale',
        ]);

        $response->assertSessionHasErrors('date');
    }

    public function test_un_medecin_ne_peut_pas_acceder_a_la_gestion_des_rendez_vous(): void
    {
        $user = User::factory()->create([
            'role' => 'MEDECIN',
            'actif' => true,
        ]);

        $response = $this->actingAs($user)->get('/rendezvous');

        $response->assertForbidden();
    }

    public function test_un_compte_secretaire_desactive_ne_peut_pas_acceder_aux_rendez_vous(): void
    {
        $user = User::factory()->create([
            'role' => 'SECRETAIRE',
            'actif' => false,
        ]);

        $response = $this->actingAs($user)->get('/rendezvous');

        $response->assertForbidden();
    }

    public function test_une_secretaire_ne_peut_pas_creer_un_rendez_vous_sans_champs_obligatoires(): void
    {
        $user = $this->creerSecretaire();

        $response = $this->actingAs($user)->post('/rendezvous', [
            'patient_id' => '',
            'medecin_id' => '',
            'date' => '',
            'heure' => '',
            'motif' => '',
        ]);

        $response->assertSessionHasErrors([
            'patient_id',
            'medecin_id',
            'date',
            'heure',
            'motif',
        ]);
    }
}