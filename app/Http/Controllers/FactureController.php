<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Etudiant;
use App\Models\Formation;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::with([
            'etudiant',
            'formation',
            'paiements'
        ])->latest()->get();

        return view('factures.index', compact('factures'));
    }

    public function create()
    {
        $etudiants = Etudiant::orderBy('nom')->get();
        $formations = Formation::orderBy('nom')->get();
        
        return view('factures.create', compact('etudiants', 'formations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'etudiant_id' => 'required',
            'formation_id' => 'required',
            'montant_total' => 'required|numeric'
        ]);

        Facture::create([
            'etudiant_id' => $request->etudiant_id,
            'formation_id' => $request->formation_id,
            'numero_facture' => 'FAC-'.date('Y').'-'.str_pad(Facture::count()+1, 4, '0', STR_PAD_LEFT),
            'montant_total' => $request->montant_total,
            'montant_verse' => 0,
            'statut' => 'impaye',
            'date_emission' => now(),
            'date_echeance' => $request->date_echeance,
        ]);

        return redirect()->route('factures.index')->with('success','Facture créée');
    }

    public function payer(Request $request, Facture $facture)
    {
        $request->validate(['montant_paye' => 'required|numeric|min:1']);

        Paiement::create([
            'facture_id' => $facture->id,
            'montant' => $request->montant_paye,
            'date_paiement' => now(),
            'mode_paiement' => $request->methode,
        ]);

        // MAJ du montant versé et statut
        $facture->montant_verse += $request->montant_paye;
        
        if($facture->montant_verse >= $facture->montant_total){
            $facture->statut = 'paye';
        } elseif($facture->montant_verse > 0){
            $facture->statut = 'partiel';
        }
        $facture->save();

        return back()->with('success','Paiement de '.$request->montant_paye.' FCFA enregistré');
    }


    public function pdf(Facture $facture)
    {
        $facture->load('etudiant', 'formation'); // pour avoir les relations
        
        $pdf = Pdf::loadView('factures.pdf', compact('facture'));
        return $pdf->download($facture->numero_facture.'.pdf');
    }

    // PDF FACTURE - Montre ce que l'étudiant doit payer
    public function facturePdf(Facture $facture)
    {
        $pdf = Pdf::loadView('factures.facture_pdf', compact('facture'));
        return $pdf->download('FACTURE_'.$facture->numero_facture.'.pdf');
    }

    // PDF RECU - Montre ce qu'il a déjà payé
    public function recuPdf(Facture $facture)
    {
        $pdf = Pdf::loadView('factures.recu_pdf', compact('facture'));
        return $pdf->download('RECU_'.$facture->numero_facture.'.pdf');
    }

    public function paiement(Facture $facture)
    {
        return view('factures.paiement', compact('facture'));
    }

    public function payerMomo(Request $request, Facture $facture)
    {
        // Logique CinetPay/FedaPay à faire après
        return back()->with('success', 'Redirection MOMO');
    }

    public function paiementStore(Request $request, Facture $facture)
    {
        $request->validate([
            'montant' => 'required|numeric|min:1|max:'.$facture->montant_restant,
            'mode_paiement' => 'required'
        ]);

        Paiement::create([
            'facture_id' => $facture->id,
            'montant' => $request->montant,
            'mode_paiement' => $request->mode_paiement,
            'date_paiement' => now(),
        ]);

        return redirect()
            ->route('factures.index')
            ->with('success', 'Paiement enregistré avec succès.');
    }

    public function recu(Facture $facture)
    {
        $facture->load('etudiant', 'formation'); // charger les relations
        
        $pdf = Pdf::loadView('factures.recu', compact('facture'));
        return $pdf->download('RECU_'.$facture->numero_facture.'.pdf');
    }

    public function payerEspeces(Request $request, $id)
    {
        $request->validate([
            'montant' => 'required|numeric|min:1'
        ]);

        $facture = Facture::findOrFail($id);

        $facture->paiements()->create([
            'montant' => $request->montant,
            'mode_paiement' => 'especes',
            'date_paiement' => now(),
        ]);

        return back()->with(
            'success',
            'Paiement de '.number_format($request->montant).' FCFA enregistré'
        );
    }

}