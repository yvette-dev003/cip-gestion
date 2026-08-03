<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Modifier Professeur</h1>

    <form wire:submit.prevent="update" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-medium mb-1">Nom</label>
                <input type="text" wire:model="nom" class="border rounded w-full p-2 focus:ring-2 focus:ring-blue-500">
                @error('nom') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-medium mb-1">Prénoms</label>
                <input type="text" wire:model="prenoms" class="border rounded w-full p-2 focus:ring-2 focus:ring-blue-500">
                @error('prenoms') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block font-medium mb-1">Email</label>
            <input type="email" wire:model="email" class="border rounded w-full p-2 focus:ring-2 focus:ring-blue-500">
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-medium mb-1">Téléphone</label>
                <input type="text" wire:model="telephone" class="border rounded w-full p-2 focus:ring-2 focus:ring-blue-500">
                @error('telephone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-medium mb-1">Spécialité</label>
                <input type="text" wire:model="specialite" class="border rounded w-full p-2 focus:ring-2 focus:ring-blue-500">
                @error('specialite') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block font-medium mb-1">CV PDF/DOC</label>
            <input type="file" wire:model="cv" class="border rounded w-full p-2">
            <div wire:loading wire:target="cv" class="text-sm text-blue-600">Téléchargement...</div>
            @error('cv') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            
            @if($cv_existant)
                <div class="mt-2">
                    <a href="{{ asset('storage/'.$cv_existant) }}" target="_blank" class="text-blue-600 text-sm underline">
                        📄 Voir le CV actuel
                    </a>
                </div>
            @endif
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Mettre à jour
            </button>
            <a href="{{ route('professeurs.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">
                Annuler
            </a>
        </div>
    </form>
</div>