<?php

use App\Http\Controllers\ManifestController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/painel');

Route::get('/manifest.webmanifest', ManifestController::class)->name('manifest');
