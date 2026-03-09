<?php

/**
 * Fichier des routes web de l'application Gestion Planning.
 * Définit toutes les URLs accessibles depuis le navigateur.
 */

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Employe\DashboardController as EmployeDashboardController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Page d'accueil : redirection vers login ou vers le bon dashboard selon le rôle
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('employe.dashboard');
    }
    return redirect()->route('login');
});

// --- Authentification : réservé aux visiteurs non connectés (middleware guest) ---
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// --- Tableau de bord administrateur (authentifié + rôle admin) ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
});

// --- Tableau de bord employé (authentifié + rôle employé) ---
Route::middleware(['auth', 'employe'])->prefix('employe')->name('employe.')->group(function (): void {
    Route::get('/dashboard', EmployeDashboardController::class)->name('dashboard');
});

// Page "Mon planning" : l'employé voit uniquement ses plannings
Route::get('/mon-planning', [PlanningController::class, 'myPlanning'])->name('mon-planning')->middleware(['auth', 'employe']);

// --- CRUD Équipes : réservé aux admins ---
Route::middleware(['auth', 'admin'])->prefix('teams')->name('teams.')->group(function (): void {
    Route::get('/', [TeamController::class, 'index'])->name('index');
    Route::get('/create', [TeamController::class, 'create'])->name('create');
    Route::post('/', [TeamController::class, 'store'])->name('store');
    Route::get('/{team}/edit', [TeamController::class, 'edit'])->name('edit');
    Route::put('/{team}', [TeamController::class, 'update'])->name('update');
    Route::delete('/{team}', [TeamController::class, 'destroy'])->name('destroy');
});

// --- CRUD Utilisateurs : réservé aux admins ---
Route::middleware(['auth', 'admin'])->prefix('users')->name('users.')->group(function (): void {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
});

// --- CRUD Plannings : réservé aux admins ---
Route::middleware(['auth', 'admin'])->prefix('plannings')->name('plannings.')->group(function (): void {
    Route::get('/', [PlanningController::class, 'index'])->name('index');
    Route::get('/create', [PlanningController::class, 'create'])->name('create');
    Route::post('/', [PlanningController::class, 'store'])->name('store');
    Route::get('/{planning}/edit', [PlanningController::class, 'edit'])->name('edit');
    Route::put('/{planning}', [PlanningController::class, 'update'])->name('update');
    Route::delete('/{planning}', [PlanningController::class, 'destroy'])->name('destroy');
});
