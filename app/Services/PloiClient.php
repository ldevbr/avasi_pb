<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use LogicException;
use Throwable;

/**
 * Ploi API, limited to the tenants of the platform site (one NGINX vhost
 * and certificate per customer domain on the same installation). Short
 * timeout; retries on 429, 5xx and connection errors. Failed calls throw
 * `RequestException` / `ConnectionException`.
 */
class PloiClient
{
    /**
     * Pauses (ms) between retries of a failed call.
     *
     * @var list<int>
     */
    private const array RETRY_SLEEPS = [500, 2000];

    private const int TIMEOUT_SECONDS = 15;

    public function __construct(
        private readonly ?string $token,
        private readonly int|string|null $serverId,
        private readonly int|string|null $siteId,
        private readonly string $baseUrl,
    ) {}

    public static function fromConfig(): self
    {
        return new self(
            config('services.ploi.token'),
            config('services.ploi.server_id'),
            config('services.ploi.site_id'),
            (string) config('services.ploi.base_url'),
        );
    }

    /**
     * Hostnames of the site's tenants.
     *
     * @return list<string>
     */
    public function listTenants(): array
    {
        $data = $this->request()->get($this->tenantsPath())->throw()->json('data');

        return $this->hostnamesFrom($data);
    }

    public function createTenant(string $hostname): void
    {
        $this->request()->post($this->tenantsPath(), ['tenants' => [$hostname]])->throw();
    }

    /**
     * Asks Let's Encrypt for the tenant's certificate; Ploi calls `$webhook`
     * when it is issued.
     */
    public function requestTenantCertificate(string $hostname, string $webhook): void
    {
        $this->request()
            ->post($this->tenantsPath().'/'.rawurlencode($hostname).'/request-certificate', [
                'domains' => $hostname,
                'webhook' => $webhook,
            ])
            ->throw();
    }

    /**
     * Removes the tenant; a tenant that no longer exists counts as removed.
     */
    public function deleteTenant(string $hostname): void
    {
        $response = $this->request()->delete($this->tenantsPath().'/'.rawurlencode($hostname));

        if ($response->notFound()) {
            return;
        }

        $response->throw();
    }

    private function request(): PendingRequest
    {
        if (blank($this->token) || blank($this->serverId) || blank($this->siteId)) {
            throw new LogicException('Ploi is not configured: set PLOI_API_TOKEN, PLOI_SERVER_ID and PLOI_SITE_ID.');
        }

        return Http::baseUrl(rtrim($this->baseUrl, '/'))
            ->withToken((string) $this->token)
            ->acceptJson()
            ->asJson()
            ->timeout(self::TIMEOUT_SECONDS)
            ->retry(self::RETRY_SLEEPS, when: fn (Throwable $exception): bool => $this->isTransient($exception), throw: false);
    }

    private function isTransient(Throwable $exception): bool
    {
        if ($exception instanceof ConnectionException) {
            return true;
        }

        return $exception instanceof RequestException
            && ($exception->response->status() === 429 || $exception->response->serverError());
    }

    private function tenantsPath(): string
    {
        return "/servers/{$this->serverId}/sites/{$this->siteId}/tenants";
    }

    /**
     * The tenants listing is read leniently: a list of hostnames, a
     * `tenants` key holding that list, or objects with a `domain`/`name`.
     *
     * @return list<string>
     */
    private function hostnamesFrom(mixed $data): array
    {
        if (is_array($data) && array_key_exists('tenants', $data)) {
            $data = $data['tenants'];
        }

        if (! is_array($data)) {
            return [];
        }

        $hostnames = [];

        foreach ($data as $item) {
            $hostname = is_array($item) ? ($item['domain'] ?? $item['name'] ?? $item['tenant'] ?? null) : $item;

            if (is_string($hostname) && $hostname !== '') {
                $hostnames[] = mb_strtolower($hostname);
            }
        }

        return $hostnames;
    }
}
