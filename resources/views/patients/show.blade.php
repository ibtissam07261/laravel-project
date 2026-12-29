
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Détails du patient
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <p class="mb-4"><strong>Nom :</strong> {{ $patient->nom }}</p>
                <p class="mb-4"><strong>Prénom :</strong> {{ $patient->prenom }}</p>
                <p class="mb-4"><strong>Téléphone :</strong> {{ $patient->telephone }}</p>
                <p class="mb-4"><strong>Email :</strong> {{ $patient->email ?? '-' }}</p>
                <p class="mb-4"><strong>Date de naissance :</strong> {{ $patient->date_naissance }}</p>

                <a href="{{ route('patients.edit', $patient) }}"
                   class="bg-green-600 text-white px-4 py-2 rounded">
                    Modifier
                </a>

                <a href="{{ route('patients.index') }}"
                   class="ml-3 text-gray-600">
                    Retour
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
