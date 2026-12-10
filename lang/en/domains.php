<?php

return [
    'navigation' => 'Domains',
    'title' => 'Domains of :site',
    'fields' => [
        'hostname' => 'Domain',
        'role' => 'Role',
        'status' => 'Status',
        'verified_at' => 'Verified at',
    ],
    'placeholders' => [
        'hostname' => 'www.yourstore.com',
    ],
    'role_helper' => 'An alias shows the same site; a redirect sends visitors to the primary domain (301).',
    'kinds' => [
        'temporary' => 'Temporary subdomain',
        'custom' => 'Custom domain',
    ],
    'roles' => [
        'primary' => 'Primary',
        'alias' => 'Alias',
        'redirect' => '301 redirect',
    ],
    'statuses' => [
        'pending' => 'Waiting for DNS',
        'verified' => 'Verified',
        'active' => 'Active',
        'failing' => 'Failing',
    ],
    'errors' => [
        'dns_not_pointing' => 'The DNS of this domain does not point to the platform.',
        'ploi_tenant_failed' => 'The domain could not be set up on the server. We will try again automatically.',
        'ploi_certificate_failed' => 'The SSL certificate could not be requested. We will try again automatically.',
        'ploi_certificate_timeout' => 'The SSL certificate was not issued in time. Check the DNS and use "Verify now" to ask again.',
    ],
    'validation' => [
        'invalid' => 'Enter a valid domain, such as www.yourstore.com.',
        'platform' => 'This domain belongs to the platform and cannot be used.',
        'taken' => 'This domain is already in use.',
    ],
    'instructions' => [
        'cname' => 'At the domain\'s DNS provider, create a CNAME record pointing to :target.',
        'apex' => 'For the root domain (without www), use an ALIAS or ANAME record to :target.',
        'apex_ips' => 'For the root domain (without www), use an ALIAS or ANAME record to :target, or an A record to :ips.',
        'then' => 'Then click "Verify now"; the check also runs on its own every 5 minutes.',
    ],
    'actions' => [
        'add' => 'Add domain',
        'add_submit' => 'Add',
        'verify' => 'Verify now',
        'make_primary' => 'Make primary',
        'make_primary_heading' => 'Make primary domain',
        'make_primary_description' => 'This domain becomes the site\'s main address, and the current primary becomes an alias.',
        'remove' => 'Remove',
        'remove_heading' => 'Remove domain',
        'remove_description' => 'The domain will stop showing this site. This cannot be undone.',
    ],
    'notifications' => [
        'added' => 'Domain added.',
        'added_body' => 'Set up the DNS and click "Verify now".',
        'verified' => 'Domain verified and active.',
        'still_failing' => 'The DNS does not point to the platform yet.',
        'made_primary' => 'Primary domain updated.',
        'removed' => 'Domain removed.',
    ],
];
