<div class="max-w-3xl mx-auto bg-white p-6 rounded-2xl shadow-2xl">
    <h1 class="text-2xl font-bold mb-4 text-blue-600">Nouvel Etudiant</h1>

    <form wire:submit="save" class="bg-white p-6 rounded shadow max-w-3xl">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-semibold">Nom</label>
                <input type="text" wire:model="nom" class="w-full border rounded p-2">
                @error('nom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Prenoms</label>
                <input type="text" wire:model="prenoms" class="w-full border rounded p-2">
                @error('prenoms') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Telephone</label>
                <input type="text" wire:model="telephone" class="w-full border rounded p-2">
                @error('telephone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Email</label>
                <input type="email" wire:model="email" class="w-full border rounded p-2">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Date Naissance</label>
                <input type="date" wire:model="date_naissance" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block mb-1 font-semibold">Sexe</label>
                <select wire:model="sexe" class="w-full border rounded p-2">
                    <option value="">-- Choisir --</option>
                    <option value="H">Homme</option>
                    <option value="F">Femme</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Formation</label>
                <select wire:model="formation_id" class="w-full border rounded p-2">
                    <option value="">-- Choisir une formation --</option>
                    @foreach($formations as $f)
                        <option value="{{ $f->id }}">{{ $f->nom }} - {{ number_format($f->tarif) }} FCFA</option>
                    @endforeach
                </select>
                @error('formation_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>


            <div>
                <label class="block mb-1 font-semibold">Statut</label>
                <select wire:model="statut" class="w-full border rounded p-2">
                    <option value="actif">Actif</option>
                    <option value="suspendu">Suspendu</option>
                    <option value="diplome">Diplome</option>
                </select>
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded font-semibold">Enregistrer</button>
            <a href="{{ route('etudiants.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded font-semibold">Annuler</a>
        </div>
    </form>
</div>