<?php

namespace App\Http\Middleware;

use App\Support\SystemSettingsReader;
use Closure;
use Filament\Support\Facades\FilamentTimezone;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the system settings to the current request: interface language,
 * display timezone of the panel and the e-mail sender.
 *
 * `app.timezone` is never touched, so dates keep being stored in UTC.
 */
class ApplySystemSettings
{
    public function __construct(private readonly SystemSettingsReader $settings) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->settings->locale();

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        FilamentTimezone::set($this->settings->timezone());

        config([
            'mail.from.address' => $this->settings->mailFromAddress(),
            'mail.from.name' => $this->settings->mailFromName(),
        ]);

        return $next($request);
    }
}
