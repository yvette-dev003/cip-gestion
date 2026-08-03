<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Planning Des Cours') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between mb-4">
                        <h3 class="text-lg font-bold">Emploi du Temps</h3>
                        <a href="{{ route('plannings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Nouveau Cours</a>
                    </div>
                    
                    <table class="w-full">
                        <thead class="bg-blue-50">
                            <tr>
                                <th class="p-3 text-left">Date</th>
                                <th class="p-3 text-left">Heure</th>
                                <th class="p-3 text-left">Formation</th>
                                <th class="p-3 text-left">Professeur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plannings as $planning)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3">{{ \Carbon\Carbon::parse($planning->date_cours)->format('d/m/Y') }}</td>
                                <td class="p-3">{{ $planning->heure_debut }} - {{ $planning->heure_fin }}</td>
                                <td class="p-3">{{ $planning->formation->nom ?? 'N/A' }}</td>
                                <td class="p-3">{{ $planning->professeur->nom ?? 'N/A' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-3 text-center text-gray-500">Aucun cours programmé</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>