<?php

namespace App\Livewire\Etudiants;

use Livewire\Component;
use App\Models\Etudiant;

class Index extends Component
{
    public $search = '';

    public function render()
    {
        return view('livewire.etudiants.index', [
            'etudiants' => Etudiant::with('formation')
                ->where('nom', 'like', "%$this->search%")
                ->orWhere('prenoms', 'like', "%$this->search%")
                ->orWhere('matricule', 'like', "%$this->search%")
                ->latest()->get()
        ])->layout('layouts.app');
    }

    public function delete($id)
    {
        Etudiant::find($id)->delete();
        session()->flash('success', 'Etudiant supprimé');
    }
}
