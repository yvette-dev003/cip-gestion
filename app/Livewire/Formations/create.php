<?php

namespace App\Livewire\Formations;

use Livewire\Component;
use App\Models\Formation;

class Create extends Component
{
    public $nom, $description, $duree_mois, $tarif, $places_disponibles = 30, $statut = 'actif';

    protected $rules = [
        'nom' => 'required|min:3',
        'description' => 'required|min:10', // <-- important
        'duree_mois' => 'required|integer|min:1',
        'tarif' => 'required|numeric|min:0',
        'places_disponibles' => 'required|integer|min:1',
        'statut' => 'required|in:actif,inactif',
    ];

    public function save()
    {
        try {
            $this->validate();
            
            Formation::create([
                'nom' => $this->nom,
                'description' => $this->description,
                'duree_mois' => $this->duree_mois,
                'tarif' => $this->tarif,
                'places_disponibles' => $this->places_disponibles,
                'statut' => $this->statut,
            ]);
            
            session()->flash('success', 'Formation créée avec succès');
            return redirect('/formations');

        } catch (\Exception $e) {
            session()->flash('error', 'Erreur: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.formations.create')->layout('layouts.app');
    }
}