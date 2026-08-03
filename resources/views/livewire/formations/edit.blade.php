<div>
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            Il y a des erreurs : 
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <div class="min-h-screen flex items-center justify-center bg-gray-100 py-12">
    <!-- ICI C'EST LA CARTE DU FORMULAIRE -->
    <div class="w-full max-w-3xl bg-white shadow-2xl rounded-2xl p-8 mx-4">

    <h1 class="text-2xl font-bold mb-4">Modifier Formation</h1>

    <form wire:submit="update" class="bg-white p-6 rounded shadow max-w-2xl">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-semibold">Nom de la formation</label>
                <input type="text" wire:model="nom" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500">
                @error('nom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Durée en mois</label>
                <input type="number" wire:model="duree_mois" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500">
                @error('duree_mois') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Tarif FCFA</label>
                <input type="number" wire:model="tarif" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500">
                @error('tarif') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Places disponibles</label>
                <input type="number" wire:model="places_disponibles" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500">
                @error('places_disponibles') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="col-span-2">
                <label class="block mb-1 font-semibold">Description</label>
                <textarea wire:model="description" rows="3" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500"></textarea>
                @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-semibold">Statut</label>
                <select wire:model="statut" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500">
                    <option value="actif">Actif</option>
                    <option value="inactif">Inactif</option>
                </select>
                @error('statut') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6 flex gap-2">
            <button type="submit" wire:loading.attr="disabled" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-semibold">
                <span wire:loading.remove>Mettre à jour</span>
                <span wire:loading>Chargement...</span>
            </button>
            <a href="{{ route('formations.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded font-semibold">
                Annuler
            </a>
        </div>
    </form>
</div>