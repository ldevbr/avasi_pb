<?php

namespace Tests\Feature\Actions;

use App\Actions\CreateSite;
use App\Enums\DomainKind;
use App\Enums\DomainRole;
use App\Enums\DomainStatus;
use App\Enums\SiteStatus;
use App\Models\Account;
use App\Models\Domain;
use App\Models\Site;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CreateSiteTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function tearDown(): void
    {
        Str::createRandomStringsNormally();

        parent::tearDown();
    }

    public function test_creates_an_active_site_with_a_primary_temporary_domain_in_the_current_account(): void
    {
        $account = Account::factory()->create();
        app(CurrentAccount::class)->set($account);
        Str::createRandomStringsUsingSequence(['K7F3X9Q2']);

        $site = app(CreateSite::class)->handle('Loja da Ana');

        $this->assertSame($account->id, $site->account_id);
        $this->assertSame('loja-da-ana', $site->slug);
        $this->assertSame(SiteStatus::Active, $site->status);

        $domain = $site->domains()->sole();
        $this->assertSame('temp-k7f3x9q2.avasi.test', $domain->hostname);
        $this->assertSame($account->id, $domain->account_id);
        $this->assertSame(DomainKind::Temporary, $domain->kind);
        $this->assertSame(DomainRole::Primary, $domain->role);
        $this->assertSame(DomainStatus::Active, $domain->status);
    }

    public function test_temporary_hostname_skips_one_already_taken_by_another_account(): void
    {
        Domain::factory()->temporary()->create(['hostname' => 'temp-aaaaaaaa.avasi.test']);
        app(CurrentAccount::class)->set(Account::factory()->create());
        Str::createRandomStringsUsingSequence(['aaaaaaaa', 'bbbbbbbb']);

        $site = app(CreateSite::class)->handle('Loja');

        $this->assertSame('temp-bbbbbbbb.avasi.test', $site->domains()->sole()->hostname);
    }

    public function test_temporary_hostname_skips_reserved_names(): void
    {
        config(['platform.reserved_subdomains' => ['temp-reserved']]);
        app(CurrentAccount::class)->set(Account::factory()->create());
        Str::createRandomStringsUsingSequence(['RESERVED', 'cccccccc']);

        $site = app(CreateSite::class)->handle('Loja');

        $this->assertSame('temp-cccccccc.avasi.test', $site->domains()->sole()->hostname);
    }

    public function test_slug_is_unique_within_the_account_only(): void
    {
        $account = Account::factory()->create();
        Site::factory()->for($account)->create(['slug' => 'loja']);
        Site::factory()->create(['slug' => 'oferta']);
        app(CurrentAccount::class)->set($account);

        $first = app(CreateSite::class)->handle('Loja');
        $second = app(CreateSite::class)->handle('Oferta');

        $this->assertSame('loja-2', $first->slug);
        $this->assertSame('oferta', $second->slug);
    }
}
