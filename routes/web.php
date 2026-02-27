<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AnnonceController;


Route::resource('annonce',AnnonceController::class);
Route::get('/annonces/dashboard', [AnnonceController::class, 'dashboard'])->name('annonces.dashboard');
