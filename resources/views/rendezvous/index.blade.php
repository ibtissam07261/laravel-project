
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestion des rendez-vous
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <!-- Bouton retour -->
                <div style="margin-bottom: 25px;">
                    <a href="{{ route('secretaire.dashboard') }}"
                       style="display: inline-block;
                              background-color: #4b5563;
                              color: white;
                              padding: 12px 20px;
                              border-radius: 8px;
                              text-decoration: none;
                              font-weight: bold;">
                        ← Retour au tableau de bord
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Ajouter un rendez-vous -->
                <div class="mb-6">
                    <a href="{{ route('rendezvous.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        Ajouter un rendez-vous
                    </a>
                </div>
<!-- Filtrer par date -->
<div class="mb-6">
    <form action="{{ route('rendezvous.index') }}" method="GET"
          class="flex flex-wrap items-end gap-3">

        <div>
            <label for="date" class="block text-sm font-medium text-gray-700 mb-1">
                Choisir une date
            </label>

            <input
                type="date"
                name="date"
                id="date"
                value="{{ request('date') }}"
                class="border-gray-300 rounded-lg shadow-sm"
            >
        </div>

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            Rechercher
        </button>

        <a href="{{ route('rendezvous.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded-lg">
            Réinitialiser
        </a>
    </form>
</div>
                <!-- Tableau des rendez-vous -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2">Patient</th>
                                <th class="border p-2">Médecin</th>
                                <th class="border p-2">Date</th>
                                <th class="border p-2">Heure</th>
                                <th class="border p-2">Motif</th>
                                <th class="border p-2">Statut</th>
                                <th class="border p-2">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($rendezVous as $rdv)
                                <tr>
                                    <td class="border p-2">
                                        {{ $rdv->patient->nom }}
                                        {{ $rdv->patient->prenom }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $rdv->medecin->user->name ?? 'Non défini' }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $rdv->date }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $rdv->heure }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $rdv->motif }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $rdv->statut }}
                                    </td>

                                    <td class="border p-2">
                                        <a href="{{ route('rendezvous.show', $rdv) }}"
                                           class="text-blue-600">
                                            Voir
                                        </a>

                                        <a href="{{ route('rendezvous.edit', $rdv) }}"
                                           class="text-green-600 ml-2">
                                            Modifier
                                        </a>

                                        @if ($rdv->statut !== 'ANNULE')
                                            <form action="{{ route('rendezvous.destroy', $rdv) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('Voulez-vous annuler ce rendez-vous ?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-600 ml-2">
                                                    Annuler
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="border p-4 text-center">
                                        Aucun rendez-vous enregistré.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $rendezVous->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
