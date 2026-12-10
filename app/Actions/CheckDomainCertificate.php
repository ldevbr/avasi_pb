<?php

namespace App\Actions;

use App\Enums\DomainStatus;
use App\Models\Domain;
use App\Notifications\DomainProvisioningFailed;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Throwable;

/**
 * Safety net for a domain waiting for its certificate: when the hostname
 * already answers over HTTPS with a valid certificate it becomes active.
 * After `TIMEOUT_MINUTES` without success it records the timeout and the
 * account owners are told once; "Check now" asks again.
 *
 * The wait is counted from `last_checked_at`, set by the DNS verification
 * that started the provisioning.
 */
class CheckDomainCertificate
{
    public const string ERROR_TIMEOUT = 'ploi_certificate_timeout';

    public const int GRACE_MINUTES = 15;

    public const int TIMEOUT_MINUTES = 120;

    public function __construct(private readonly MarkDomainProvisioned $markProvisioned) {}

    public function handle(Domain $domain): Domain
    {
        if ($domain->status !== DomainStatus::Verified) {
            return $domain;
        }

        if ($this->servesValidCertificate($domain->hostname)) {
            return $this->markProvisioned->handle($domain);
        }

        $waitingSince = $domain->last_checked_at ?? $domain->verified_at;

        if ($waitingSince !== null && $waitingSince->lte(now()->subMinutes(self::TIMEOUT_MINUTES)) && $domain->last_error !== self::ERROR_TIMEOUT) {
            $domain->update(['last_error' => self::ERROR_TIMEOUT]);

            Notification::send(
                $domain->account->users()->where('is_active', true)->get(),
                new DomainProvisioningFailed($domain->site_id, $domain->hostname, $domain->site->name),
            );
        }

        return $domain;
    }

    /**
     * Any HTTP answer over HTTPS proves the certificate is valid for the
     * hostname (TLS verification is on); a TLS or connection error does not.
     */
    private function servesValidCertificate(string $hostname): bool
    {
        try {
            Http::timeout(10)->withOptions(['allow_redirects' => false])->head('https://'.$hostname.'/');

            return true;
        } catch (Throwable) {
            return false;
        }
    }
}
