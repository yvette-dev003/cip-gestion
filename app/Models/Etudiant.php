<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = [
        'matricule','nom','prenoms','email','telephone',
        'date_naissance','sexe','formation_id','statut','photo_path'
    ];

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    // Auto-générer matricule CIP-2026-0001
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($etudiant) {
            $last = Etudiant::latest()->first();
            $numero = $last ? $last->id + 1 : 1;
            $etudiant->matricule = 'CIP-' . date('Y') . '-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
        });
    }
    
}