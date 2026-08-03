<?php

namespace App\Livewire\Etudiants;

use Livewire\Component;
use App\Models\Etudiant;
use App\Models\Formation;

class Edit extends Component
{
    public Etudiant $etudiant;
    public $nom, $prenoms, $email, $telephone, $date_naissance, $sexe, $formation_id, $statut;
    public $formations = []; // AJOUT 1
    public $success = '';


    public function mount(Etudiant $etudiant)
    {
        $this->etudiant = $etudiant;
        $this->formations = Formation::select('id','nom')->get();
        $this->nom = $etudiant->nom;
        $this->prenoms = $etudiant->prenoms;
        $this->email = $etudiant->email;
        $this->telephone = $etudiant->telephone;
        $this->date_naissance = $etudiant->date_naissance;
        $this->sexe = $etudiant->sexe;
        $this->formation_id = $etudiant->formation_id;
        $this->statut = $etudiant->statut;
    }

    protected $rules = [
        'nom' => 'required|min:2',
        'prenoms' => 'required|min:2',
        'telephone' => 'required|min:8',
        'email' => 'nullable|email',
        'formation_id' => 'required|exists:formations,id',
        'sexe' => 'nullable|in:H,F',
        'statut' => 'required|in:actif,suspendu,diplome',
    ];

    public function update()
    {
        $this->validate();
        $this->etudiant->update($this->all());
        session()->flash('success', 'Etudiant mis à jour');
        return $this->redirect(route('etudiants.index'));
    }

    public function render()
    {
        return view('livewire.etudiants.edit', [
            'formations' => Formation::where('statut', 'actif')->get()
        ])->layout('layouts.app');
    }

    public function save()
    {
        $this->validate([
            'nom' => 'required|string|max:255',
            'prenoms' => 'required|string|max:255',
            'email' => 'required|email|unique:etudiants,email,'.$this->etudiant->id,
            'telephone' => 'nullable|string',
            'formation_id' => 'nullable|exists:formations,id',
        ]);

        $this->etudiant->update([
            'nom' => $this->nom,
            'prenoms' => $this->prenoms,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'date_naissance' => $this->date_naissance,
            'sexe' => $this->sexe,
            'formation_id' => $this->formation_id,
            'statut' => $this->statut,
        ]);

        $this->success = 'Etudiant mis à jour avec succès ✅';

        session()->flash('success', 'Etudiant mis à jour avec succès.');
        return $this->redirect(route('etudiants.index'));
    }
}