<?php

namespace App\Http\Middleware;

use App\Support\SystemSettingsReader;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Answers 404 on the panel password reset routes while the feature is
 * disabled in the system settings.
 *
 * The routes always exist, so the toggle works with a cached route list.
 */
class BlockDisabledPasswordReset
{
    public function __construct(private readonly SystemSettingsReader $settings) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $name = (string) $request->route()?->getName();

        if (preg_match('/^filament\.(painel|admin)\.auth\.password-reset\./', $name) === 1 && ! $this->settings->passwordResetEnabled()) {
            abort(404);
        }

        return $next($request);
    }
}
