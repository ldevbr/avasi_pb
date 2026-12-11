<?php

namespace App\PageBuilder;

use App\Models\DeliveryProfile;
use App\Models\Domain;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Process\Exceptions\ProcessTimedOutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Process;

final class PageVariantResolver
{
    // GeoLite2 reports the ASN, so this list covers selected hosting networks.
    private const array DATACENTER_ASNS = [
        8075, // Microsoft Azure
        14618, 16509, // Amazon Web Services
        396982, // Google Cloud
        14061, // DigitalOcean
        16276, // OVHcloud
        24940, // Hetzner
        20473, // Vultr
        63949, // Akamai Connected Cloud (Linode)
        31898, // Oracle Cloud
        45102, // Alibaba Cloud
    ];

    public function resolve(Domain $domain, Page $page, Request $request): ?Page
    {
        return $this->delivery($domain, $page, $request)['page'] ?? null;
    }

    /**
     * Null means the visitor did not qualify and has no valid fallback.
     * A null variant ID leaves selection to the page's normal delivery mode.
     *
     * @return array{page: Page, variant_id: ?int}|null
     */
    public function delivery(Domain $domain, Page $page, Request $request): ?array
    {
        if ($domain->account_id === null || $domain->site_id === null
            || (int) $domain->account_id !== (int) $page->account_id
            || (int) $domain->site_id !== (int) $page->site_id) {
            return null;
        }

        $profileId = $page->delivery_profile_id ?? $domain->delivery_profile_id;

        if ($profileId === null) {
            return ['page' => $page, 'variant_id' => null];
        }

        $profile = DeliveryProfile::withoutGlobalScope(DeliveryProfile::ACCOUNT_SCOPE)
            ->where('account_id', $page->account_id)
            ->find($profileId);

        if ($profile?->is_active === false) {
            return ['page' => $page, 'variant_id' => null];
        }

        if ($profile !== null && $this->matches($profile, $request)) {
            return ['page' => $page, 'variant_id' => $this->matchedVariantId($page)];
        }

        if ($page->fallback_variant_id !== null) {
            return ['page' => $page, 'variant_id' => $page->fallback_variant_id];
        }

        $fallbackId = $page->fallback_page_id;

        if ($fallbackId === null || (int) $fallbackId === (int) $page->getKey()) {
            return null;
        }

        $fallback = Page::withoutGlobalScope(Page::ACCOUNT_SCOPE)
            ->where('account_id', $page->account_id)
            ->where('site_id', $page->site_id)
            ->find($fallbackId);

        return $fallback === null ? null : ['page' => $fallback, 'variant_id' => null];
    }

    /**
     * The variant chosen for qualified visitors while it can still be served.
     * A paused or unpublished one ("promote winner" pauses the others) leaves
     * the choice to the page's normal selection instead of answering 404 to
     * the audience the profile is meant for.
     */
    private function matchedVariantId(Page $page): ?int
    {
        $variantId = $page->matched_variant_id;

        if ($variantId === null || ! $page->deliverableVariants()->whereKey($variantId)->exists()) {
            return null;
        }

        return (int) $variantId;
    }

    private function matches(DeliveryProfile $profile, Request $request): bool
    {
        if (! $this->passesTrafficFilters($profile, $request)) {
            return false;
        }

        $devices = array_map('strtolower', $profile->allowed_devices);

        if ($devices !== [] && ! in_array(VariantChooser::contextFrom($request)['device'], $devices, true)) {
            return false;
        }

        $countries = array_map('strtoupper', $profile->allowed_countries);

        return $countries === [] || in_array($this->country($request), $countries, true);
    }

    private function passesTrafficFilters(DeliveryProfile $profile, Request $request): bool
    {
        if ($profile->block_empty_referer && trim((string) $request->header('Referer')) === '') {
            return false;
        }

        $query = $request->query();

        foreach ($profile->required_query_params ?? [] as $parameter) {
            if (! is_string($parameter) || ! array_key_exists($parameter, $query)) {
                return false;
            }
        }

        $blocked = $profile->blocked_asns ?? [];

        if ($blocked === [] && ! $profile->block_datacenter_ips) {
            return true;
        }

        $asn = $this->lookup($request, 'ASN', ['autonomous_system_number'], '/^\s*([1-9][0-9]*)\s+<uint32>\s*$/');

        if ($asn === null || ($profile->block_datacenter_ips && in_array((int) $asn, self::DATACENTER_ASNS, true))) {
            return false;
        }

        foreach ($blocked as $number) {
            if ((is_int($number) || is_string($number)) && preg_replace('/^AS/i', '', (string) $number) === $asn) {
                return false;
            }
        }

        return true;
    }

    private function country(Request $request): ?string
    {
        if (app()->environment('local') && str_ends_with($request->getHost(), '.localhost')
            && filter_var($request->ip(), FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE) === false) {
            $country = strtoupper(trim((string) config('platform.local_delivery_country')));

            if (preg_match('/^[A-Z]{2}$/D', $country) === 1) {
                return $country;
            }
        }

        return $this->lookup($request, 'Country', ['country', 'iso_code'], '/^\s*"([A-Z]{2})"\s+<utf8_string>\s*$/');
    }

    /** @param list<string> $field */
    private function lookup(Request $request, string $edition, array $field, string $pattern): ?string
    {
        $ip = filter_var($request->ip(), FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE);

        if ($ip === false) {
            return null;
        }

        $database = rtrim((string) config('platform.geoip_path'), '/')."/GeoLite2-{$edition}.mmdb";
        $key = 'page-builder:'.strtolower($edition).':'.hash('sha256', inet_pton($ip));

        return Cache::remember($key, now()->addDay(), function () use ($database, $ip, $field, $pattern): ?string {
            try {
                $result = Process::timeout(2)->run(['mmdblookup', '--file', $database, '--ip', $ip, ...$field]);
            } catch (ProcessTimedOutException) {
                return null;
            }

            if ($result->failed() || preg_match($pattern, $result->output(), $matches) !== 1) {
                return null;
            }

            return $matches[1];
        });
    }
}
