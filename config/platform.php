<?php

$baseDomain = env('PLATFORM_BASE_DOMAIN', 'avasi.localhost');

return [

    /*
    |--------------------------------------------------------------------------
    | Platform hosts
    |--------------------------------------------------------------------------
    |
    | The platform runs under a base domain. The customer panel and the admin
    | live on fixed subdomains of it; every other host is a customer site,
    | resolved through the `domains` table. Read through App\Support\PlatformHosts.
    |
    */

    'base_domain' => $baseDomain,

    'panel_host' => env('PLATFORM_PANEL_HOST', 'app.'.$baseDomain),

    'admin_host' => env('PLATFORM_ADMIN_HOST', 'admin.'.$baseDomain),

    /*
    |--------------------------------------------------------------------------
    | Custom domain DNS
    |--------------------------------------------------------------------------
    |
    | A custom domain is verified when it has a CNAME to `cname_target`, or
    | A/AAAA records pointing to one of `accepted_ips` (apex domains, which
    | use ALIAS/ANAME flattening). `accepted_ips` is a comma separated list.
    |
    */

    'cname_target' => env('PLATFORM_CNAME_TARGET', 'sites.'.$baseDomain),

    'accepted_ips' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('PLATFORM_ACCEPTED_IPS', '')),
    ))),

    /*
    |--------------------------------------------------------------------------
    | Subdomains
    |--------------------------------------------------------------------------
    |
    | Reserved subdomains of the base domain are never served as sites. Every
    | site gets a temporary subdomain `{temporary_prefix}{8 chars}.{base}`.
    |
    */

    'reserved_subdomains' => ['www', 'app', 'admin', 'painel', 'api', 'mail', 'static', 'cdn', 'sites'],

    'temporary_prefix' => 'temp-',

    // Optional country simulation for local development hosts.
    'local_delivery_country' => env('PLATFORM_LOCAL_DELIVERY_COUNTRY'),

    /*
    |--------------------------------------------------------------------------
    | Domain provisioner
    |--------------------------------------------------------------------------
    |
    | Driver of App\Contracts\DomainProvisioner, which makes a verified custom
    | domain servable (virtual host and certificate). Supported: "null"
    | (marks it active, no external call) and "ploi" (Ploi tenants, see
    | `services.ploi`).
    | env() turns the string "null" into null, hence the `?:` fallback.
    |
    */

    'domain_provisioner' => env('PLATFORM_DOMAIN_PROVISIONER') ?: 'null',

    /*
    |--------------------------------------------------------------------------
    | Creative library
    |--------------------------------------------------------------------------
    |
    | Driver of App\Contracts\CreativeLibrary, the ad library provider used
    | to search competitors' ads. Supported: "null" (no provider: creatives
    | are added by hand).
    |
    */

    'creative_library' => env('PLATFORM_CREATIVE_LIBRARY') ?: 'null',

];
