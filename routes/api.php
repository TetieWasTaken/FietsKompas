<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PathfindingController;

Route::post('/route', PathfindingController::class)
    ->middleware('throttle:30,1');
