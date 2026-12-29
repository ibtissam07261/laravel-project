<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier un rendez-vous
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('rendezvous.update', $rendezVous) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block mb-1">Patient</label>
                        <select name="patient_id" class="w-full border-gray-300 rounded" required>
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}"
                                    {{ old('patient_id', $rendezVous->patient_id) == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->nom }} {{ $patient->prenom }}
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Médecin</label>
                        <select name="medecin_id" class="w-full border-gray-300 rounded" required>
                            @foreach ($medecins as $medecin)
                                <option value="{{ $medecin->id }}"
                                    {{ old('medecin_id', $rendezVous->medecin_id) == $medecin->id ? 'selected' : '' }}>
                                    {{ $medecin->user->name ?? 'Médecin #' . $medecin->id }}
                                </option>
                            @endforeach
                        </select>
                        @error('medecin_id')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Date</label>
                        <input type="date" name="date"
                            value="{{ old('date', $rendezVous->date) }}"
                            class="w-full border-gray-300 rounded" required>
                        @error('date')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Heure</label>
                        <input type="time" name="heure"
                            value="{{ old('heure', $rendezVous->heure) }}"
                            class="w-full border-gray-300 rounded" required>
                        @error('heure')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Motif</label>
                        <textarea name="motif" class="w-full border-gray-300 rounded" required>{{ old('motif', $rendezVous->motif) }}</textarea>
                        @error('motif')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Statut</label>
                        <select name="statut" class="w-full border-gray-300 rounded" required>
                            @foreach (['EN_ATTENTE', 'CONFIRME', 'TERMINE', 'ANNULE'] as $statut)
                                <option value="{{ $statut }}"
                                    {{ old('statut', $rendezVous->statut) == $statut ? 'selected' : '' }}>
                                    {{ $statut }}
                                </option>
                            @endforeach
                        </select>
                        @error('statut')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                        Enregistrer les modifications
                    </button>

                    <a href="{{ route('rendezvous.index') }}" class="ml-3 text-gray-600">
                        Annuler
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>