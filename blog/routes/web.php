<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pageController;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/ping', fn() => 'pong');


//Routes nommes avec un controller 
Route::get('/',[pageController::class,'home'])->name('home');
Route::get('/a-propos',[pageController::class,'about'])->name('about');

//sesont des mini-routes
Route::get('/articles',[pageController::class,'articles'])->name('articles.index');
Route::get('/articles{slug}',[pageController::class,'show'])->name('articles.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
Route::get('/', fn() => redirect()->route('articles.index'));
Route::resource('articles', ArticleController::class)->except(['show']);
