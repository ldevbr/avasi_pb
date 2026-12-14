<?php

use App\Http\Controllers\AutomationCallbackController;
use App\Http\Controllers\ComponentPreviewController;
use App\Http\Controllers\ComponentSnapshotController;
use App\Http\Controllers\ComponentTestPageController;
use App\Http\Controllers\ComponentThumbnailController;
use App\Http\Controllers\ManifestController;
use App\Http\Controllers\OpenMediaController;
use App\Http\Controllers\PagePreviewController;
use App\Http\Controllers\PloiCertificateWebhookController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\ServeSiteController;
use App\Http\Controllers\ShowMediaController;
use App\Http\Controllers\SubmitFormController;
use App\Http\Middleware\VerifyAutomationSignature;
use App\Support\PlatformHosts;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/*
 * Routing by host: the panel (and the kit routes around it) only answers on
 * the panel host; the bare base domain sends visitors to the panel; every
 * other host falls through to the customer site delivery.
 */
Route::domain(PlatformHosts::panelHost())->group(function (): void {
    Route::redirect('/', '/painel');

    Route::get('/manifest.webmanifest', ManifestController::class)->name('manifest');

    Route::get('/painel/midia/{media}', ShowMediaController::class)
        ->middleware(['auth', 'signed'])
        ->name('media.show');

    Route::get('/painel/midia/{media}/abrir', OpenMediaController::class)
        ->middleware('auth')
        ->name('media.open');

    Route::middleware('auth')->group(function (): void {
        Route::get('/painel/editor/{page}/previa', PagePreviewController::class)->name('pages.preview');
        Route::get('/painel/componentes/{component}/previa', ComponentPreviewController::class)
            ->where('component', '[a-z0-9-]+\.[a-z0-9-]+')
            ->name('components.preview');
        Route::get('/painel/componentes/{component}/miniatura/{device}', ComponentThumbnailController::class)
            ->where(['component' => '[a-z0-9-]+\.[a-z0-9-]+', 'device' => 'desktop|mobile'])
            ->name('components.thumbnail');
    });

    /*
     * Neutral preview screenshotted by the component operator: signed links
     * from `components:preview-urls`, without login or session.
     */
    Route::get('/painel/componentes/{component}/previa-neutra', ComponentSnapshotController::class)
        ->where('component', '[a-z0-9-]+\.[a-z0-9-]+')
        ->middleware('signed')
        ->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class])
        ->name('components.snapshot');

    /*
     * Local test page: one or more components (`hero.flex-01,footer.zeus-02`)
     * rendered together on the audit site. Never registered outside local.
     */
    if (app()->isLocal()) {
        Route::get('/teste/componentes/{components}', ComponentTestPageController::class)
            ->where('components', '[a-z0-9-]+\.[a-z0-9-]+(,[a-z0-9-]+\.[a-z0-9-]+)*')
            ->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class])
            ->name('components.test-page');
    }

    /*
     * Ploi calls this signed URL when a tenant certificate is issued. On the
     * panel host (never a customer site), without session, CSRF or `auth`.
     */
    Route::match(['get', 'post'], '/_ploi/certificado/{domain}', PloiCertificateWebhookController::class)
        ->whereNumber('domain')
        ->middleware(['signed', 'throttle:30,1'])
        ->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class])
        ->name('ploi.certificate');

    /*
     * Answers of the automation service (Python): signed with the shared
     * secret, on the panel host, without session or CSRF.
     */
    Route::post('/_automacoes/retorno', AutomationCallbackController::class)
        ->middleware([VerifyAutomationSignature::class, 'throttle:240,1'])
        ->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class])
        ->name('automations.callback');

    Route::middleware('throttle:30,1')->group(function (): void {
        Route::post('/painel/notificacoes-push/inscricao', [PushSubscriptionController::class, 'store'])->name('push-subscriptions.store');
        Route::delete('/painel/notificacoes-push/inscricao', [PushSubscriptionController::class, 'destroy'])->name('push-subscriptions.destroy');
        Route::post('/painel/notificacoes-push/estado', [PushSubscriptionController::class, 'status'])->name('push-subscriptions.status');
    });
});

Route::domain(PlatformHosts::baseDomain())->group(function (): void {
    Route::redirect('/', PlatformHosts::url(PlatformHosts::panelHost(), '/painel'));
});

/*
 * Public form submissions and site delivery: no session, no CSRF (visitors
 * are anonymous and every visit would otherwise create a session row).
 */
Route::post('/_pb/forms/{form}', SubmitFormController::class)
    ->whereNumber('form')
    ->middleware('throttle:pb-forms')
    ->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class])
    ->name('forms.submit');

Route::fallback(ServeSiteController::class)
    ->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class]);
