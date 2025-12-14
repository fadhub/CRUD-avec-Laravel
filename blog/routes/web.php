<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;

// Public routes
Route::get('/ping', fn() => 'pong');

// Page routes (pages statiques)
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/a-propos', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Article routes
Route::prefix('articles')->group(function () {
    // Route d'affichage de la liste des articles (publique)
    Route::get('/', [ArticleController::class, 'index'])->name('articles.index');
    
    // Routes protégées par authentification
    Route::middleware(['auth'])->group(function () {
        // Création d'article
        Route::get('/create', [ArticleController::class, 'create'])
            ->name('articles.create');
            
        Route::post('/', [ArticleController::class, 'store'])
            ->name('articles.store');
            
        // Édition et suppression (vérification des autorisations dans le contrôleur)
        Route::get('/{article}/edit', [ArticleController::class, 'edit'])
            ->name('articles.edit');
            
        Route::put('/{article}', [ArticleController::class, 'update'])
            ->name('articles.update');
            
        Route::delete('/{article}', [ArticleController::class, 'destroy'])
            ->name('articles.destroy');
    });
    
    // Route d'affichage d'un article (publique) - DOIT être après les routes wildcard
    Route::get('/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
});

// Auth routes
Auth::routes();

// Profile route
Route::get('/profile', [\App\Http\Controllers\HomeController::class, 'index'])->name('profile.show');
Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});
// Home route (after login)
Route::get('/home', [HomeController::class, 'index'])->name('home');
