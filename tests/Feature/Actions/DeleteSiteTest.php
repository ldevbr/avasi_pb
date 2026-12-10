<?php

namespace Tests\Feature\Actions;

use App\Actions\DeleteSite;
use App\Contracts\DomainProvisioner;
use App\Models\Domain;
use App\Models\Site;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DeleteSiteTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_deletes_the_site_and_its_domains_deprovisioning_custom_ones(): void
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);
        $temporary = Domain::factory()->for($site)->temporary()->create();
        $custom = Domain::factory()->for($site)->active()->create();
        $provisioner = $this->spy(DomainProvisioner::class);

        app(DeleteSite::class)->handle($site);

        $this->assertModelMissing($site);
        $this->assertModelMissing($temporary);
        $this->assertModelMissing($custom);
        $provisioner->shouldHaveReceived('deprovision')->once()->withArgs(fn (Domain $domain): bool => $domain->is($custom));
    }
}
