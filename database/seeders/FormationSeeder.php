<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Formation;

class FormationSeeder extends Seeder
{
    public function run(): void
    {
        $formations = [
            ['nom' => 'Graphisme & Design', 'description' => 'Photoshop, Illustrator, Canva', 'duree_mois' => 6, 'tarif' => 150000, 'places_dispo' => 25],
            ['nom' => 'Développement Web & Mobile', 'description' => 'HTML, CSS, JS, Laravel, Flutter', 'duree_mois' => 9, 'tarif' => 250000, 'places_dispo' => 30],
            ['nom' => 'Marketing Digital', 'description' => 'Facebook Ads, Google Ads, Community Management', 'duree_mois' => 4, 'tarif' => 120000, 'places_dispo' => 30],
            ['nom' => 'Cybersécurité', 'description' => 'Sécurité réseau, Pentesting, RGPD', 'duree_mois' => 8, 'tarif' => 300000, 'places_dispo' => 20],
            ['nom' => 'Réseaux & Télécoms', 'description' => 'Cisco, Mikrotik, Fibre Optique', 'duree_mois' => 6, 'tarif' => 200000, 'places_dispo' => 25],
            ['nom' => 'Multimédia & Montage Vidéo', 'description' => 'Premiere Pro, After Effects, Motion Design', 'duree_mois' => 5, 'tarif' => 180000, 'places_dispo' => 25],
        ];

        foreach ($formations as $formation) {
            Formation::create($formation);
        }
    }
}