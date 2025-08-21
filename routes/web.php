<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoController;

Route::get('/', [PhotoController::class, 'index']);

Route::get('/upload', [PhotoController::class, 'store']);

