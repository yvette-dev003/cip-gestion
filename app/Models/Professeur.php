<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professeur extends Model
{
    protected $fillable = ['nom', 'prenoms', 'email', 'telephone', 'specialite', 'cv_path'];

    public function formations()
    {
        return $this->belongsToMany(Formation::class, 'formation_professeur');
    }
}