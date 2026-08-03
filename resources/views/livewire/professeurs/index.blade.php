<div>
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">Gestion des Professeurs</h1>
        <a href="{{ route('professeurs.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Nouveau Professeur</a>
    </div>

    <table class="w-full bg-white shadow rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Nom & Prénoms</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Téléphone</th>
                <th class="p-3 text-left">Spécialité</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($professeurs as $p)
            <tr class="border-b">
                <td class="p-3">{{ $p->nom }} {{ $p->prenoms }}</td>
                <td class="p-3">{{ $p->email }}</td>
                <td class="p-3">{{ $p->telephone }}</td>
                <td class="p-3">{{ $p->specialite }}</td>
                <td class="p-3">
                    <a href="{{ route('professeurs.edit', $p) }}" class="text-blue-600">Modifier</a>
                    <button wire:click="delete({{ $p->id }})" wire:confirm="Supprimer ce professeur ?" class="text-red-600 ml-2">Supprimer</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>