<?php

namespace Tests\Feature\Actions;

use App\Actions\MakeDomainPrimary;
use App\Enums\DomainRole;
use App\Models\Domain;
use App\Models\Site;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class MakeDomainPrimaryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_active_domain_becomes_primary_and_the_previous_primary_an_alias(): void
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);
        $temporary = Domain::factory()->for($site)->temporary()->create();
        $custom = Domain::factory()->for($site)->active()->create();

        app(MakeDomainPrimary::class)->handle($custom);

        $this->assertSame(DomainRole::Primary, $custom->refresh()->role);
        $this->assertSame(DomainRole::Alias, $temporary->refresh()->role);
    }

    public function test_rejects_a_domain_that_is_not_active(): void
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);
        $temporary = Domain::factory()->for($site)->temporary()->create();
        $pending = Domain::factory()->for($site)->create();

        try {
            app(MakeDomainPrimary::class)->handle($pending);
            $this->fail('A pending domain should not become primary.');
        } catch (InvalidArgumentException) {
            $this->assertSame(DomainRole::Alias, $pending->refresh()->role);
            $this->assertSame(DomainRole::Primary, $temporary->refresh()->role);
        }
    }
}
