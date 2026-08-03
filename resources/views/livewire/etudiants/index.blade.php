<div>
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">Gestion des Etudiants</h1>
        <a href="{{ route('etudiants.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Nouvel Etudiant</a>
    </div>

    <input type="text" wire:model.live="search" placeholder="Rechercher par nom, prenom, matricule..." 
           class="w-full border rounded p-2 mb-4">

    <table class="w-full bg-white shadow rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Matricule</th>
                <th class="p-3 text-left">Nom & Prenoms</th>
                <th class="p-3 text-left">Formation</th>
                <th class="p-3 text-left">Tel</th>
                <th class="p-3 text-left">Statut</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($etudiants as $e)
            <tr class="border-b">
                <td class="p-3 font-bold">{{ $e->matricule }}</td>
                <td class="p-3">{{ $e->nom }} {{ $e->prenoms }}</td>
                <td class="p-3">{{ $e->formation->nom ?? 'Aucune formation' }}</td>                
                <td class="p-3">{{ $e->telephone }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded text-xs {{ $e->statut == 'actif' ? 'bg-green-200' : 'bg-red-200' }}">
                        {{ ucfirst($e->statut) }}
                    </span>
                </td>
                <td class="p-3">
                    <a href="{{ route('etudiants.edit', $e) }}" class="text-blue-600">Modifier</a>
                    <button wire:click="delete({{ $e->id }})" class="text-red-600 ml-2">Supprimer</button>
                    <a href="{{ route('factures.create', $e) }}" class="text-purple-600 ml-2">Facturer</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>