<div class="max-w-3xl mx-auto bg-white p-6 rounded-2xl shadow-2xl">
    <h1 class="text-2xl font-bold mb-4 text-blue-600">Nouveau Professeur</h1>

    <form wire:submit.prevent="save" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block">Nom</label>
                <input type="text" wire:model="nom" class="border rounded w-full p-2">
                @error('nom') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block">Prénoms</label>
                <input type="text" wire:model="prenoms" class="border rounded w-full p-2">
                @error('prenoms') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block">Email</label>
            <input type="email" wire:model="email" class="border rounded w-full p-2">
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block">Téléphone</label>
                <input type="text" wire:model="telephone" class="border rounded w-full p-2">
                @error('telephone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block">Spécialité</label>
                <input type="text" wire:model="specialite" class="border rounded w-full p-2">
                @error('specialite') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block">CV PDF/DOC</label>
            <input type="file" wire:model="cv" class="border rounded w-full p-2">
            @error('cv') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Enregistrer</button>

        <a href="{{ route('formations.index') }}" class="bg-gray-200 text-gray-800 font-semibold px-6 py-3 rounded-lg hover:bg-gray-300 transition">
            Annuler
        </a>
    </form>
</div>