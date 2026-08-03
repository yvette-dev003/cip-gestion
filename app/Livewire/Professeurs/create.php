<?php

namespace App\Livewire\Professeurs;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Professeur;

class Create extends Component
{
    use WithFileUploads;

    public $nom, $prenoms, $email, $telephone, $specialite, $cv;

    protected $rules = [
        'nom' => 'required|min:2',
        'prenoms' => 'required|min:2',
        'email' => 'required|email|unique:professeurs,email',
        'telephone' => 'required|min:8',
        'specialite' => 'required|min:3',
        'cv' => 'nullable|mimes:pdf,doc,docx|max:2048',
    ];

    public function save()
    {
        $this->validate();

        $cvPath = null;
        if($this->cv){
            $cvPath = $this->cv->store('cv', 'public');
        }
        
        Professeur::create([
            'nom' => $this->nom,
            'prenoms' => $this->prenoms,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'specialite' => $this->specialite,
            'cv_path' => $cvPath,
        ]);
        
        session()->flash('success', 'Professeur ajouté avec succès');
        return redirect('/professeurs');
    }

    public function render()
    {
        return view('livewire.professeurs.create')->layout('layouts.app');
    }
}