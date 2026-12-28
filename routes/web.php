<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');
Route::inertia('/nieuws', 'News')->name('news');
Route::inertia('/routes', 'Routes')->name('routes');
Route::inertia('/over', 'About')->name('about');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
