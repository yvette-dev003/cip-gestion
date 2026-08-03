<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::latest()->get();
        return view('etudiants.index', compact('etudiants'));
    }

    public function create()
    {
        return view('etudiants.create');
    }

   public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|unique:etudiants',
            'nom' => 'required',
            'prenoms' => 'required',
            'statut' => 'required|in:actif,suspendu,diplome',
            'date_naissance' => 'required|date',
            'sexe' => 'required|in:M,F',
            'telephone' => 'nullable',
            'email' => 'nullable|email',
        ]);

        Etudiant::create($validated);

        return redirect()->route('etudiants.index')->with('success', 'Étudiant créé avec succès !');
    }

    public function show(Etudiant $etudiant)
    {
        return view('etudiants.show', compact('etudiant'));
    }

    public function edit(Etudiant $etudiant)
    {
        return view('etudiants.edit', compact('etudiant'));
    }

    public function update(Request $request, Etudiant $etudiant)
    {
        $data = $request->validate([
            'matricule' => 'required|unique:etudiants,matricule,'.$etudiant->id,
            'nom' => 'required','prenoms' => 'required',
            'statut' => 'required|in:actif,suspendu,diplome',
            'date_naissance' => 'required|date','sexe' => 'required|in:M,F',
        ]);

        $etudiant->update($data);

        return redirect()->route('etudiants.index')->with('success','Étudiant modifié avec succès !');
    }

    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();
        return redirect()->route('etudiants.index')->with('success', 'Étudiant supprimé avec succès');
    }
}
