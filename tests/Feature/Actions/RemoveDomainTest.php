<?php

namespace Tests\Feature\Actions;

use App\Actions\RemoveDomain;
use App\Contracts\DomainProvisioner;
use App\Enums\DomainRole;
use App\Models\Domain;
use App\Models\Site;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use InvalidArgumentException;
use Mockery\MockInterface;
use Tests\TestCase;

class RemoveDomainTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function site(): Site
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);

        return $site;
    }

    public function test_removes_and_deprovisions_a_custom_domain(): void
    {
        $site = $this->site();
        $custom = Domain::factory()->for($site)->active()->create();
        $provisioner = $this->spy(DomainProvisioner::class);

        app(RemoveDomain::class)->handle($custom);

        $this->assertModelMissing($custom);
        $provisioner->shouldHaveReceived('deprovision')->once()->withArgs(fn (Domain $domain): bool => $domain->is($custom));
    }

    public function test_removing_the_primary_domain_makes_the_temporary_one_primary_again(): void
    {
        $site = $this->site();
        $temporary = Domain::factory()->for($site)->temporary()->create(['role' => DomainRole::Alias]);
        $custom = Domain::factory()->for($site)->active()->primary()->create();

        app(RemoveDomain::class)->handle($custom);

        $this->assertSame(DomainRole::Primary, $temporary->refresh()->role);
    }

    public function test_temporary_domain_cannot_be_removed(): void
    {
        $site = $this->site();
        $temporary = Domain::factory()->for($site)->temporary()->create();
        $this->mock(DomainProvisioner::class, fn (MockInterface $mock) => $mock->shouldNotReceive('deprovision'));

        try {
            app(RemoveDomain::class)->handle($temporary);
            $this->fail('The temporary domain should not be removable.');
        } catch (InvalidArgumentException) {
            $this->assertModelExists($temporary);
        }
    }
}
