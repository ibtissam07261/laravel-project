    <x-app-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Espace médecin</h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                {{-- Informations du médecin connecté --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-2">Bonjour, {{ $medecin->user->name }}</h3>
                    <p class="text-gray-600">Spécialité : {{ $medecin->specialite }}</p>
                    <p class="text-gray-600">Téléphone : {{ $medecin->telephone }}</p>
                    <p class="text-gray-600">E-mail : {{ $medecin->user->email }}</p>
                    <a href="{{ route('medecin.rendezvous') }}" class="inline-block mt-3 text-blue-600">Voir tous mes rendez-vous</a>
                    <a href="{{ route('medecin.planning') }}" class="inline-block mt-3 ml-4 text-blue-600">Mon planning</a>
                </div>

                {{-- Statistiques --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 text-center">
                        <p class="text-3xl font-bold text-blue-600">{{ $stats['aujourdhui'] }}</p>
                        <p class="text-gray-600">Aujourd'hui</p>
                    </div>
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 text-center">
                        <p class="text-3xl font-bold text-yellow-600">{{ $stats['en_attente'] }}</p>
                        <p class="text-gray-600">En attente</p>
                    </div>
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 text-center">
                        <p class="text-3xl font-bold text-green-600">{{ $stats['confirmes'] }}</p>
                        <p class="text-gray-600">Confirmés</p>
                    </div>
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 text-center">
                        <p class="text-3xl font-bold text-gray-700">{{ $stats['termines'] }}</p>
                        <p class="text-gray-600">Terminés</p>
                    </div>
                </div>

                {{-- Rendez-vous du jour --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-3">Rendez-vous d'aujourd'hui</h3>
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">Heure</th>
                                <th>Patient</th>
                                <th>Motif</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($rdvDuJour as $rdv)
                            <tr class="border-b">
                                <td class="py-2">{{ substr($rdv->heure, 0, 5) }}</td>
                                <td>{{ $rdv->patient->nom ?? '' }} {{ $rdv->patient->prenom ?? '' }}</td>
                                <td>{{ $rdv->motif }}</td>
                                <td>{{ $rdv->statut }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-center text-gray-500">Aucun rendez-vous aujourd'hui.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Prochains rendez-vous --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-3">Prochains rendez-vous</h3>
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">Date</th>
                                <th>Heure</th>
                                <th>Patient</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($prochains as $rdv)
                            <tr class="border-b">
                                <td class="py-2">{{ \Carbon\Carbon::parse($rdv->date)->format('d/m/Y') }}</td>
                                <td>{{ substr($rdv->heure, 0, 5) }}</td>
                                <td>{{ $rdv->patient->nom ?? '' }} {{ $rdv->patient->prenom ?? '' }}</td>
                                <td>{{ $rdv->statut }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-center text-gray-500">Aucun rendez-vous à venir.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-app-layout>