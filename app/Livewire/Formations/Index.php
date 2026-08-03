<?php

namespace App\Livewire\Formations;

use Livewire\Component;
use App\Models\Formation;

class Index extends Component
{
    public function render()
    {
        return view('livewire.formations.index', [
            'formations' => Formation::latest()->get()
        ])->layout('layouts.app');
    }

    public function delete($id)
    {
        Formation::find($id)->delete();
        session()->flash('success', 'Formation supprimée');
    }
}