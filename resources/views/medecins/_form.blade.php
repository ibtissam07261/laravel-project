@php($u = $medecin?->user)

<div class="mb-4">
    <label class="block font-medium">Nom</label>
    <input type="text" name="name" value="{{ old('name', $u?->name) }}" class="w-full border-gray-300 rounded-md" required>
    @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block font-medium">E-mail</label>
    <input type="email" name="email" value="{{ old('email', $u?->email) }}" class="w-full border-gray-300 rounded-md" required>
    @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block font-medium">
        Mot de passe @if($medecin) (laisser vide pour ne pas le changer) @endif
    </label>
    <input type="password" name="password" class="w-full border-gray-300 rounded-md" @if(!$medecin) required @endif>
    @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block font-medium">Spécialité</label>
    <select name="specialite" class="w-full border-gray-300 rounded-md" required>
        <option value="">-- Choisir --</option>
        @foreach ($specialites as $s)
            <option value="{{ $s }}" @selected(old('specialite', $medecin?->specialite) === $s)>{{ $s }}</option>
        @endforeach
    </select>
    @error('specialite') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block font-medium">Téléphone</label>
    <input type="text" name="telephone" value="{{ old('telephone', $medecin?->telephone) }}" class="w-full border-gray-300 rounded-md" required>
    @error('telephone') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</div>