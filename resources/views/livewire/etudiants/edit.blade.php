<div>

      @if($success)
        <div class="bg-green-100 border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ $success }}
        </div>
    @endif

    <div class="min-h-screen flex items-center justify-center bg-gray-100 py-12">
    <!-- ICI C'EST LA CARTE DU FORMULAIRE -->
    <div class="w-full max-w-3xl bg-white shadow-2xl rounded-2xl p-8 mx-4">

<h1 class="text-2xl font-bold mb-4">Modifier Etudiant : {{ $etudiant->matricule }}</h1>

    <form wire:submit="save" class="bg-white p-6 rounded shadow max-w-3xl">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-semibold">Nom</label>
                <input type="text" wire:model.defer="nom" class="w-full border rounded p-2">
                @error('nom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Prenoms</label>
                <input type="text" wire:model.difer="prenoms" class="w-full border rounded p-2">
                @error('prenoms') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Telephone</label>
                <input type="text" wire:model.defer="telephone" class="w-full border rounded p-2">
                @error('telephone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Email</label>
                <input type="email" wire:model.defer="email" class="w-full border rounded p-2">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Date Naissance</label>
                <input type="date" wire:model.defer="date_naissance" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block mb-1 font-semibold">Sexe</label>
                <select wire:model.defer="sexe" class="w-full border rounded p-2">
                    <option value="">-- Choisir --</option>
                    <option value="H">Homme</option>
                    <option value="F">Femme</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Formation</label>
                <select wire:model.defer="formation_id" class="w-full border rounded p-2">
                    <option value="">-- Choisir une formation --</option>
                    @foreach($formations as $f)
                        <option value="{{ $f->id }}">{{ $f->nom }} - {{ number_format($f->tarif) }} FCFA</option>
                    @endforeach
                </select>
                @error('formation_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Statut</label>
                <select wire:model.defer="statut" class="w-full border rounded p-2">
                    <option value="actif">Actif</option>
                    <option value="suspendu">Suspendu</option>
                    <option value="diplome">Diplome</option>
                </select>
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded font-semibold">Mettre à jour</button>
            <a href="{{ route('etudiants.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded font-semibold">Annuler</a>
        </div>
    </form>
</div>
