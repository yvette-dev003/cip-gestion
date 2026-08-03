<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajouter un Étudiant
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('etudiants.store') }}" method="POST">
                    @if ($errors->any())
                        <div style="background:red; color:white; padding:10px; margin-bottom:10px;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label>Matricule</label>
                            <input type="text" name="matricule" class="w-full border rounded p-2" placeholder="CIP-2026-001" required>
                        </div>
                        <div>
                            <label>Nom</label>
                            <input type="text" name="nom" class="w-full border rounded p-2" required>
                        </div>
                        <div>
                            <label>Prénoms</label>
                            <input type="text" name="prenoms" class="w-full border rounded p-2" required>
                        </div>
                        <div>
                            <label>Date Naissance</label>
                            <input type="date" name="date_naissance" class="w-full border rounded p-2" required>
                        </div>
                        <div>
                            <label>Sexe</label>
                            <select name="sexe" class="w-full border rounded p-2">
                                <option value="M">Masculin</option>
                                <option value="F">Féminin</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label>Statut</label>
                            <select name="statut" class="border w-full p-2">
                                <option value="actif">Actif</option>
                                <option value="suspendu">Suspendu</option>
                                <option value="diplome">Diplômé</option>
                            </select>
                        </div>
                        <div>
                            <label>Téléphone</label>
                            <input type="text" name="telephone" class="w-full border rounded p-2">
                        </div>
                    </div>
                    <button type="submit" class="mt-4 bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>