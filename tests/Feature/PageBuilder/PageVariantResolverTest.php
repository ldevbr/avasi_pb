<?php

namespace Tests\Feature\PageBuilder;

use App\Models\DeliveryProfile;
use App\Models\Domain;
use App\Models\Page;
use App\Models\Site;
use App\PageBuilder\PageVariantResolver;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PageVariantResolverTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[DataProvider('requestCriteria')]
    public function test_request_criteria(array $settings, string $uri, ?string $referer, bool $qualified): void
    {
        [$domain, $page, $fallback] = $this->delivery($settings);
        Process::fake()->preventStrayProcesses();
        $request = Request::create($uri, server: $referer === null ? [] : ['HTTP_REFERER' => $referer]);

        $resolved = app(PageVariantResolver::class)->resolve($domain, $page, $request);

        $this->assertTrue(($qualified ? $page : $fallback)->is($resolved));
        Process::assertNothingRan();
    }

    public static function requestCriteria(): array
    {
        return [
            'filters off by default' => [[], '/', null, true],
            'missing referer' => [['block_empty_referer' => true], '/', null, false],
            'blank referer' => [['block_empty_referer' => true], '/', ' ', false],
            'referer present' => [['block_empty_referer' => true], '/', 'https://example.com/', true],
            'missing one required query parameter' => [['required_query_params' => ['campaign', 'source']], '/?campaign=sale', null, false],
            'all query parameters present including an empty value' => [['required_query_params' => ['campaign', 'source']], '/?campaign=sale&source=', null, true],
            'inactive profile' => [['is_active' => false, 'block_empty_referer' => true, 'blocked_asns' => [16509]], '/', null, true],
        ];
    }

    #[DataProvider('asnCriteria')]
    public function test_asn_criteria(array $settings, int $asn, bool $qualified): void
    {
        [$domain, $page, $fallback] = $this->delivery($settings);
        Process::fake(['*GeoLite2-ASN.mmdb*autonomous_system_number*' => Process::result("$asn <uint32>\n")])
            ->preventStrayProcesses();
        $request = Request::create('/', server: ['REMOTE_ADDR' => '8.8.8.8']);
        $resolver = app(PageVariantResolver::class);

        $resolved = $resolver->resolve($domain, $page, $request);
        $cachedResolution = $resolver->resolve($domain, $page, $request);

        $this->assertTrue(($qualified ? $page : $fallback)->is($resolved));
        $this->assertTrue($resolved->is($cachedResolution));
        Process::assertRanTimes(fn ($process) => in_array('autonomous_system_number', $process->command, true), 1);
    }

    public static function asnCriteria(): array
    {
        return [
            'explicit ASN as integer' => [['blocked_asns' => [12345]], 12345, false],
            'explicit ASN with prefix' => [['blocked_asns' => ['AS12345']], 12345, false],
            'known hosting ASN' => [['block_datacenter_ips' => true], 16509, false],
            'hosting filter disabled' => [['blocked_asns' => [12345]], 16509, true],
            'ASN outside the block lists' => [['blocked_asns' => [12345], 'block_datacenter_ips' => true], 7922, true],
        ];
    }

    public function test_missing_asn_uses_the_fallback(): void
    {
        [$domain, $page, $fallback] = $this->delivery(['block_datacenter_ips' => true]);
        Process::fake(['*GeoLite2-ASN.mmdb*' => Process::result(exitCode: 6)])->preventStrayProcesses();
        $request = Request::create('/', server: ['REMOTE_ADDR' => '8.8.8.8']);

        $resolved = app(PageVariantResolver::class)->resolve($domain, $page, $request);

        $this->assertTrue($fallback->is($resolved));
        Process::assertRanTimes(fn ($process) => in_array('autonomous_system_number', $process->command, true), 1);
    }

    public function test_failed_filter_returns_null_without_a_fallback(): void
    {
        [$domain, $page] = $this->delivery(['block_empty_referer' => true]);
        $page->fallback_page_id = null;

        $resolved = app(PageVariantResolver::class)->resolve($domain, $page, Request::create('/'));

        $this->assertNull($resolved);
    }

    #[DataProvider('localCountryCases')]
    public function test_country_simulation_is_limited_to_local_development_hosts(string $environment, string $host, bool $matches): void
    {
        [$domain, $page, $fallback] = $this->delivery(['allowed_countries' => ['BR']]);
        $this->app->instance('env', $environment);
        config(['platform.local_delivery_country' => 'BR']);
        $request = Request::create("http://{$host}/");

        $resolved = app(PageVariantResolver::class)->resolve($domain, $page, $request);

        $this->assertTrue(($matches ? $page : $fallback)->is($resolved));
    }

    public static function localCountryCases(): array
    {
        return [
            'local host' => ['local', 'test.avasi.localhost', true],
            'production environment' => ['production', 'test.avasi.localhost', false],
            'custom host' => ['local', 'example.com', false],
        ];
    }

    public function test_page_profile_overrides_domain_traffic_filters_and_checks_country(): void
    {
        [$domain, $page] = $this->delivery(['block_empty_referer' => true, 'block_datacenter_ips' => true]);
        $page->delivery_profile_id = DeliveryProfile::create(['name' => 'Page profile', 'allowed_countries' => ['BR']])->id;
        Process::fake(['*GeoLite2-Country.mmdb*' => Process::result('"BR" <utf8_string>')])->preventStrayProcesses();
        $request = Request::create('/', server: ['REMOTE_ADDR' => '8.8.8.8']);

        $resolved = app(PageVariantResolver::class)->resolve($domain, $page, $request);

        $this->assertTrue($page->is($resolved));
        Process::assertRanTimes(fn ($process) => in_array('iso_code', $process->command, true), 1);
    }

    public function test_lookup_reads_the_databases_from_the_configured_folder(): void
    {
        [$domain, $page] = $this->delivery(['allowed_countries' => ['BR']]);
        config(['platform.geoip_path' => '/usr/share/GeoIP/']);
        Process::fake(['*' => Process::result('"BR" <utf8_string>')])->preventStrayProcesses();
        $request = Request::create('/', server: ['REMOTE_ADDR' => '8.8.8.8']);

        $resolved = app(PageVariantResolver::class)->resolve($domain, $page, $request);

        $this->assertTrue($page->is($resolved));
        Process::assertRan(fn ($process) => in_array('/usr/share/GeoIP/GeoLite2-Country.mmdb', $process->command, true));
    }

    /** @return array{Domain, Page, Page} */
    private function delivery(array $profileSettings): array
    {
        $site = Site::factory()->create();
        app(CurrentAccount::class)->set($site->account);
        $profile = DeliveryProfile::create(['name' => 'Traffic profile', ...$profileSettings]);
        $domain = Domain::factory()->for($site)->create(['delivery_profile_id' => $profile->id]);
        $fallback = Page::factory()->for($site)->create();
        $page = Page::factory()->for($site)->create(['fallback_page_id' => $fallback->id]);

        return [$domain, $page, $fallback];
    }
}
