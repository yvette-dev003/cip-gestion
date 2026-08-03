<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier Étudiant : {{ $etudiant->nom }} {{ $etudiant->prenoms }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div style="background:red; color:white; padding:10px; margin-bottom:10px;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('etudiants.update', $etudiant) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Matricule</label>
                            <input type="text" name="matricule" value="{{ old('matricule', $etudiant->matricule) }}" class="w-full border rounded p-2 mt-1" required>
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Nom</label>
                            <input type="text" name="nom" value="{{ old('nom', $etudiant->nom) }}" class="w-full border rounded p-2 mt-1" required>
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Prénoms</label>
                            <input type="text" name="prenoms" value="{{ old('prenoms', $etudiant->prenoms) }}" class="w-full border rounded p-2 mt-1" required>
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Date Naissance</label>
                            <input type="date" name="date_naissance" value="{{ old('date_naissance', $etudiant->date_naissance) }}" class="w-full border rounded p-2 mt-1" required>
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Sexe</label>
                            <select name="sexe" class="w-full border rounded p-2 mt-1">
                                <option value="M" {{ $etudiant->sexe == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ $etudiant->sexe == 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Statut</label>
                            <select name="statut" class="w-full border rounded p-2 mt-1">
                                <option value="actif" {{ $etudiant->statut == 'actif' ? 'selected' : '' }}>Actif</option>
                                <option value="suspendu" {{ $etudiant->statut == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                                <option value="diplome" {{ $etudiant->statut == 'diplome' ? 'selected' : '' }}>Diplômé</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Téléphone</label>
                            <input type="text" name="telephone" value="{{ old('telephone', $etudiant->telephone) }}" class="w-full border rounded p-2 mt-1">
                        </div>
                    </div>

                    <div class="flex gap-4 mt-6">
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Mettre à jour
                        </button>
                        <a href="{{ route('etudiants.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>