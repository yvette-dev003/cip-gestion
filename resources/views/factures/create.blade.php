<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Nouvelle Facture
            </h2>
            <a href="{{ route('factures.index') }}" class="bg-gray-600 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded shadow">
                ← Retour
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <form action="{{ route('factures.store') }}" method="POST">
                    @csrf
                    <div class="p-6">
                        
                        @if ($errors->any())
                            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
                                <ul class="list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- ÉTUDIANT -->
                            <div>
                                <label for="etudiant_id" class="block text-sm font-medium text-gray-700 mb-2">Étudiant *</label>
                                <select name="etudiant_id" id="etudiant_id" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- Choisir un étudiant --</option>
                                    @foreach($etudiants as $etudiant)
                                        <option value="{{ $etudiant->id }}" {{ old('etudiant_id') == $etudiant->id ? 'selected' : '' }}>
                                            {{ $etudiant->nom }} {{ $etudiant->prenoms }} - {{ $etudiant->matricule }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('etudiant_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- FORMATION -->
                            <div>
                                <label for="formation_id" class="block text-sm font-medium text-gray-700 mb-2">Formation *</label>
                                <select name="formation_id" id="formation_id" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- Choisir une formation --</option>
                                    @foreach($formations as $formation)
                                        <option value="{{ $formation->id }}" data-prix="{{ $formation->prix }}" {{ old('formation_id') == $formation->id ? 'selected' : '' }}>
                                            {{ $formation->nom }} - {{ number_format($formation->prix) }} FCFA
                                        </option>
                                    @endforeach
                                </select>
                                @error('formation_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- MONTANT TOTAL -->
                            <div>
                                <label for="montant_total" class="block text-sm font-medium text-gray-700 mb-2">Montant Total FCFA *</label>
                                <input type="number" name="montant_total" id="montant_total" value="{{ old('montant_total') }}" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('montant_total') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- MONTANT PAYÉ -->
                            <div>
                                <label for="montant_paye" class="block text-sm font-medium text-gray-700 mb-2">Montant Versé FCFA</label>
                                <input type="number" name="montant_paye" id="montant_paye" value="{{ old('montant_paye', 0) }}"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('montant_paye') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- MODE PAIEMENT -->
                            <div>
                                <label for="mode_paiement" class="block text-sm font-medium text-gray-700 mb-2">Mode de Paiement</label>
                                <select name="mode_paiement" id="mode_paiement"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="especes" {{ old('mode_paiement') == 'especes' ? 'selected' : '' }}>Espèces</option>
                                    <option value="mobile_money" {{ old('mode_paiement') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                    <option value="virement" {{ old('mode_paiement') == 'virement' ? 'selected' : '' }}>Virement</option>
                                    <option value="cheque" {{ old('mode_paiement') == 'cheque' ? 'selected' : '' }}>Chèque</option>
                                </select>
                            </div>

                            <!-- DATE -->
                            <div>
                                <label for="date_facture" class="block text-sm font-medium text-gray-700 mb-2">Date Facture *</label>
                                <input type="date" name="date_facture" id="date_facture" value="{{ old('date_facture', date('Y-m-d')) }}" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('date_facture') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- OBSERVATIONS -->
                            <div class="md:col-span-2">
                                <label for="observations" class="block text-sm font-medium text-gray-700 mb-2">Observations</label>
                                <textarea name="observations" id="observations" rows="3"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('observations') }}</textarea>
                            </div>

                        </div>

                        <!-- BOUTONS -->
                        <div class="flex justify-end gap-3 mt-6">
                            <a href="{{ route('factures.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Annuler
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded shadow">
                                Enregistrer la Facture
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Auto-remplir le montant quand on choisit une formation
        document.getElementById('formation_id').addEventListener('change', function() {
            let prix = this.options[this.selectedIndex].getAttribute('data-prix');
            if(prix) {
                document.getElementById('montant_total').value = prix;
            }
        });
    </script>
</x-app-layout>