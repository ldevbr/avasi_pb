<?php

namespace Tests\Feature\Support;

use App\Support\PlatformHosts;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PlatformHostsTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function platformHosts(): array
    {
        return [
            'base domain' => ['avasi.test'],
            'panel' => ['app.avasi.test'],
            'admin' => ['admin.avasi.test'],
            'cname target' => ['sites.avasi.test'],
            'reserved subdomain' => ['www.avasi.test'],
            'with port and uppercase' => ['APP.avasi.test:8010'],
        ];
    }

    #[DataProvider('platformHosts')]
    public function test_recognizes_platform_hosts(string $host): void
    {
        $this->assertTrue(PlatformHosts::isPlatformHost($host));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function siteHosts(): array
    {
        return [
            'temporary subdomain' => ['temp-k7f3x9q2.avasi.test'],
            'custom domain' => ['loja.exemplo.com.br'],
            'look-alike suffix' => ['app.avasi.test.exemplo.com'],
        ];
    }

    #[DataProvider('siteHosts')]
    public function test_site_hosts_are_not_platform_hosts(string $host): void
    {
        $this->assertFalse(PlatformHosts::isPlatformHost($host));
    }

    public function test_detects_hosts_within_the_base_domain(): void
    {
        $this->assertTrue(PlatformHosts::isWithinBaseDomain('avasi.test'));
        $this->assertTrue(PlatformHosts::isWithinBaseDomain('qualquer.avasi.test'));
        $this->assertFalse(PlatformHosts::isWithinBaseDomain('naoavasi.test'));
        $this->assertFalse(PlatformHosts::isWithinBaseDomain('avasi.test.exemplo.com'));
    }

    public function test_builds_urls_with_the_scheme_and_port_of_the_app_url(): void
    {
        config(['app.url' => 'http://app.avasi.test:8010']);

        $this->assertSame('http://temp-abc.avasi.test:8010/oferta?x=1', PlatformHosts::url('temp-abc.avasi.test', '/oferta?x=1'));

        config(['app.url' => 'https://app.avasi.com.br']);

        $this->assertSame('https://loja.exemplo.com/', PlatformHosts::url('loja.exemplo.com'));
    }
}
