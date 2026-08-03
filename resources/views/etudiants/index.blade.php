<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Liste des Étudiants
            </h2>
            <a href="{{ route('etudiants.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouvel Étudiant
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">Matricule</th>
                                <th class="px-4 py-2 text-left">Nom & Prénoms</th>
                                <th class="px-4 py-2 text-left">Téléphone</th>
                                <th class="px-4 py-2 text-center">Statut</th>
                                <th class="px-4 py-2 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($etudiants as $etudiant)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $etudiant->matricule }}</td>
                                <td class="px-4 py-2">{{ $etudiant->nom }} {{ $etudiant->prenoms }}</td>
                                <td class="px-4 py-2">{{ $etudiant->telephone }}</td>
                                <td class="px-4 py-2 text-center">
                                    <span class="px-2 py-1 text-xs rounded 
                                        {{ $etudiant->statut == 'actif' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                                        {{ ucfirst($etudiant->statut) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center space-x-2">
                                    <a href="{{ route('etudiants.edit', $etudiant) }}" class="text-blue-600 hover:underline font-medium">Modifier</a>
                                    
                                    <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" class="inline" onsubmit="return confirm('Tu es sûr de vouloir supprimer {{ $etudiant->nom }} {{ $etudiant->prenoms }} ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline font-medium">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4">Aucun étudiant</td></tr>
                        @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>