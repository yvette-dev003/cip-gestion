<?php

namespace App\Livewire\Etudiants;

use Livewire\Component;
use App\Models\Etudiant;
use App\Models\Formation;

class Create extends Component
{
    public $nom, $prenoms, $email, $telephone, $date_naissance, $sexe, $formation_id, $statut = 'actif';

    protected $rules = [
        'nom' => 'required|min:2',
        'prenoms' => 'required|min:2',
        'telephone' => 'required|min:8',
        'email' => 'nullable|email',
        'formation_id' => 'required|exists:formations,id',
        'sexe' => 'nullable|in:H,F',
        'statut' => 'required|in:actif,suspendu,diplome',
    ];

    public function save()
    {
        $this->validate();
        Etudiant::create([
            'nom' => $this->nom,
            'prenoms' => $this->prenoms,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'date_naissance' => $this->date_naissance,
            'sexe' => $this->sexe,
            'formation_id' => $this->formation_id,
            'statut' => $this->statut,
        ]);
        session()->flash('success', 'Etudiant enregistré avec matricule auto');
        return $this->redirect(route('etudiants.index'));
    }

    public function render()
    {
        return view('livewire.etudiants.create', [
            'formations' => Formation::where('statut', 'actif')->get()
        ])->layout('layouts.app');
    }
}