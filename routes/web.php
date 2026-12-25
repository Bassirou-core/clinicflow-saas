<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\OrdonnanceController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RendezVousController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => auth()->check() ? redirect()->route('dashboard') : view('accueil'))->name('accueil');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Publique : vérification d'une ordonnance via son QR code
Route::get('/ordonnance/verifier/{code_verification}', [OrdonnanceController::class, 'verifier'])->name('ordonnance.verifier');

Route::middleware('auth')->group(function () {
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
    Route::get('/rendez-vous/{rdv}/consultation', [ConsultationController::class, 'create'])->name('consultation.create');
    Route::post('/rendez-vous/{rdv}/consultation', [ConsultationController::class, 'store'])->name('consultation.store');
});
