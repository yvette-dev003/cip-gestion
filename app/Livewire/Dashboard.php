<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Formation;
use App\Models\Professeur;
use App\Models\Etudiant;
use App\Models\Planning;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public function render()
    {
        $stats = [
            'formations' => Formation::count(),
            'formations_actives' => Formation::where('statut', 'actif')->count(),
            'professeurs' => Professeur::count(),
            'etudiants' => Etudiant::count(),
            'places' => Formation::sum('places_disponibles'),
            'taux_remplissage' => Formation::sum('places_disponibles') > 0 
                ? round((Etudiant::count() / Formation::sum('places_disponibles')) * 100, 1) 
                : 0,
        ];

        // Graphique: Etudiants par formation
        $chartData = Formation::withCount('etudiants')->get();

        // Derniers plannings de la semaine
        $plannings = Planning::with(['formation', 'professeur'])
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->latest()->take(6)->get();

        return view('livewire.dashboard', compact('stats', 'chartData', 'plannings'))
            ->layout('layouts.app');
    }
}