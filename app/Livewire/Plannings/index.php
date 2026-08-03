<?php

namespace App\Livewire\Plannings;

use Livewire\Component;
use App\Models\Planning; // ou Cours selon ta table

class Index extends Component
{
    public $plannings;

    public function mount()
    {
        $this->plannings = Planning::with(['formation', 'professeur'])
            ->orderBy('date_cours')
            ->orderBy('heure_debut')
            ->get();
    }

    public function render()
    {
        return view('livewire.plannings.index');
    }
}