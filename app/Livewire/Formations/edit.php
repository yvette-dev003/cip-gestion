<?php

namespace App\Livewire\Formations;

use Livewire\Component;
use App\Models\Formation;

class Edit extends Component
{
    public Formation $formation;
    public $nom, $description, $duree_mois, $tarif, $places_disponibles, $statut;

    public function mount(Formation $formation)
    {
        $this->formation = $formation;
        $this->nom = $formation->nom;
        $this->description = $formation->description;
        $this->duree_mois = $formation->duree_mois;
        $this->tarif = $formation->tarif;
        $this->places_disponibles = $formation->places_disponibles;
        $this->statut = $formation->statut;
    }

    protected $rules = [
        'nom' => 'required|min:3',
        'duree_mois' => 'required|integer|min:1',
        'tarif' => 'required|numeric|min:0',
        'places_disponibles' => 'required|integer|min:1',
        'statut' => 'required|in:actif,inactif',
        'description' => 'required|min:10',
    ];

    public function update()
    {
        $this->validate();
        $this->formation->update([
            'nom' => $this->nom,
            'description' => $this->description,
            'duree_mois' => $this->duree_mois,
            'tarif' => $this->tarif,
            'places_disponibles' => $this->places_disponibles,
            'statut' => $this->statut,
        ]);
        session()->flash('success', 'Formation mise à jour');
        return $this->redirect(route('formations.index'));
    }

    public function render()
    {
        return view('livewire.formations.edit')->layout('layouts.app');
    }
}