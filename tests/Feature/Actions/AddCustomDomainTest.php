<?php

namespace Tests\Feature\Actions;

use App\Actions\AddCustomDomain;
use App\Enums\DomainKind;
use App\Enums\DomainRole;
use App\Enums\DomainStatus;
use App\Models\Domain;
use App\Models\Site;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AddCustomDomainTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function siteInCurrentAccount(): Site
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);

        return $site;
    }

    public function test_adds_a_normalized_pending_alias_to_the_site(): void
    {
        $site = $this->siteInCurrentAccount();

        $domain = app(AddCustomDomain::class)->handle($site, 'https://WWW.Loja-Ana.com.br/');

        $this->assertSame('www.loja-ana.com.br', $domain->hostname);
        $this->assertSame($site->id, $domain->site_id);
        $this->assertSame($site->account_id, $domain->account_id);
        $this->assertSame(DomainKind::Custom, $domain->kind);
        $this->assertSame(DomainRole::Alias, $domain->role);
        $this->assertSame(DomainStatus::Pending, $domain->status);
    }

    public function test_adds_a_redirect_domain(): void
    {
        $site = $this->siteInCurrentAccount();

        $domain = app(AddCustomDomain::class)->handle($site, 'loja-ana.com', DomainRole::Redirect);

        $this->assertSame(DomainRole::Redirect, $domain->role);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function rejectedHostnames(): array
    {
        return [
            'invalid format' => ['minha loja', 'domains.validation.invalid'],
            'ip address' => ['203.0.113.10', 'domains.validation.invalid'],
            'base domain' => ['avasi.test', 'domains.validation.platform'],
            'subdomain of the base domain' => ['loja.avasi.test', 'domains.validation.platform'],
        ];
    }

    #[DataProvider('rejectedHostnames')]
    public function test_rejects_hostnames_that_cannot_be_custom_domains(string $hostname, string $messageKey): void
    {
        $site = $this->siteInCurrentAccount();

        try {
            app(AddCustomDomain::class)->handle($site, $hostname);
            $this->fail('The hostname should have been rejected.');
        } catch (ValidationException $exception) {
            $this->assertSame([__($messageKey)], $exception->errors()['hostname']);
            $this->assertSame(0, Domain::withoutGlobalScope(Domain::ACCOUNT_SCOPE)->count());
        }
    }

    public function test_rejects_a_hostname_already_used_by_another_account(): void
    {
        Domain::factory()->create(['hostname' => 'loja-ana.com.br']);
        $site = $this->siteInCurrentAccount();

        try {
            app(AddCustomDomain::class)->handle($site, 'LOJA-ANA.com.br');
            $this->fail('A duplicate hostname should have been rejected.');
        } catch (ValidationException $exception) {
            $this->assertSame([__('domains.validation.taken')], $exception->errors()['hostname']);
            $this->assertSame(0, $site->domains()->count());
        }
    }
}
