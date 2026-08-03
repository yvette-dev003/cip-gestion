<div>
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">Gestion des Formations</h1>
        <a href="{{ route('formations.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Nouvelle Formation</a>
    </div>

    {{-- @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif --}}

    <table class="w-full bg-white shadow rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Nom</th>
                <th class="p-3 text-left">Durée</th>
                <th class="p-3 text-left">Tarif</th>
                <th class="p-3 text-left">Places Disponibles</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($formations as $f)
            <tr class="border-b">
                <td class="p-3">{{ $f->nom }}</td>
                <td class="p-3">{{ $f->duree_mois }} mois</td>
                <td class="p-3">{{ number_format($f->tarif) }} FCFA</td>
                <td class="p-3">{{ $f->places_disponibles }}</td>
                <td class="p-3">
                    <a href="{{ route('formations.edit', $f) }}" class="text-blue-600">Modifier</a>
                    <button wire:click="delete({{ $f->id }})" class="text-red-600 ml-2">Supprimer</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>