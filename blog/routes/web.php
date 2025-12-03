<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;

// Public routes
Route::get('/ping', fn() => 'pong');

// Page routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/a-propos', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Article routes
Route::prefix('articles')->group(function () {
    // Public routes
    Route::get('/', [PageController::class, 'articles'])->name('articles.index');
    Route::get('/{slug}', [PageController::class, 'show'])->name('articles.show');
    
    // CRUD operations using ArticleController
    Route::get('/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/{id}/edit', [PageController::class, 'edit'])->name('articles.edit');
    Route::put('/{id}', [PageController::class, 'update'])->name('articles.update');
    Route::delete('/{id}', [PageController::class, 'destroy'])->name('articles.destroy');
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
