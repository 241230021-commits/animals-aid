<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimalController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::resource('animals', AnimalController::class);

Route::view('/help', 'help')->name('help');

Route::view('/contact', 'contact')->name('contact');

