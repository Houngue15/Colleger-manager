<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\EmploiTempsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\TrimestreController;
use App\Http\Controllers\ComptabiliteController;
use App\Http\Controllers\SalaireController;
use App\Http\Controllers\AnneeScolaireController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\ImportExportController;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/auth.php';

Route::middleware('auth')->group(function () {

    // ── Tableau de bord ───────────────────────────────────────────────────────
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── Profil ────────────────────────────────────────────────────────────────
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // =========================================================================
    // RÈGLE : routes statiques (/create) TOUJOURS avant les routes avec {param}
    // =========================================================================

    // ── Élèves ────────────────────────────────────────────────────────────────
    Route::get('eleves/create', [EleveController::class, 'create'])->name('eleves.create');
    Route::post('eleves',       [EleveController::class, 'store'])->name('eleves.store');
    Route::get('eleves',        [EleveController::class, 'index'])->name('eleves.index');
    Route::get('eleves/{eleve}',            [EleveController::class, 'show'])->name('eleves.show');
    Route::get('eleves/{eleve}/edit',       [EleveController::class, 'edit'])->name('eleves.edit');
    Route::put('eleves/{eleve}',            [EleveController::class, 'update'])->name('eleves.update');
    Route::delete('eleves/{eleve}',         [EleveController::class, 'destroy'])->name('eleves.destroy');

    // ── Inscriptions ──────────────────────────────────────────────────────────
    Route::middleware('role:Admin,Manager')->group(function () {
        Route::post('inscriptions/masse', [InscriptionController::class, 'storeMasse'])->name('inscriptions.storeMasse');
        Route::resource('inscriptions', InscriptionController::class);
    });

    // ── Professeurs ───────────────────────────────────────────────────────────
    Route::get('professeurs/create',            [ProfesseurController::class, 'create'])->name('professeurs.create')->middleware('role:Admin,Censeur');
    Route::post('professeurs',                  [ProfesseurController::class, 'store'])->name('professeurs.store')->middleware('role:Admin,Censeur');
    Route::get('professeurs',                   [ProfesseurController::class, 'index'])->name('professeurs.index');
    Route::get('professeurs/{professeur}',      [ProfesseurController::class, 'show'])->name('professeurs.show');
    Route::get('professeurs/{professeur}/edit', [ProfesseurController::class, 'edit'])->name('professeurs.edit')->middleware('role:Admin,Censeur');
    Route::put('professeurs/{professeur}',      [ProfesseurController::class, 'update'])->name('professeurs.update')->middleware('role:Admin,Censeur');
    Route::delete('professeurs/{professeur}',   [ProfesseurController::class, 'destroy'])->name('professeurs.destroy')->middleware('role:Admin,Censeur');

    // ── Matières ──────────────────────────────────────────────────────────────
    Route::middleware('role:Admin')->group(function () {
        Route::resource('matieres', MatiereController::class)->except(['show']);
    });

    // ── Évaluations ───────────────────────────────────────────────────────────
    Route::get('evaluations/create',                [EvaluationController::class, 'create'])->name('evaluations.create')->middleware('role:Admin,Manager,Censeur');
    Route::post('evaluations',                      [EvaluationController::class, 'store'])->name('evaluations.store')->middleware('role:Admin,Manager,Censeur');
    Route::get('evaluations',                       [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::get('evaluations/{evaluation}',          [EvaluationController::class, 'show'])->name('evaluations.show');
    Route::get('evaluations/{evaluation}/edit',     [EvaluationController::class, 'edit'])->name('evaluations.edit')->middleware('role:Admin,Manager,Censeur');
    Route::put('evaluations/{evaluation}',          [EvaluationController::class, 'update'])->name('evaluations.update')->middleware('role:Admin,Manager,Censeur');
    Route::delete('evaluations/{evaluation}',       [EvaluationController::class, 'destroy'])->name('evaluations.destroy')->middleware('role:Admin,Manager,Censeur');

    // ── Notes ─────────────────────────────────────────────────────────────────
    // IMPORTANT : /saisie et /releve avant /{note}
    Route::get('notes/saisie/{evaluation}',         [NoteController::class, 'saisie'])->name('notes.saisie')->middleware('role:Admin,Manager,Censeur');
    Route::post('notes/enregistrer/{evaluation}',   [NoteController::class, 'enregistrer'])->name('notes.enregistrer')->middleware('role:Admin,Manager,Censeur');
    Route::get('notes/releve/{eleve}',              [NoteController::class, 'releve'])->name('notes.releve');
    Route::get('notes',                             [NoteController::class, 'index'])->name('notes.index');
    Route::delete('notes/{note}',                   [NoteController::class, 'destroy'])->name('notes.destroy')->middleware('role:Admin,Manager,Censeur');

    // ── Emploi du temps ───────────────────────────────────────────────────────
    Route::get('emplois-temps/create',              [EmploiTempsController::class, 'create'])->name('emplois-temps.create')->middleware('role:Admin,Censeur');
    Route::post('emplois-temps',                    [EmploiTempsController::class, 'store'])->name('emplois-temps.store')->middleware('role:Admin,Censeur');
    Route::get('emplois-temps',                     [EmploiTempsController::class, 'index'])->name('emplois-temps.index');
    Route::get('emplois-temps/{emploisTemp}/edit',  [EmploiTempsController::class, 'edit'])->name('emplois-temps.edit')->middleware('role:Admin,Censeur');
    Route::put('emplois-temps/{emploisTemp}',       [EmploiTempsController::class, 'update'])->name('emplois-temps.update')->middleware('role:Admin,Censeur');
    Route::delete('emplois-temps/{emploisTemp}',    [EmploiTempsController::class, 'destroy'])->name('emplois-temps.destroy')->middleware('role:Admin,Censeur');

    // ── Années scolaires ──────────────────────────────────────────────────────
    Route::middleware('role:Admin')->group(function () {
        Route::get('annees-scolaires/create',                   [AnneeScolaireController::class, 'create'])->name('annees-scolaires.create');
        Route::post('annees-scolaires',                         [AnneeScolaireController::class, 'store'])->name('annees-scolaires.store');
        Route::get('annees-scolaires',                          [AnneeScolaireController::class, 'index'])->name('annees-scolaires.index');
        Route::get('annees-scolaires/{anneesScolaire}/edit',    [AnneeScolaireController::class, 'edit'])->name('annees-scolaires.edit');
        Route::put('annees-scolaires/{anneesScolaire}',         [AnneeScolaireController::class, 'update'])->name('annees-scolaires.update');
        Route::delete('annees-scolaires/{anneesScolaire}',      [AnneeScolaireController::class, 'destroy'])->name('annees-scolaires.destroy');
        Route::post('annees-scolaires/{anneesScolaire}/activer',[AnneeScolaireController::class, 'activer'])->name('annees-scolaires.activer');
    });

    // ── Bulletins PDF ─────────────────────────────────────────────────────────
    Route::get('bulletins',                                             [BulletinController::class, 'index'])->name('bulletins.index');
    Route::get('bulletins/apercu/{eleve}/trimestre/{trimestre}',        [BulletinController::class, 'apercu'])->name('bulletins.apercu');
    Route::get('bulletins/telecharger/{eleve}/trimestre/{trimestre}',   [BulletinController::class, 'telecharger'])->name('bulletins.telecharger');
    Route::get('bulletins/classe/{classe}/trimestre/{trimestre}',       [BulletinController::class, 'telechargerClasse'])->name('bulletins.classe');

    // ── Import / Export Excel ─────────────────────────────────────────────────
    Route::get('imports-exports',               function () { return view('imports-exports.index'); })->name('imports-exports.index');
    Route::get('exports/eleves',                [ImportExportController::class, 'exporterEleves'])->name('exports.eleves');
    Route::get('exports/professeurs',           [ImportExportController::class, 'exporterProfesseurs'])->name('exports.professeurs');
    Route::get('imports/modele-eleves',         [ImportExportController::class, 'modeleEleves'])->name('imports.modele-eleves');
    Route::get('imports/modele-professeurs',    [ImportExportController::class, 'modeleProfesseurs'])->name('imports.modele-professeurs');
    Route::middleware('role:Admin,Manager')->group(function () {
        Route::post('imports/eleves',       [ImportExportController::class, 'importerEleves'])->name('imports.eleves');
        Route::post('imports/professeurs',  [ImportExportController::class, 'importerProfesseurs'])->name('imports.professeurs');
    });

    // ── Notes par trimestre ──────────────────────────────────────────────────────
    Route::get('trimestres/notes', [TrimestreController::class, 'notes'])->name('trimestres.notes');

    // ── Performances ──────────────────────────────────────────────────────────
    Route::prefix('performances')->name('performances.')->group(function () {
        Route::get('/',                    [PerformanceController::class, 'index'])->name('index');
        Route::get('/annee',               [PerformanceController::class, 'parAnnee'])->name('par-annee');
        Route::get('/classe/{classe}',     [PerformanceController::class, 'parClasse'])->name('par-classe');
    });

    // ── Comptabilité ──────────────────────────────────────────────────────────────
    Route::middleware('role:Admin,Manager')->group(function () {
        Route::get('comptabilite',                              [ComptabiliteController::class, 'index'])->name('compta.index');
        Route::get('comptabilite/nouvelle',                     [ComptabiliteController::class, 'createContribution'])->name('compta.create');
        Route::post('comptabilite',                             [ComptabiliteController::class, 'storeContribution'])->name('compta.store');
        Route::get('comptabilite/{contribution}',               [ComptabiliteController::class, 'show'])->name('compta.show');
        Route::post('comptabilite/{contribution}/paiement',     [ComptabiliteController::class, 'storePaiement'])->name('compta.paiement.store');
        Route::delete('comptabilite/paiement/{paiement}',       [ComptabiliteController::class, 'destroyPaiement'])->name('compta.paiement.destroy');
        Route::get('comptabilite/recu/{paiement}',              [ComptabiliteController::class, 'recu'])->name('compta.recu');
        Route::get('comptabilite/types',                        [ComptabiliteController::class, 'types'])->name('compta.types');
        Route::post('comptabilite/types',                       [ComptabiliteController::class, 'storeType'])->name('compta.types.store');
        Route::delete('comptabilite/types/{type}',              [ComptabiliteController::class, 'destroyType'])->name('compta.types.destroy');
    });

    // ── Salaires professeurs ──────────────────────────────────────────────────────
    Route::middleware('role:Admin,Manager')->group(function () {
        Route::get('salaires',                              [SalaireController::class, 'index'])->name('salaires.index');
        Route::get('salaires/create',                       [SalaireController::class, 'create'])->name('salaires.create');
        Route::post('salaires',                             [SalaireController::class, 'store'])->name('salaires.store');
        Route::get('salaires/{salaire}',                    [SalaireController::class, 'show'])->name('salaires.show');
        Route::get('salaires/{salaire}/edit',               [SalaireController::class, 'edit'])->name('salaires.edit');
        Route::put('salaires/{salaire}',                    [SalaireController::class, 'update'])->name('salaires.update');
        Route::post('salaires/{salaire}/versement',         [SalaireController::class, 'storeVersement'])->name('salaires.versement.store');
        Route::delete('salaires/versement/{versement}',     [SalaireController::class, 'destroyVersement'])->name('salaires.versement.destroy');
        Route::get('salaires/fiche-paie/{versement}',       [SalaireController::class, 'fichePaie'])->name('salaires.fiche-paie');
    });

    // ── Utilisateurs (Admin uniquement) ───────────────────────────────────────
    Route::middleware('role:Admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // ── API interne : recherche élèves (pour bulletins) ───────────────────────
    Route::get('api/eleves/search', function (\Illuminate\Http\Request $request) {
        $q = $request->get('q', '');
        return \App\Models\Eleve::where('nom_eleve', 'like', "%{$q}%")
            ->orWhere('prenom_eleve', 'like', "%{$q}%")
            ->orWhere('matricule', 'like', "%{$q}%")
            ->select('eleve_id', 'nom_eleve', 'prenom_eleve', 'matricule')
            ->limit(10)
            ->get()
            ->map(fn($e) => array_merge($e->toArray(), ['nom_complet' => $e->nom_complet]));
    })->name('api.eleves.search');

});