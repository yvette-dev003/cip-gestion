<?php

namespace App\Livewire\Plannings;

use Livewire\Component;
use App\Models\Planning;
use App\Models\Formation;
use App\Models\Professeur;
use Illuminate\Support\Facades\DB; 

class Create extends Component
{
    public $formation_id='', $professeur_id='', $date='', $heure_debut='', $heure_fin='';

    protected $rules = [
        'formation_id' => 'required|exists:formations,id',
        'professeur_id' => 'required|exists:professeurs,id',
        'date' => 'required|date',
        'heure_debut' => 'required',
        'heure_fin' => 'required|after:heure_debut',
    ];

    public function save()
    {
        $this->validate();

        Planning::create($this->only(['formation_id','professeur_id','date','heure_debut','heure_fin']));

        session()->flash('success', 'Planning créé avec succès ✅');
        
        $this->reset(['formation_id','professeur_id','date','heure_debut','heure_fin']); // reset juste les champs

        return $this->redirectRoute('plannings.index');
    }

    public function render()
    {
        return view('livewire.plannings.create', [
            'formations' => Formation::orderBy('nom')->get(),
            'professeurs' => Professeur::orderBy('nom')->get(),
            'plannings' => Planning::with(['formation', 'professeur'])->latest()->get(),
        ])->layout('layouts.app');
    }

    public function annuler()
    {
        $this->reset(['formation_id','professeur_id','date','heure_debut','heure_fin']);
        session()->flash('success', 'Formulaire réinitialisé');
    }
}