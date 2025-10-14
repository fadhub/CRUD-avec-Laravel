<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pageController;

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
