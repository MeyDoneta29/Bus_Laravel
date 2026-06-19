<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ReceveurController;
use App\Http\Controllers\ChauffeurController;
use App\Http\Controllers\ControlleurController;
use App\Http\Controllers\Auth\AuthenticatedRedirectController;
use App\Http\Controllers\BusController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Point d'entrée principal après la connexion, redirige vers le tableau de bord correct
Route::get('/dashboard', [AuthenticatedRedirectController::class, 'redirect'])
    ->middleware(['auth'])
    ->name('dashboard');

// Admin Routes
    Route::middleware(['auth:sanctum', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Bus routes
    Route::view('/bus','pages.admin.page-bus')->name('bus');
    Route::get('/bus/create', [BusController::class, 'create'])->name('bus-add');
    Route::get('/bus/update/{id}', [BusController::class, 'edit'])->name('bus-update');

    // Lignes routes
    Route::view('/lignes','pages.admin.page-ligne-list')->name('lignes-list');
    Route::view('/lignes/create','pages.admin.page-ligne-add')->name('lignes-add');

    // Autres routes admin
    Route::view('/service','pages.admin.page-service')->name('service');
    Route::view('/employe','pages.admin.page-employe-list')->name('employe-list');
    Route::view('/employe/create','pages.admin.page-employe-add')->name('employe-add');
    Route::get('/employes/update/{id}', [AdminController::class, 'showEmployeUpdateForm'])->name('employe-update');
    Route::get('/employe/card/{id}', [EmployeController::class, 'showCard'])->name('employe-card');
    Route::view('/client','pages.admin.page-client')->name('client');
    Route::view('/finance','pages.admin.page-finance')->name('finance');
});

// Chauffeur Routes
Route::middleware(['auth:sanctum', 'verified', 'role:chauffeur'])->prefix('chauffeur')->name('chauffeur.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboards.chauffeur');
    })->name('dashboard');

    Route::view('/service','pages.chauffeur.page-card')->name('card');
});

// Receveur Routes
Route::middleware(['auth:sanctum', 'verified', 'role:receveur'])->prefix('receveur')->name('receveur.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboards.receveur');
    })->name('dashboard');

    Route::view('/card','pages.receveur.page-card')->name('card');
    Route::view('/facturation','pages.receveur.page-facturation')->name('facturation');
});

// Controlleur Routes
Route::middleware(['auth:sanctum', 'verified', 'role:controlleur'])->prefix('controlleur')->name('controlleur.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboards.controlleur');
    })->name('dashboard');

    Route::view('/card','pages.controlleur.page-card')->name('card');
    Route::view('/infraction','pages.controlleur.page-infraction')->name('infraction');
});

// Client Routes 
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [ClientController::class,'index'])->name('dashboard');
    Route::view('/abonnement','pages.client.page-service')->name('service');
});

