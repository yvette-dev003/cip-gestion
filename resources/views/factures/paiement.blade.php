<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Enregistrer un Paiement - {{ $facture->numero_facture }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-6 p-4 bg-gray-100 rounded">
                    <p><strong>Étudiant :</strong> {{ $facture->etudiant->nom }} {{ $facture->etudiant->prenoms }}</p>
                    <p><strong>Formation :</strong> {{ $facture->formation->nom }}</p>
                    <p><strong>Montant Total :</strong> {{ number_format($facture->montant_total) }} FCFA</p>
                    <p><strong>Déjà Versé :</strong> {{ number_format($facture->montant_paye) }} FCFA</p>
                    <p class="text-red-600 font-bold"><strong>Reste à Payer :</strong> {{ number_format($facture->montant_restant) }} FCFA</p>
                </div>

                <form action="{{ route('factures.paiement.store', $facture) }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Montant à verser (FCFA)</label>
                            <input type="number" name="montant" value="{{ $facture->montant_restant }}" max="{{ $facture->montant_restant }}" class="w-full border rounded p-2 mt-1" required>
                            <p class="text-xs text-gray-500">Max: {{ number_format($facture->montant_restant) }} FCFA</p>
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Mode de Paiement</label>
                            <select name="mode_paiement" class="w-full border rounded p-2 mt-1" required>
                                <option value="especes">Espèces</option>
                                <option value="momo">Mobile Money</option>
                                <option value="cheque">Chèque</option>
                                <option value="virement">Virement Bancaire</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Référence / N° Reçu</label>
                            <input type="text" name="reference" placeholder="N° Reçu ou N° Transaction" class="w-full border rounded p-2 mt-1">
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Observation</label>
                            <textarea name="observation" rows="2" class="w-full border rounded p-2 mt-1"></textarea>
                        </div>
                    </div>

                    <div class="flex gap-4 mt-6">
                        <button type="submit" class="bg-green-600 hover:bg-green-800 text-white font-bold py-2 px-4 rounded">
                            Valider Paiement
                        </button>
                        <a href="{{ route('factures.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>