<?php

namespace App\Http\Middleware;

use App\Support\SystemSettingsReader;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signs out users without `system.access-during-maintenance` while
 * maintenance mode is on.
 */
class EnforceMaintenanceMode
{
    public function __construct(private readonly SystemSettingsReader $settings) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null && $this->settings->maintenanceEnabled() && ! $user->can('system.access-during-maintenance')) {
            Filament::auth()->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->flash('maintenance', true);

            return redirect()->to(Filament::getLoginUrl());
        }

        return $next($request);
    }
}
