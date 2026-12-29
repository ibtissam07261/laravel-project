
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajouter un rendez-vous
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('rendezvous.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block mb-1">Patient</label>
                        <select name="patient_id" class="w-full border-gray-300 rounded" required>
                            <option value="">Choisir un patient</option>
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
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
                            <option value="">Choisir un médecin</option>
                            @foreach ($medecins as $medecin)
                                <option value="{{ $medecin->id }}" {{ old('medecin_id') == $medecin->id ? 'selected' : '' }}>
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
                        <input type="date" name="date" value="{{ old('date') }}"
                               min="{{ date('Y-m-d') }}"
                               class="w-full border-gray-300 rounded" required>
                        @error('date')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Heure</label>
                        <input type="time" name="heure" value="{{ old('heure') }}"
                               class="w-full border-gray-300 rounded" required>
                        @error('heure')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Motif</label>
                        <textarea name="motif" class="w-full border-gray-300 rounded" required>{{ old('motif') }}</textarea>
                        @error('motif')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Enregistrer
                    </button>

                    <a href="{{ route('rendezvous.index') }}" class="ml-3 text-gray-600">
                        Annuler
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
