<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\FormationController;
use App\Http\Controllers\Admin\ActualiteController;
use App\Http\Controllers\ProfileController;

// Routes publiques
Route::get('/', [PageController::class, 'accueil'])->name('accueil');
Route::get('/a-propos', [PageController::class, 'apropos'])->name('apropos');
Route::get('/formations', [PageController::class, 'formations'])->name('formations');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'envoyerContact'])->name('contact.envoyer');

// Routes admin (CRUD formations et actualités)
// Route::prefix('admin')->name('admin.')->group(function () {
//     Route::resource('formations', FormationController::class);
//     Route::resource('actualites', ActualiteController::class);
// });
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('formations', FormationController::class);
    Route::resource('actualites', ActualiteController::class);
});

// Routes générées par Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';