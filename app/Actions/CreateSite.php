<?php

namespace App\Actions;

use App\Enums\DomainKind;
use App\Enums\DomainRole;
use App\Enums\DomainStatus;
use App\Enums\SiteStatus;
use App\Models\Domain;
use App\Models\Site;
use App\Support\PlatformHosts;
use App\Support\UniqueSlug;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

/**
 * Creates a site in the current account with its temporary domain
 * `{prefix}{8 chars}.{base domain}` (primary, active, never removable) and
 * two empty menus, used by the starter navigation and footer.
 */
class CreateSite
{
    public function __construct(private readonly CreateMenu $createMenu) {}

    /**
     * Random labels tried before giving up on a unique temporary hostname.
     */
    private const int MAX_TEMPORARY_ATTEMPTS = 10;

    public function handle(string $name): Site
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException('A site needs a name.');
        }

        return DB::transaction(function () use ($name): Site {
            $site = Site::query()->create([
                'name' => $name,
                'slug' => UniqueSlug::from($name, 'site', fn (string $slug): bool => Site::query()->where('slug', $slug)->exists()),
                'status' => SiteStatus::Active,
            ]);

            $domain = new Domain([
                'hostname' => $this->temporaryHostname(),
                'kind' => DomainKind::Temporary,
                'role' => DomainRole::Primary,
                'status' => DomainStatus::Active,
                'verified_at' => now(),
            ]);
            $domain->account_id = $site->account_id;
            $site->domains()->save($domain);

            foreach (['menus.defaults.main', 'menus.defaults.footer'] as $menuName) {
                $this->createMenu->handle($site, __($menuName));
            }

            return $site;
        });
    }

    /**
     * A free temporary hostname: lowercase letters and digits, never a
     * reserved or platform host, unique across every account.
     */
    private function temporaryHostname(): string
    {
        $prefix = (string) config('platform.temporary_prefix');
        $reserved = (array) config('platform.reserved_subdomains');

        for ($attempt = 0; $attempt < self::MAX_TEMPORARY_ATTEMPTS; $attempt++) {
            $label = $prefix.Str::lower(Str::random(8));
            $hostname = $label.'.'.PlatformHosts::baseDomain();

            $isFree = ! in_array($label, $reserved, true)
                && ! PlatformHosts::isPlatformHost($hostname)
                && ! Domain::withoutGlobalScope(Domain::ACCOUNT_SCOPE)->where('hostname', $hostname)->exists();

            if ($isFree) {
                return $hostname;
            }
        }

        throw new RuntimeException('Could not generate a unique temporary hostname.');
    }
}
