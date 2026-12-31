<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mon planning</h2>
    </x-slot>

    @php($noms = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'])

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex items-center justify-between mb-4">
                <a href="{{ route('medecin.planning', ['semaine' => $precedente]) }}" class="px-3 py-2 bg-gray-200 rounded-md">&larr; Semaine précédente</a>
                <div class="text-center">
                    <p class="font-semibold">Du {{ $debut->format('d/m/Y') }} au {{ $fin->format('d/m/Y') }}</p>
                    <a href="{{ route('medecin.planning') }}" class="text-blue-600 text-sm">Cette semaine</a>
                </div>
                <a href="{{ route('medecin.planning', ['semaine' => $suivante]) }}" class="px-3 py-2 bg-gray-200 rounded-md">Semaine suivante &rarr;</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-7 gap-3">
                @foreach ($jours as $i => $jour)
                    @php($liste = $rdvParJour->get($jour->toDateString(), collect()))
                    <div class="bg-white shadow-sm sm:rounded-lg p-3 {{ $jour->isToday() ? 'ring-2 ring-blue-500' : '' }}">
                        <p class="font-semibold">{{ $noms[$i] }}</p>
                        <p class="text-sm text-gray-500 mb-2">{{ $jour->format('d/m') }}</p>

                        @forelse ($liste as $rdv)
                            <div class="mb-2 p-2 rounded text-sm
                                {{ $rdv->statut === 'CONFIRME' ? 'bg-green-100' : ($rdv->statut === 'TERMINE' ? 'bg-gray-100' : 'bg-yellow-100') }}">
                                <p class="font-semibold">{{ substr($rdv->heure, 0, 5) }}</p>
                                <p>{{ $rdv->patient->nom ?? '' }} {{ $rdv->patient->prenom ?? '' }}</p>
                                <p class="text-gray-600">{{ $rdv->motif }}</p>
                                <p class="text-xs">{{ $rdv->statut }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400">Libre</p>
                        @endforelse
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>