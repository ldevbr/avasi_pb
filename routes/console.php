<?php

use App\Jobs\CheckProvisioningDomains;
use App\Jobs\ExpireAutomationTasks;
use App\Jobs\PublishScheduledVersions;
use App\Jobs\VerifyPendingDomains;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Minishlink\WebPush\VAPID;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Web Push VAPID key pair. --write stores both keys in .env (only when
 * absent, unless --force); the private key is never printed by --write.
 */
Artisan::command('webpush:vapid {--write : Write the keys to .env} {--force : Replace existing keys}', function () {
    $envPath = base_path('.env');
    $env = is_file($envPath) ? (string) file_get_contents($envPath) : '';
    $hasKeys = preg_match('/^VAPID_PRIVATE_KEY=.+$/m', $env) === 1;

    if ($this->option('write') && $hasKeys && ! $this->option('force')) {
        $this->warn('.env already has VAPID keys. Use --force to replace them (all current subscriptions will stop working).');

        return 1;
    }

    $keys = VAPID::createVapidKeys();

    if (! $this->option('write')) {
        $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
        $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);
        $this->comment('Copy to the environment .env. Never commit the private key.');

        return 0;
    }

    foreach (['VAPID_PUBLIC_KEY' => $keys['publicKey'], 'VAPID_PRIVATE_KEY' => $keys['privateKey']] as $name => $value) {
        $env = preg_match("/^{$name}=.*$/m", $env) === 1
            ? (string) preg_replace("/^{$name}=.*$/m", "{$name}={$value}", $env)
            : rtrim($env)."\n{$name}={$value}\n";
    }

    file_put_contents($envPath, $env);
    $this->info('VAPID keys written to .env (public: '.substr($keys['publicKey'], 0, 12).'…). Run config:clear if config is cached.');

    return 0;
})->purpose('Generate the VAPID key pair for push notifications');

Schedule::job(new VerifyPendingDomains)->everyFiveMinutes();
Schedule::job(new CheckProvisioningDomains)->everyTenMinutes()->withoutOverlapping();
Schedule::job(new PublishScheduledVersions)->everyMinute();
Schedule::job(new ExpireAutomationTasks)->everyFifteenMinutes()->withoutOverlapping();
