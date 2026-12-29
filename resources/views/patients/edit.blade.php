
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier un patient
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('patients.update', $patient) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block mb-1">Nom</label>
                        <input type="text" name="nom"
                               value="{{ old('nom', $patient->nom) }}"
                               class="w-full border-gray-300 rounded" required>
                        @error('nom')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Prénom</label>
                        <input type="text" name="prenom"
                               value="{{ old('prenom', $patient->prenom) }}"
                               class="w-full border-gray-300 rounded" required>
                        @error('prenom')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Téléphone</label>
                        <input type="text" name="telephone"
                               value="{{ old('telephone', $patient->telephone) }}"
                               class="w-full border-gray-300 rounded" required>
                        @error('telephone')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', $patient->email) }}"
                               class="w-full border-gray-300 rounded">
                        @error('email')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Date de naissance</label>
                        <input type="date" name="date_naissance"
                               value="{{ old('date_naissance', $patient->date_naissance) }}"
                               class="w-full border-gray-300 rounded" required>
                        @error('date_naissance')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="bg-green-600 text-white px-4 py-2 rounded">
                        Enregistrer les modifications
                    </button>

                    <a href="{{ route('patients.index') }}"
                       class="ml-3 text-gray-600">
                        Annuler
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
