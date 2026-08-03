<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Barryvdh\DomPDF\Facade\Pdf; // IMPORTANT

class PdfController extends Controller
{
    public function exportEtudiants()
    {
        $etudiants = Etudiant::orderBy('nom')->get();
        
        $pdf = Pdf::loadView('pdf.etudiants', compact('etudiants'));
        
        return $pdf->download('liste_etudiants_'.date('Y-m-d').'.pdf');
    }
}