<?php

namespace App\Livewire\Professeurs;
use Livewire\Component;
use App\Models\Professeur;

class Index extends Component
{
    public function render()
    {
        return view('livewire.professeurs.index', [
            'professeurs' => Professeur::latest()->get()
        ])->layout('layouts.app');
    }

    public function delete($id)
    {
        Professeur::find($id)->delete();
        session()->flash('success', 'Professeur supprimé');
    }
}