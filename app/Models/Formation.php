<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    protected $fillable = ['nom', 'description', 'duree_mois', 'tarif', 'places_disponibles', 'statut'];
    
    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    public function professeurs()
    {
        return $this->belongsToMany(Professeur::class, 'formation_professeur');
    }

    public function plannings()
    {
        return $this->hasMany(Planning::class);
    }
    
}

    
