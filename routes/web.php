<?php

use App\Http\Controllers\AbonnementController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\CorrectionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\InscriptionCliniqueController;
use App\Http\Controllers\InscriptionPatientController;
use App\Http\Controllers\MotDePasseController;
use App\Http\Controllers\OrdonnanceController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\FileAttenteController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\UrgenceController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => auth()->check() ? redirect()->route('dashboard') : view('accueil'))->name('accueil');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('/inscription', [InscriptionPatientController::class, 'create'])->name('patient.inscription');
    Route::post('/inscription', [InscriptionPatientController::class, 'store'])->middleware('throttle:5,1')->name('patient.inscription.store');
    Route::get('/mot-de-passe-oublie', [MotDePasseController::class, 'demande'])->name('password.request');
    Route::post('/mot-de-passe-oublie', [MotDePasseController::class, 'envoyer'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reinitialiser/{token}', [MotDePasseController::class, 'formulaire'])->name('password.reset');
    Route::post('/reinitialiser', [MotDePasseController::class, 'reinitialiser'])->middleware('throttle:5,1')->name('password.update');
    Route::get('/inscription-clinique', [InscriptionCliniqueController::class, 'create'])->name('clinique.inscription');
    Route::post('/inscription-clinique', [InscriptionCliniqueController::class, 'store'])->middleware('throttle:5,1')->name('clinique.inscription.store');
});

// Publique : la pharmacie signale qu'elle a servi l'ordonnance
Route::post('/ordonnance/verifier/{code_verification}/servie', [OrdonnanceController::class, 'servir'])->middleware('throttle:5,1')->name('ordonnance.servir');

// Publiques, protégées par une adresse secrète
Route::get('/salle/{jeton}', [FileAttenteController::class, 'salle'])->middleware('throttle:60,1')->name('salle');
Route::get('/urgence/{jeton}', [UrgenceController::class, 'voir'])->middleware('throttle:30,1')->name('urgence.voir');

// Publique : vérification d'une ordonnance via son QR code
Route::get('/ordonnance/verifier/{code_verification}', [OrdonnanceController::class, 'verifier'])->name('ordonnance.verifier');

Route::middleware('auth')->group(function () {
    Route::get('/notifications', function () {
        return response()->json(['total' => \App\Support\Notifications::total(auth()->user())]);
    })->middleware('throttle:30,1')->name('notifications');
    Route::get('/file-attente', [FileAttenteController::class, 'index'])->name('file.index');
    Route::post('/rendez-vous/{rdv}/arrivee', [FileAttenteController::class, 'arriver'])->name('file.arriver');
    Route::post('/rendez-vous/{rdv}/appel', [FileAttenteController::class, 'appeler'])->name('file.appeler');
    Route::get('/carte-urgence', [UrgenceController::class, 'edit'])->name('urgence.edit');
    Route::post('/carte-urgence', [UrgenceController::class, 'activer'])->name('urgence.activer');
    Route::delete('/carte-urgence', [UrgenceController::class, 'desactiver'])->name('urgence.desactiver');
    Route::get('/statistiques', [StatistiqueController::class, 'index'])->name('statistiques');
    Route::get('/mot-de-passe', [MotDePasseController::class, 'edit'])->name('motdepasse.edit');
    Route::patch('/mot-de-passe', [MotDePasseController::class, 'update'])->middleware('throttle:5,1')->name('motdepasse.update');
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda');
    Route::patch('/agenda/horaires', [AgendaController::class, 'horaires'])->name('agenda.horaires');
    Route::get('/consultations/{consultation}/correction', [CorrectionController::class, 'edit'])->name('consultation.edit');
    Route::patch('/consultations/{consultation}/correction', [CorrectionController::class, 'update'])->name('consultation.update');
    Route::patch('/factures/{facture}/annuler-encaissement', [CorrectionController::class, 'annulerEncaissement'])->name('facture.annuler');
    Route::get('/equipe', [EquipeController::class, 'index'])->name('equipe.index');
    Route::post('/equipe', [EquipeController::class, 'store'])->name('equipe.store');
    Route::patch('/equipe/{membre}', [EquipeController::class, 'basculer'])->name('equipe.basculer');
    Route::get('/abonnement', [AbonnementController::class, 'index'])->name('abonnement.index');
    Route::post('/abonnement', [AbonnementController::class, 'store'])->name('abonnement.store');
    Route::patch('/abonnement/paiements/{paiement}', [AbonnementController::class, 'traiter'])->name('abonnement.traiter');
    Route::get('/patients', [PatientController::class, 'index'])->name('patient.index');
    Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patient.show');
    Route::patch('/patients/{patient}', [PatientController::class, 'update'])->name('patient.update');
    Route::get('/factures/{facture}', [FactureController::class, 'show'])->name('facture.show');
    Route::patch('/factures/{facture}/encaisser', [FactureController::class, 'encaisser'])->name('facture.encaisser');
    Route::get('/ordonnances/{ordonnance}/pdf', [OrdonnanceController::class, 'pdf'])->name('ordonnance.pdf');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/rendez-vous/nouveau', [RendezVousController::class, 'create'])->name('rdv.create');
    Route::post('/rendez-vous', [RendezVousController::class, 'store'])->name('rdv.store');
    Route::patch('/rendez-vous/{rdv}/statut', [RendezVousController::class, 'updateStatut'])->name('rdv.statut');
    Route::post('/rendez-vous/{rdv}/rappel', [RendezVousController::class, 'rappel'])->name('rdv.rappel');
    Route::get('/rendez-vous/{rdv}/consultation', [ConsultationController::class, 'create'])->name('consultation.create');
    Route::post('/rendez-vous/{rdv}/consultation', [ConsultationController::class, 'store'])->name('consultation.store');
});
