
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestion des patients
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <!-- Retour au tableau de bord -->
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

                <!-- Ajouter un patient -->
                <div class="mb-6">
                    <a href="{{ route('patients.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        Ajouter un patient
                    </a>
                </div>

                <!-- Recherche -->
                <form action="{{ route('patients.index') }}" method="GET"
                      class="mb-6 flex gap-2">

                    <input
                        type="text"
                        name="recherche"
                        value="{{ $recherche ?? '' }}"
                        placeholder="Rechercher par nom, prénom ou téléphone..."
                        class="border-gray-300 rounded w-full"
                    >

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Rechercher
                    </button>

                    <a href="{{ route('patients.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded">
                        Réinitialiser
                    </a>
                </form>

                <!-- Liste des patients -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2">Nom</th>
                                <th class="border p-2">Prénom</th>
                                <th class="border p-2">Téléphone</th>
                                <th class="border p-2">Email</th>
                                <th class="border p-2">Date de naissance</th>
                                <th class="border p-2">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($patients as $patient)
                                <tr>
                                    <td class="border p-2">
                                        {{ $patient->nom }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $patient->prenom }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $patient->telephone }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $patient->email ?? '-' }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $patient->date_naissance }}
                                    </td>

                                    <td class="border p-2">
                                        <a href="{{ route('patients.show', $patient) }}"
                                           class="text-blue-600">
                                            Voir
                                        </a>

                                        <a href="{{ route('patients.edit', $patient) }}"
                                           class="text-green-600 ml-2">
                                            Modifier
                                        </a>

                                        <form action="{{ route('patients.destroy', $patient) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Voulez-vous supprimer ce patient ?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 ml-2">
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="border p-4 text-center">
                                        Aucun patient trouvé.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $patients->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
