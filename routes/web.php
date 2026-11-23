<?php

use App\Http\Controllers\ManifestController;
use App\Http\Controllers\OpenMediaController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\ShowMediaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/painel');

Route::get('/manifest.webmanifest', ManifestController::class)->name('manifest');

Route::get('/painel/midia/{media}', ShowMediaController::class)
    ->middleware(['auth', 'signed'])
    ->name('media.show');

Route::get('/painel/midia/{media}/abrir', OpenMediaController::class)
    ->middleware('auth')
    ->name('media.open');

Route::middleware('throttle:30,1')->group(function (): void {
    Route::post('/painel/notificacoes-push/inscricao', [PushSubscriptionController::class, 'store'])->name('push-subscriptions.store');
    Route::delete('/painel/notificacoes-push/inscricao', [PushSubscriptionController::class, 'destroy'])->name('push-subscriptions.destroy');
    Route::post('/painel/notificacoes-push/estado', [PushSubscriptionController::class, 'status'])->name('push-subscriptions.status');
});
