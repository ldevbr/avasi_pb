<?php

namespace App\Http\Middleware;

use App\Support\AutomationSignature;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Accepts only requests signed by the automation service with the shared
 * secret and a recent timestamp.
 */
class VerifyAutomationSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $valid = AutomationSignature::isValid(
            $request->getContent(),
            $request->header(AutomationSignature::TIMESTAMP_HEADER),
            $request->header(AutomationSignature::SIGNATURE_HEADER),
            (string) config('services.automations.secret'),
        );

        abort_unless($valid, 401);

        return $next($request);
    }
}
