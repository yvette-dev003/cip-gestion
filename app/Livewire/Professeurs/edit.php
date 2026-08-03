<?php

namespace App\Livewire\Professeurs;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Professeur;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public Professeur $professeur;
    public $nom, $prenoms, $email, $telephone, $specialite, $cv, $cv_existant;

    public function mount(Professeur $professeur)
    {
        $this->professeur = $professeur;
        $this->nom = $professeur->nom;
        $this->prenoms = $professeur->prenoms;
        $this->email = $professeur->email;
        $this->telephone = $professeur->telephone;
        $this->specialite = $professeur->specialite;
        $this->cv_existant = $professeur->cv_path;
    }

    protected function rules()
    {
        return [
            'nom' => 'required|min:2',
            'prenoms' => 'required|min:2',
            'email' => 'required|email|unique:professeurs,email,'.$this->professeur->id,
            'telephone' => 'required|min:8',
            'specialite' => 'required|min:3',
            'cv' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ];
    }

    public function update()
    {
        $this->validate();

        $cvPath = $this->cv_existant;
        if($this->cv){
            if($this->cv_existant) Storage::disk('public')->delete($this->cv_existant);
            $cvPath = $this->cv->store('cv', 'public');
        }
        
        $this->professeur->update($this->all() + ['cv_path' => $cvPath]);
        
        session()->flash('success', 'Professeur mis à jour');
        return redirect('/professeurs');
    }

    public function render()
    {
        return view('livewire.professeurs.edit')->layout('layouts.app');
    }
}