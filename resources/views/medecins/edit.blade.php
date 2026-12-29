<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier le médecin</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <form method="POST" action="{{ route('medecins.update', $medecin) }}">
                @csrf
                @method('PUT')
                @include('medecins._form')
                <div class="flex gap-3">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Mettre à jour</button>
                    <a href="{{ route('medecins.index') }}" class="px-4 py-2 bg-gray-200 rounded-md">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>