<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Planning extends Model
{
    protected $fillable = ['formation_id', 'professeur_id', 'date', 'heure_debut', 'heure_fin', 'statut'];

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function professeur()
    {
        return $this->belongsTo(Professeur::class);
    }
}
