<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = ['etudiant_id', 'formation_id', 'numero_facture', 'montant_total', 'montant_verse', 'mode_paiement', 'statut', 'echeancier', 'date_echeance'];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

         // Relation vers les paiements
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'facture_id'); // force la clé
    }

    // Relation


    // ACCESSSEURS POUR CALCULER AUTOMATIQUEMENT
    protected $appends = ['montant_paye', 'montant_restant'];

    public function getMontantPayeAttribute()
    {
        return $this->paiements()->sum('montant'); // Fait la somme de tous les paiements
    }

    public function getMontantRestantAttribute()
    {
        return $this->montant_total - $this->montant_paye;
    }

    public function getStatutAttribute()
    {
        if($this->montant_restant <= 0) return 'paye';
        if($this->montant_paye > 0) return 'partiel';
        return 'impaye';
    }

}
