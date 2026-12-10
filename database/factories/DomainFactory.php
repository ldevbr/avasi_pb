<?php

namespace Database\Factories;

use App\Enums\DomainKind;
use App\Enums\DomainRole;
use App\Enums\DomainStatus;
use App\Models\Domain;
use App\Models\Site;
use App\Support\PlatformHosts;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * A custom alias domain, pending verification, unless a state says otherwise.
 * The account always follows the site.
 *
 * @extends Factory<Domain>
 */
class DomainFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'site_id' => Site::factory(),
            'account_id' => fn (array $attributes) => Site::withoutGlobalScope(Site::ACCOUNT_SCOPE)
                ->whereKey($attributes['site_id'])
                ->value('account_id'),
            'hostname' => fake()->unique()->domainWord().'-'.fake()->unique()->numberBetween(1, 99_999_999).'.example.com',
            'kind' => DomainKind::Custom,
            'role' => DomainRole::Alias,
            'status' => DomainStatus::Pending,
        ];
    }

    /**
     * The site's temporary `temp-*` subdomain: primary and active.
     */
    public function temporary(): static
    {
        return $this->state(fn (array $attributes) => [
            'hostname' => config('platform.temporary_prefix').fake()->unique()->regexify('[a-z0-9]{8}').'.'.PlatformHosts::baseDomain(),
            'kind' => DomainKind::Temporary,
            'role' => DomainRole::Primary,
            'status' => DomainStatus::Active,
        ]);
    }

    public function primary(): static
    {
        return $this->state(fn (array $attributes) => ['role' => DomainRole::Primary]);
    }

    public function redirect(): static
    {
        return $this->state(fn (array $attributes) => ['role' => DomainRole::Redirect]);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DomainStatus::Active,
            'verified_at' => now(),
        ]);
    }

    public function failing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DomainStatus::Failing,
            'last_error' => 'dns_not_pointing',
        ]);
    }
}
