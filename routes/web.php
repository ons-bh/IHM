<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Offres d'emploi (on les développe à la prochaine étape)
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{offre}', [JobController::class, 'show'])->name('jobs.show');

// Placeholder auth (Phase 2 — à venir)
Route::get('/login', fn() => redirect('/'))->name('login');
Route::get('/register', fn() => redirect('/'))->name('register');