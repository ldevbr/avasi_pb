<?php

use App\Http\Controllers\ManifestController;
use App\Http\Controllers\ShowMediaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/painel');

Route::get('/manifest.webmanifest', ManifestController::class)->name('manifest');

Route::get('/painel/midia/{media}', ShowMediaController::class)
    ->middleware(['auth', 'signed'])
    ->name('media.show');
