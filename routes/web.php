<?php

use App\Http\Controllers\AdminStructureController;
use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\EspaceController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ReponseController;
use App\Http\Controllers\StructureInscriptionController;
use App\Models\Demande;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('publications'));

// --- Donneurs -------------------------------------------------------------
Route::get('/inscription', [InscriptionController::class, 'create'])->name('inscription');
Route::post('/inscription', [InscriptionController::class, 'store'])->name('inscription.store');

// --- Structures -----------------------------------------------------------
Route::get('/structure/inscription', [StructureInscriptionController::class, 'create'])->name('structure.inscription');
Route::post('/structure/inscription', [StructureInscriptionController::class, 'store'])->name('structure.inscription.store');

// --- Authentification -----------------------------------------------------
Route::get('/connexion', [ConnexionController::class, 'create'])->name('connexion');
Route::post('/connexion', [ConnexionController::class, 'store'])->name('connexion.store');
Route::post('/deconnexion', [ConnexionController::class, 'destroy'])->name('deconnexion');

// --- Publications (accès public en lecture) -------------------------------
Route::get('/publications', [DemandeController::class, 'index'])->name('publications');
Route::get('/publications/{demande}', [DemandeController::class, 'show'])->name('publications.montrer');

Route::middleware('role:structure,operateur,admin')->group(function () {
    Route::get('/publier', [DemandeController::class, 'create'])->name('publications.creer');
    Route::post('/publier', [DemandeController::class, 'store'])->name('publications.store');
    Route::post('/publications/{demande}/cloturer', [DemandeController::class, 'cloturer'])->name('publications.cloturer');
});

// --- Espace donneur / structure ------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/mon-espace', [EspaceController::class, 'index'])->name('espace');

    Route::get('/mes-demandes', function () {
        $donneur = auth()->user()->donneur;

        if (! $donneur) {
            return redirect()->route('espace')->with('erreur', 'Aucun profil donneur associé à ce compte.');
        }

        $demandes = Demande::pourDonneur($donneur)
            ->ouvertes()
            ->with(['structure', 'groupe', 'ville', 'reponses'])
            ->orderByDesc('created_at')
            ->get();

        $mesReponses = $donneur->reponses()->get()->keyBy('demande_id');

        return view('donneur.demandes', compact('demandes', 'mesReponses', 'donneur'));
    })->name('donneur.demandes');
});

Route::post('/publications/{demande}/repondre', [ReponseController::class, 'store'])
    ->middleware(['auth', 'role:donneur'])
    ->name('publications.repondre');

// --- Administration -------------------------------------------------------
Route::middleware('role:admin')->prefix('administration')->group(function () {
    Route::get('/structures', [AdminStructureController::class, 'index'])->name('admin.structures');
    Route::post('/structures/{structure}/valider', [AdminStructureController::class, 'valider'])->name('admin.structures.valider');
    Route::post('/structures/{structure}/suspendre', [AdminStructureController::class, 'suspendre'])->name('admin.structures.suspendre');
});
