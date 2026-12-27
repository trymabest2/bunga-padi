<?php

use App\Http\Controllers\WeddingFaqController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/services', 'home')->name('services');
Route::post('/wedding-faq', WeddingFaqController::class)
    ->middleware('throttle:10,1')
    ->name('wedding-faq');
