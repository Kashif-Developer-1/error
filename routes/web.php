<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeaneController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome'); 
});

// Route::get('/', function () {
//     return view('home');
// });

Route::get('/home',[HomeController::class,'index']);


Route::get('/form', [FeaneController::class, 'form']);
Route::post('/formstore', [FeaneController::class, 'store'])->name('formstore');

