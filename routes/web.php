<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Formateur;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ─── Page Publique ─────────────────────────────────────────────
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/groupes', [PublicController::class, 'getGroupes'])->name('groupes.by.filiere');
Route::get('/modules', [PublicController::class, 'getModules'])->name('modules.by.filiere');
Route::get('/export/pdf', [PublicController::class, 'exportPdf'])->name('public.export.pdf');

// ─── Auth (Breeze) ──────────────────────────────────────────────
require __DIR__ . '/auth.php';

// ─── Redirection post-login ─────────────────────────────────────
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin())
        return redirect()->route('admin.dashboard');
    if ($user->isFormateur())
        return redirect()->route('formateur.dashboard');
    return redirect()->route('home');
})->middleware('auth')->name('dashboard');

// ─── Admin ──────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Filières
    Route::resource('filieres', Admin\FiliereController::class)->except(['show']);

    // Groupes
    Route::resource('groupes', Admin\GroupeController::class)->except(['show']);

    // Formateurs
    Route::resource('formateurs', Admin\FormateurController::class)->except(['show']);

    // Salles
    Route::resource('salles', Admin\SalleController::class)->except(['show']);

    // Séances
    Route::get('/seances', [Admin\SeanceController::class, 'index'])->name('seances.index');
    Route::get('/seances/create', [Admin\SeanceController::class, 'create'])->name('seances.create');
    Route::post('/seances', [Admin\SeanceController::class, 'store'])->name('seances.store');
    Route::patch('/seances/{seance}/move', [Admin\SeanceController::class, 'move'])->name('seances.move');
    Route::get('/seances/{seance}', [Admin\SeanceController::class, 'show'])->name('seances.show');
    Route::put('/seances/{seance}', [Admin\SeanceController::class, 'update'])->name('seances.update');
    Route::delete('/seances/{seance}', [Admin\SeanceController::class, 'destroy'])->name('seances.destroy');
    Route::get('/seances/export', [Admin\SeanceController::class, 'exportPdf'])->name('seances.export');
});

// ─── Formateur ──────────────────────────────────────────────────
Route::prefix('formateur')->name('formateur.')->middleware(['auth', 'role:formateur'])->group(function () {
    Route::get('/dashboard', [Formateur\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/recherche', [Formateur\DashboardController::class, 'recherche'])->name('recherche');
    Route::get('/profil', [Formateur\DashboardController::class, 'profil'])->name('profil');
    Route::put('/profil', [Formateur\DashboardController::class, 'updateProfil'])->name('profil.update');
    Route::get('/export/pdf', [Formateur\DashboardController::class, 'exportPdf'])->name('export');
});
