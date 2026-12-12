<?php

namespace App\Providers;

use App\Contracts\CreativeLibrary;
use App\Contracts\DnsResolver;
use App\Contracts\DomainProvisioner;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\PageBuilder\ComponentRegistry;
use App\Policies\PermissionPolicy;
use App\Policies\RolePolicy;
use App\Services\AutomationCreativeLibrary;
use App\Services\NullCreativeLibrary;
use App\Services\NullDomainProvisioner;
use App\Services\PloiClient;
use App\Services\PloiDomainProvisioner;
use App\Services\SystemDnsResolver;
use App\Support\CurrentAccount;
use App\Support\SystemSettingsReader;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(SystemSettingsReader::class);
        $this->app->scoped(CurrentAccount::class);

        $this->app->singleton(ComponentRegistry::class, fn (): ComponentRegistry => new ComponentRegistry(resource_path('views/page-builder/components')));

        $this->app->bind(DnsResolver::class, SystemDnsResolver::class);
        $this->app->bind(PloiClient::class, fn (): PloiClient => PloiClient::fromConfig());

        $this->app->bind(DomainProvisioner::class, fn (): DomainProvisioner => match (config('platform.domain_provisioner')) {
            'null' => new NullDomainProvisioner,
            'ploi' => new PloiDomainProvisioner,
            default => throw new InvalidArgumentException('Unknown domain provisioner ['.config('platform.domain_provisioner').'].'),
        });

        $this->app->bind(CreativeLibrary::class, fn (): CreativeLibrary => match (config('platform.creative_library')) {
            'null' => new NullCreativeLibrary,
            'automations' => $this->app->make(AutomationCreativeLibrary::class),
            default => throw new InvalidArgumentException('Unknown creative library ['.config('platform.creative_library').'].'),
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Anonymous Blade components of the block views: <x-pb::button>.
        Blade::anonymousComponentPath(resource_path('views/page-builder/ui'), 'pb');

        RateLimiter::for('pb-forms', fn (Request $request): Limit => Limit::perMinute(10)->by($request->ip().'|'.$request->route('form')));

        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);

        Gate::before(function (User $user, string $ability): ?bool {
            return $user->hasRole(Role::ADMINISTRATOR) ? true : null;
        });
    }
}
