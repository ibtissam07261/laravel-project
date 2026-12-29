<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Détails du rendez-vous
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <div class="mb-4">
                    <strong>Patient :</strong>
                    {{ $rendezVous->patient->nom }}
                    {{ $rendezVous->patient->prenom }}
                </div>

                <div class="mb-4">
                    <strong>Médecin :</strong>
                    {{ $rendezVous->medecin->user->name ?? 'Non défini' }}
                </div>

                <div class="mb-4">
                    <strong>Date :</strong>
                    {{ $rendezVous->date }}
                </div>

                <div class="mb-4">
                    <strong>Heure :</strong>
                    {{ $rendezVous->heure }}
                </div>

                <div class="mb-4">
                    <strong>Motif :</strong>
                    {{ $rendezVous->motif }}
                </div>

                <div class="mb-6">
                    <strong>Statut :</strong>
                    {{ $rendezVous->statut }}
                </div>

                <a href="{{ route('rendezvous.edit', $rendezVous) }}"
                   class="bg-green-600 text-white px-4 py-2 rounded">
                    Modifier
                </a>

                <a href="{{ route('rendezvous.index') }}"
                   class="ml-3 text-gray-600">
                    Retour à la liste
                </a>

            </div>
        </div>
    </div>
</x-app-layout>