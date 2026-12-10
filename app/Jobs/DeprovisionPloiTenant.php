<?php

namespace App\Jobs;

use App\Models\Domain;
use App\Services\PloiClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Removes the Ploi tenant of a removed domain. Idempotent: a missing tenant
 * is fine, and a hostname added again in the meantime is left alone.
 */
class DeprovisionPloiTenant implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $tries = 5;

    /**
     * @var list<int>
     */
    public array $backoff = [60, 300, 900, 1800];

    public function __construct(public readonly string $hostname)
    {
        $this->onQueue('domains');
    }

    public function handle(PloiClient $ploi): void
    {
        if (Domain::withoutGlobalScope(Domain::ACCOUNT_SCOPE)->where('hostname', $this->hostname)->exists()) {
            return;
        }

        $ploi->deleteTenant($this->hostname);
    }
}
