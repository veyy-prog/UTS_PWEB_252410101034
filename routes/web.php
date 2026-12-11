<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'login'])->name('login');
Route::post('/login', [PageController::class, 'authenticate'])->name('login.process');

// username dikirim lewat request parameter: /dashboard?username=...
Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
Route::get('/pemira', [PageController::class, 'pengelolaan'])->name('pengelolaan');
Route::get('/profil', [PageController::class, 'profile'])->name('profile');
