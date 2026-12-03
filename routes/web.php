<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrganisateurEvenementController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\FavoriController;
use App\Http\Controllers\AvisController;

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Public events: listing and details only
Route::resource('evenements', EvenementController::class)
    ->only(['index', 'show']);

// Registration
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.submit');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Member features
Route::middleware(['auth', 'role:membre'])->group(function () {

    // Event registration
    Route::post('/evenements/{evenement}/inscription', [InscriptionController::class, 'store'])
        ->name('evenements.inscription');

    Route::delete('/evenements/{evenement}/inscription', [InscriptionController::class, 'destroy'])
        ->name('evenements.desinscription');

    // Favorites
    Route::get('/mes-favoris', [FavoriController::class, 'index'])
        ->name('favoris.index');

    Route::post('/evenements/{evenement}/favori', [FavoriController::class, 'store'])
        ->name('evenements.favori');

    Route::delete('/evenements/{evenement}/favori', [FavoriController::class, 'destroy'])
        ->name('evenements.defavori');

    // Reviews
    Route::post('/evenements/{evenement}/avis', [AvisController::class, 'store'])
        ->name('evenements.avis.store');

    Route::put('/evenements/{evenement}/avis', [AvisController::class, 'update'])
        ->name('evenements.avis.update');

    Route::delete('/evenements/{evenement}/avis', [AvisController::class, 'destroy'])
        ->name('evenements.avis.destroy');
});

// Organizer / Admin routes
Route::middleware(['auth', 'role:organisateur'])
    ->prefix('organisateur')
    ->name('organisateur.')
    ->group(function () {

        // Dashboard
        Route::get('/', [OrganisateurEvenementController::class, 'dashboard'])
            ->name('dashboard');

        // User management
        Route::get('/utilisateurs', [AdminUserController::class, 'index'])
            ->name('utilisateurs.index');

        Route::delete('/utilisateurs/{user}', [AdminUserController::class, 'destroy'])
            ->name('utilisateurs.destroy');

        // Event management
        Route::resource('evenements', OrganisateurEvenementController::class)
            ->except(['show']);
    });