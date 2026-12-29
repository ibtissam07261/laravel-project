<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestion des médecins</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">

            @if (session('status'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="flex justify-between mb-4">
                <form method="GET" action="{{ route('medecins.index') }}" class="flex gap-2">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Nom, e-mail ou spécialité"
                           class="border-gray-300 rounded-md">
                    <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Rechercher</button>
                </form>
                <a href="{{ route('medecins.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md">
                    + Ajouter un médecin
                </a>
            </div>

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Nom</th>
                        <th>E-mail</th>
                        <th>Spécialité</th>
                        <th>Téléphone</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($medecins as $medecin)
                    <tr class="border-b">
                        <td class="py-2">{{ $medecin->user->name }}</td>
                        <td>{{ $medecin->user->email }}</td>
                        <td>{{ $medecin->specialite }}</td>
                        <td>{{ $medecin->telephone }}</td>
                        <td>
                            @if ($medecin->user->actif)
                                <span class="text-green-700">Actif</span>
                            @else
                                <span class="text-red-700">Inactif</span>
                            @endif
                        </td>
                        <td class="flex gap-2 py-2">
                            <a href="{{ route('medecins.edit', $medecin) }}" class="text-blue-600">Modifier</a>

                            <form method="POST" action="{{ route('medecins.toggle', $medecin) }}">
                                @csrf
                                @method('PATCH')
                                <button class="text-yellow-700">
                                    {{ $medecin->user->actif ? 'Désactiver' : 'Activer' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('medecins.destroy', $medecin) }}"
                                  onsubmit="return confirm('Supprimer ce médecin ?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-4 text-center text-gray-500">Aucun médecin trouvé.</td></tr>
                @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $medecins->links() }}</div>
        </div>
    </div>
</x-app-layout>