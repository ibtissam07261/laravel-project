<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mes rendez-vous</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">

            @if (session('status'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            {{-- Filtre par statut --}}
            <div class="flex flex-wrap gap-3 mb-4">
                <a href="{{ route('medecin.rendezvous') }}" class="{{ !$statut ? 'font-bold underline' : '' }}">Tous</a>
                <a href="{{ route('medecin.rendezvous', ['statut' => 'EN_ATTENTE']) }}" class="{{ $statut === 'EN_ATTENTE' ? 'font-bold underline' : '' }}">En attente</a>
                <a href="{{ route('medecin.rendezvous', ['statut' => 'CONFIRME']) }}" class="{{ $statut === 'CONFIRME' ? 'font-bold underline' : '' }}">Confirmés</a>
                <a href="{{ route('medecin.rendezvous', ['statut' => 'TERMINE']) }}" class="{{ $statut === 'TERMINE' ? 'font-bold underline' : '' }}">Terminés</a>
                <a href="{{ route('medecin.rendezvous', ['statut' => 'ANNULE']) }}" class="{{ $statut === 'ANNULE' ? 'font-bold underline' : '' }}">Annulés</a>
            </div>

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Date</th>
                        <th>Heure</th>
                        <th>Patient</th>
                        <th>Motif</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($rendezVous as $rdv)
                    <tr class="border-b">
                        <td class="py-2">{{ \Carbon\Carbon::parse($rdv->date)->format('d/m/Y') }}</td>
                        <td>{{ substr($rdv->heure, 0, 5) }}</td>
                        <td>{{ $rdv->patient->nom ?? '' }} {{ $rdv->patient->prenom ?? '' }}</td>
                        <td>{{ $rdv->motif }}</td>
                        <td>{{ $rdv->statut }}</td>
                        <td class="flex gap-2 py-2">
                            @if ($rdv->statut === 'EN_ATTENTE')
                                <form method="POST" action="{{ route('medecin.rendezvous.confirmer', $rdv) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="text-green-700">Confirmer</button>
                                </form>
                            @elseif ($rdv->statut === 'CONFIRME')
                                <form method="POST" action="{{ route('medecin.rendezvous.terminer', $rdv) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="text-blue-700">Terminé</button>
                                </form>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-4 text-center text-gray-500">Aucun rendez-vous.</td></tr>
                @endforelse
                </tbody>
            </table>

            <div class="mt-4">{{ $rendezVous->links() }}</div>
        </div>
    </div>
</x-app-layout>