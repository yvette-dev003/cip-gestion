<div>

    <div>
    {{-- AFFICHE LES ERREURS --}}
    @if ($errors->any())
        <div class="bg-red-100 border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="min-h-screen flex items-center justify-center bg-gray-100 py-12">
    <!-- ICI C'EST LA CARTE DU FORMULAIRE -->
    <div class="w-full max-w-3xl bg-white shadow-2xl rounded-2xl p-8 mx-4">

    <h1 class="text-4xl font-bold mb-4 text-blue-600">Nouvelle Formation</h1>

    <form wire:submit="save" class="bg-white p-6 rounded shadow max-w-2xl space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-3sm font-semibold text-gray-700 mb-2">Nom de la formation</label>
                <input type="text" wire:model="nom" placeholder="Entrez le nom de la formation" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('nom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-3sm font-semibold text-gray-700 mb-2">Durée en mois</label>
                <input type="number" wire:model="duree_mois" placeholder="Entrez la durée en mois" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('duree_mois') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-3sm font-semibold text-gray-700 mb-2">Tarif FCFA</label>
                <input type="number" wire:model="tarif" placeholder="Entrez le tarif en FCFA" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('tarif') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-3sm font-semibold text-gray-700 mb-2">Places disponibles</label>
                <input type="number" wire:model="places_disponibles" placeholder="Entrez le nombre de places disponibles" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('places_disponibles') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="col-span-2">
                <label class="block text-3sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea wire:model="description" placeholder="Entrez la description de la formation" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
            </div>

            <div>
                <label class="block text-3sm font-semibold text-gray-700 mb-2">Statut</label>
                <select wire:model="statut" placeholder="Sélectionnez le statut" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="actif">Actif</option>
                    <option value="inactif">Inactif</option>
                </select>
            </div>
        </div>

        <div class="mt-4 flex gap-2">
            <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md hover:scale-105 transition">Enregistrer</button>
            <a href="{{ route('formations.index') }}" class="bg-gray-200 text-gray-800 font-semibold px-6 py-3 rounded-lg hover:bg-gray-300 transition">Annuler</a>
        </div>
    </form>
</div>
