<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestion des Factures - CIP
            </h2>
            <a href="{{ route('factures.create') }}" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded shadow">
                + Nouvelle Facture
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Facture</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Etudiant</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Formation</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Versé</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Reste</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Statut</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Paiement</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Documents</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($factures as $facture)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap font-mono text-sm">{{ $facture->numero_facture }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $facture->etudiant->nom }} {{ $facture->etudiant->prenoms }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $facture->formation->nom }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right font-semibold">{{ number_format($facture->montant_total) }} FCFA</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right text-green-600">
                                        {{ number_format($facture->paiements->sum('montant')) }} FCFA  {{-- Maintenant c'est la somme --}}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right font-bold {{ $facture->montant_restant > 0 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ number_format($facture->montant_total - $facture->paiements->sum('montant')) }} FCFA {{-- Total - Payé --}}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        @php
                                            $color = match($facture->statut) {
                                                'paye' => 'bg-green-100 text-green-800',
                                                'partiel' => 'bg-yellow-100 text-yellow-800',
                                                default => 'bg-red-100 text-red-800',
                                            };
                                        @endphp
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $color }}">
                                            {{ ucfirst($facture->statut) }}
                                        </span>
                                    </td>
                                    
                                    {{-- COLONNE PAIEMENT --}}
                                    <td class="px-4 py-3 whitespace-nowrap text-center space-x-1">
                                        @if($facture->statut != 'paye')
                                            <a href="{{ route('factures.paiement', $facture) }}" class="bg-blue-500 hover:bg-blue-700 text-white text-xs font-bold py-1 px-2 rounded">
                                                Montant
                                            </a>
                                            <form action="{{ route('factures.payer.especes', $facture->id) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="montant" value="50000"> {{-- change le montant ici --}}
                                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white text-xs font-bold py-1 px-2 rounded">
                                                    Espèces
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 text-xs">Soldé</span>
                                        @endif
                                    </td>

                                    {{-- COLONNE DOCUMENTS --}}
                                    <td class="px-4 py-3 whitespace-nowrap text-center space-x-1">
                                        <a href="{{ route('factures.pdf', $facture) }}" class="bg-gray-600 hover:bg-gray-800 text-white text-xs font-bold py-1 px-2 rounded">
                                            Facture
                                        </a>
                                        <a href="{{ route('factures.recu', $facture) }}" class="bg-red-600 hover:bg-red-800 text-white text-xs font-bold py-1 px-2 rounded">
                                            Reçu
                                        </a>
                                        <form action="{{ route('factures.destroy', $facture) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette facture ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-red-400 hover:bg-red-600 text-white text-xs font-bold py-1 px-2 rounded">
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="text-center py-6 text-gray-500">Aucune facture enregistrée</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>