<div class="max-w-2xl mx-auto p-6">
    
    {{-- ALERTES --}}
    @if (session()->has('success'))
        <div class="bg-green-500 text-white p-3 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="bg-red-500 text-white p-3 rounded mb-4">{{ session('error') }}</div>
    @endif

    <form wire:submit.prevent="save">
        
        <div class="mb-4">
            <label>Formation</label>
            <select wire:model="formation_id" class="border w-full p-2 rounded">
                <option value="">-- Choisir --</option>
                @foreach($formations as $f)
                    <option value="{{ $f->id }}">{{ $f->nom }}</option>
                @endforeach
            </select>
            @error('formation_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label>Professeur</label>
            <select wire:model="professeur_id" class="border w-full p-2 rounded">
                <option value="">-- Choisir --</option>
                @foreach($professeurs as $p)
                    <option value="{{ $p->id }}">{{ $p->nom }} {{ $p->prenoms }}</option>
                @endforeach
            </select>
            @error('professeur_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        

        <div class="mb-4">
            <label>Date</label>
            <input type="date" wire:model="date" class="border w-full p-2 rounded">
            @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label>Heure Début</label>
                <input type="time" wire:model="heure_debut" class="border w-full p-2 rounded">
            </div>
            <div>
                <label>Heure Fin</label>
                <input type="time" wire:model="heure_fin" class="border w-full p-2 rounded">
            </div>
        </div>

        <button type="submit" 
                wire:loading.attr="disabled"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            
            <span wire:loading.remove wire:target="save">Enregistrer Planning</span>
            <span wire:loading wire:target="save">⏳ Enregistrement...</span>
        </button>

        <button type="button" 
                wire:click="annuler"
                class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Annuler
        </button>
    </form>
</div>