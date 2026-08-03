<?php

namespace App\Livewire\Facturations;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Facture;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    protected $paginationTheme = 'tailwind';

    public function render()
    {
        $factures = Facture::with(['etudiant', 'formation'])
            ->when($this->search, function($query){
                $query->where('numero', 'like', '%'.$this->search.'%')
                      ->orWhereHas('etudiant', fn($q) => $q->where('nom', 'like', '%'.$this->search.'%'));
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $total = Facture::sum('montant');
        $payees = Facture::where('statut', 'payee')->count();
        $impayees = Facture::where('statut', 'impayee')->count();

        return view('livewire.facturations.index', compact('factures'))->layout('layouts.app', ['header' => 'Gestion des Factures - CIP']);
    }
}