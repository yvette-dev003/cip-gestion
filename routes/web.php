<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\FactureController;
use App\Livewire\Formations\Index as FormationIndex;
use App\Livewire\Formations\Create as FormationCreate;
use App\Livewire\Formations\Edit as FormationEdit;
use App\Livewire\Etudiants\Index as EtudiantIndex;
use App\Livewire\Etudiants\Create as EtudiantCreate;
use App\Livewire\Etudiants\Edit as EtudiantEdit;
use App\Livewire\Professeurs\Index as ProfIndex;
use App\Livewire\Professeurs\Create as ProfCreate;
use App\Livewire\Professeurs\Edit as ProfEdit;
use App\Livewire\Dashboard;
use App\Livewire\Plannings\Index as PlanningIndex;
use App\Livewire\Plannings\Create as PlanningCreate;
use App\Livewire\Facturations\Index as FacturationIndex;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== FORMATIONS LIVEWIRE =====
Route::get('/formations', FormationIndex::class)->name('formations.index');
Route::get('/formations/create', FormationCreate::class)->name('formations.create');
Route::get('/formations/{formation}/edit', FormationEdit::class)->name('formations.edit');

// ===== ETUDIANTS LIVEWIRE =====
Route::get('/etudiants', EtudiantIndex::class)->name('etudiants.index');
Route::get('/etudiants/create', EtudiantCreate::class)->name('etudiants.create');
Route::get('/etudiants/{etudiant}/edit', EtudiantEdit::class)->name('etudiants.edit');

// ===== FACTURES =====
Route::resource('factures', FactureController::class);
Route::post('/factures/{facture}/payer', [FactureController::class, 'payer'])->name('factures.payer');
Route::get('/factures/{facture}/paiement', [FactureController::class, 'paiement'])->name('factures.paiement');
Route::post('/factures/{facture}/payer-especes', [FactureController::class, 'payerEspeces'])->name('factures.payer.especes');
Route::post('/factures/{facture}/payer-momo', [FactureController::class, 'payerMomo'])->name('factures.payer.momo');
Route::get('/factures/{facture}/pdf', [FactureController::class, 'pdf'])->name('factures.pdf');
Route::get('/factures/{facture}/recu', [FactureController::class, 'recu'])->name('factures.recu');
Route::get('/factures/{facture}/recu-pdf', [FactureController::class, 'recuPdf'])->name('factures.recuPdf');
Route::post('/factures/{facture}/paiement', [FactureController::class, 'paiementStore'])->name('factures.paiement.store');

Route::get('/etudiants/export/pdf', [PdfController::class, 'exportEtudiants'])->name('etudiants.export.pdf');

Route::get('/professeurs', ProfIndex::class)->name('professeurs.index');
Route::get('/professeurs/create', ProfCreate::class)->name('professeurs.create');
Route::get('/professeurs/{professeur}/edit', ProfEdit::class)->name('professeurs.edit');

Route::get('/', Dashboard::class)->name('dashboard');
Route::get('/dashboard', Dashboard::class)->name('dashboard')->middleware(['auth', 'verified']);

Route::get('/etudiants', EtudiantIndex::class)->name('etudiants.index');
Route::get('/etudiants/create', EtudiantCreate::class)->name('etudiants.create');
Route::get('/plannings', PlanningIndex::class)->name('plannings.index');
Route::get('/plannings/create', PlanningCreate::class)->name('plannings.create');

Route::get('/facturations', FacturationIndex::class)->name('facturations.index');

// Route::get('/facturations', function(){
//     return "Page Facturation - OK";
// })->name('facturations.index');

require __DIR__.'/auth.php';